<?php

namespace App\Http\Controllers;

use App\Models\BacSi;
use App\Models\LichLamViec;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class WorkScheduleController extends Controller
{
    /**
     * Get schedules for a specific doctor
     */
    public function index(Request $request)
    {
        $query = LichLamViec::query();

        if ($request->has('MaBacSi')) {
            $query->where('MaBacSi', $request->MaBacSi);
        }

        if ($request->has('NgayLamViec')) {
            $query->where('NgayLamViec', $request->NgayLamViec);
        }

        return response()->json($query->orderBy('NgayLamViec', 'asc')->get());
    }

    /**
     * Fetch all available timeslots for a specific doctor on a given date
     */
    public function availableTimeslots(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'MaBacSi' => 'required|exists:bacsi,MaBacSi',
            'NgayHen' => 'required|date'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Determine if doctor receives appointments on this day
        $bacsi = BacSi::find($request->MaBacSi);
        if ($bacsi->TrangThai !== 'NhanLich') {
            return response()->json(['error' => 'Doctor is not available'], 400);
        }

        // Get limits from lichlamviec
        $shifts = LichLamViec::where('MaBacSi', $request->MaBacSi)
            ->where('NgayLamViec', $request->NgayHen)
            ->get();

        if ($shifts->isEmpty()) {
            return response()->json(['error' => 'No schedule found on this date'], 404);
        }

        // Fetch booked slots
        $bookedSlots = DB::table('lichhen')
            ->where('MaBacSi', $request->MaBacSi)
            ->whereDate('NgayHen', $request->NgayHen)
            ->where('TrangThai', '!=', 'DaHuy')
            ->pluck('MaTimeSlot')
            ->toArray();

        $allTimeslots = DB::table('timeslot')->get();
        $available = [];
        $addedSlotIds = [];

        foreach ($shifts as $shift) {
            $isShiftFull = ($shift->SoLuongDaDat >= $shift->SoLuongToiDa);

            foreach ($allTimeslots as $slot) {
                if (in_array($slot->MaTimeSlot, $addedSlotIds)) {
                     continue; // Avoid duplicates across shifts if any
                }

                $startHour = (int) substr($slot->GioBatDau, 0, 2);
                if ($shift->CaLamViec === 'Sang' && $startHour >= 12) continue;
                if ($shift->CaLamViec === 'Chieu' && ($startHour < 12 || $startHour >= 18)) continue;
                if ($shift->CaLamViec === 'Toi' && $startHour < 18) continue;

                $isBooked = in_array($slot->MaTimeSlot, $bookedSlots);
                
                $slotData = clone $slot;
                $slotData->isBooked = $isBooked || $isShiftFull;

                $available[] = $slotData;
                $addedSlotIds[] = $slot->MaTimeSlot;
            }
        }

        return response()->json($available);
    }

    /**
     * Create or update a work schedule (Admin or Doctor)
     */
    public function store(Request $request)
    {
        $user = auth('api')->user();

        $validator = Validator::make($request->all(), [
            'MaBacSi' => 'required|exists:bacsi,MaBacSi',
            'NgayLamViec' => 'required|date',
            'CaLamViec' => 'required|in:Sang,Chieu,Toi',
            'SoLuongToiDa' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Auth check: Admin can do anything, Doctor can only manage themselves
        if ($user->Role !== 'Admin' && (! ($user->Role === 'BacSi' && $user->bacsi->MaBacSi == $request->MaBacSi))) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        // Check if schedule already exists and update, or create
        $schedule = LichLamViec::updateOrCreate(
            [
                'MaBacSi' => $request->MaBacSi,
                'NgayLamViec' => $request->NgayLamViec,
                'CaLamViec' => $request->CaLamViec
            ],
            [
                'SoLuongToiDa' => $request->SoLuongToiDa ?? 10
            ]
        );

        return response()->json(['message' => 'Schedule saved successfully', 'data' => $schedule]);
    }

    /**
     * Delete schedule
     */
    public function destroy($id)
    {
        $user = auth('api')->user();
        $schedule = LichLamViec::find($id);

        if (!$schedule) {
            return response()->json(['error' => 'Schedule not found'], 404);
        }

        if ($user->Role !== 'Admin' && (! ($user->Role === 'BacSi' && $user->bacsi->MaBacSi == $schedule->MaBacSi))) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $schedule->delete();

        return response()->json(['message' => 'Schedule deleted successfully']);
    }
}
