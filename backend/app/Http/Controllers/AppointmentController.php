<?php

namespace App\Http\Controllers;

use App\Models\LichHen;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    /**
     * Get appointments for users
     */
    public function index(Request $request)
    {
        $user = auth('api')->user();
        $query = LichHen::with(['bacsi.chuyenkhoa', 'benhnhan', 'timeslot', 'ketquakham']);

        // Filter based on role
        if ($user->Role === 'BenhNhan') {
            $query->where('MaBenhNhan', $user->benhnhan->MaBenhNhan);
        } elseif ($user->Role === 'BacSi') {
            // If a doctor is looking for a specific patient's history, let them see all
            if ($request->has('MaBenhNhan')) {
                $query->where('MaBenhNhan', $request->MaBenhNhan);
            } else {
                $query->where('MaBacSi', $user->bacsi->MaBacSi);
            }
        }

        // Apply filters
        if ($request->has('TrangThai')) {
            $query->where('TrangThai', $request->TrangThai);
        }
        if ($request->has('NgayHen')) {
            $query->whereDate('NgayHen', $request->NgayHen);
        }

        return response()->json($query->orderBy('NgayHen', 'desc')->get());
    }

    /**
     * Store appointment
     */
    public function store(Request $request)
    {
        $user = auth('api')->user();

        // Ensure patient is booking
        if ($user->Role !== 'BenhNhan') {
            return response()->json(['error' => 'Only patients can book appointments directly'], 403);
        }

        $validator = Validator::make($request->all(), [
            'MaBacSi' => 'required|exists:bacsi,MaBacSi',
            'NgayHen' => [
                'required',
                'date',
                'after:today', // Chỉ cho phép đặt từ ngày mai trở đi
            ],
            'MaTimeSlot' => 'required|exists:timeslot,MaTimeSlot',
            'GhiChuBenhNhan' => 'nullable|string',
            'LyDoKham' => 'nullable|string'
        ], [
            'NgayHen.after' => 'Chỉ được đặt lịch từ ngày mai trở đi.',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $timeslot = TimeSlot::find($request->MaTimeSlot);
        if (!$timeslot) {
            return response()->json(['error' => 'TimeSlot not found', 'message' => 'Mã khung giờ không hợp lệ.'], 400);
        }

        // Kiểm tra bác sĩ đã bị đặt lịch ở khung giờ này chưa
        $isBooked = LichHen::where('MaBacSi', $request->MaBacSi)
            ->whereDate('NgayHen', date('Y-m-d', strtotime($request->NgayHen)))
            ->where('MaTimeSlot', $request->MaTimeSlot)
            ->whereNotIn('TrangThai', ['DaHuy', 'KhongDen'])
            ->exists();

        if ($isBooked) {
             return response()->json(['error' => 'Khung giờ này đã có người đặt, vui lòng chọn khung giờ khác.'], 409);
        }
        
        // Append TimeSlot to NgayHen
        $ngayHenWithTime = date('Y-m-d', strtotime($request->NgayHen)) . ' ' . $timeslot->GioBatDau;

        try {
            DB::beginTransaction();
            // Triggers automatically handle:
            // 1. One booking per day per patient
            // 2. Incrementing `SoLuongDaDat`
            $appointment = LichHen::create([
                'MaBenhNhan' => $user->benhnhan->MaBenhNhan,
                'MaBacSi' => $request->MaBacSi,
                'NgayHen' => $ngayHenWithTime,
                'MaTimeSlot' => $request->MaTimeSlot,
                'GhiChuBenhNhan' => $request->GhiChuBenhNhan,
                'LyDoKham' => $request->LyDoKham,
                'KieuLich' => 'DatTruoc',
                'TrangThai' => 'ChoXacNhan'
            ]);
            DB::commit();

            return response()->json(['message' => 'Appointment booked successfully', 'data' => $appointment], 201);
        } catch (\PDOException $e) {
            DB::rollBack();
            // Check for trigger SQLSTATE 45000: 'Ban chi duoc dat 1 lich trong 1 ngay' and 'Ban da co lich trong ngay nay'
            if ($e->getCode() == '45000') {
                return response()->json(['error' => 'Bạn chỉ được phép đặt 1 lịch khám mỗi ngày.'], 400);
            }
            return response()->json(['error' => 'Lỗi cơ sở dữ liệu khi đặt lịch.', 'details' => $e->getMessage()], 500);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Lỗi máy chủ nội bộ. Không thể đặt lịch.', 'details' => $e->getMessage()], 500);
        }
    }

    /**
     * Update appointment status (Doctor/Admin)
     */
    public function updateStatus(Request $request, $id)
    {
        $user = auth('api')->user();
        $appointment = LichHen::find($id);

        if (!$appointment) {
            return response()->json(['error' => 'Appointment not found'], 404);
        }

        // Ownership checks
        if ($user->Role === 'BenhNhan' && $appointment->MaBenhNhan !== $user->benhnhan->MaBenhNhan) {
            return response()->json(['error' => 'Forbidden'], 403);
        }
        if ($user->Role === 'BacSi' && $appointment->MaBacSi !== $user->bacsi->MaBacSi) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'TrangThai' => 'required|in:ChoXacNhan,DaXacNhan,DaDen,DangKham,DaHuy,HoanThanh,KhongDen'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $newStatus = $request->TrangThai;

        // ===== PHÂN QUYỀN TRẠNG THÁI =====
        if ($user->Role === 'BenhNhan') {
            // Bệnh nhân chỉ được hủy, và chỉ khi chưa xác nhận
            if ($newStatus !== 'DaHuy') {
                return response()->json(['error' => 'Bệnh nhân chỉ được phép hủy lịch hẹn.'], 403);
            }
            if (!in_array($appointment->TrangThai, ['ChoXacNhan', 'DaXacNhan'])) {
                return response()->json(['error' => 'Không thể hủy lịch hẹn ở trạng thái này.'], 422);
            }
        }

        if ($user->Role === 'BacSi') {
            // Bác sĩ KHÔNG được hủy lịch (Admin mới có quyền)
            if ($newStatus === 'DaHuy') {
                return response()->json(['error' => 'Bác sĩ không có quyền hủy lịch hẹn. Liên hệ Admin.'], 403);
            }
            // Bác sĩ chỉ được xác nhận có mặt hoặc đánh dấu hoàn thành/không đến
            $allowedForDoctor = ['DaXacNhan', 'DaDen', 'DangKham', 'HoanThanh', 'KhongDen'];
            if (!in_array($newStatus, $allowedForDoctor)) {
                return response()->json(['error' => 'Trạng thái không hợp lệ cho vai trò Bác sĩ.'], 403);
            }
        }

        if ($user->Role === 'Admin') {
            // Admin có đầy đủ quyền, kể cả hủy lịch muộn
            // Không cần giới hạn thêm
        }

        try {
            DB::beginTransaction();
            $updateData = ['TrangThai' => $newStatus];
            if ($newStatus === 'DaDen') {
                $updateData['ThoiGianDen'] = now();
            }
            if ($newStatus === 'DangKham') {
                $updateData['ThoiGianBatDauKham'] = now();
            }
            if ($newStatus === 'HoanThanh') {
                $updateData['ThoiGianKetThuc'] = now();
            }
            $appointment->update($updateData);
            DB::commit();

            return response()->json(['message' => 'Appointment updated successfully', 'data' => $appointment->fresh()]);
        } catch (\PDOException $e) {
            DB::rollBack();
            if ($e->getCode() == '45000') {
                return response()->json(['error' => 'Update failed due to trigger limitations.'], 422);
            }
            return response()->json(['error' => 'Database error', 'details' => $e->getMessage()], 422);
        }
    }

    /**
     * Create walk-in appointment (Doctor/Admin)
     */
    public function storeWalkIn(Request $request)
    {
        $user = auth('api')->user();
        if (!in_array($user->Role, ['BacSi', 'Admin'])) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'MaBenhNhan' => 'required|exists:benhnhan,MaBenhNhan',
            'MaBacSi' => 'nullable|exists:bacsi,MaBacSi',
            'NgayHen' => 'nullable|date',
            'LyDoKham' => 'nullable|string',
            'GhiChuBenhNhan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $maBacSi = $request->MaBacSi ?? ($user->Role === 'BacSi' ? $user->bacsi->MaBacSi : null);
        if (!$maBacSi) {
            return response()->json(['error' => 'MaBacSi is required'], 422);
        }

        $ngayHen = $request->NgayHen ? date('Y-m-d', strtotime($request->NgayHen)) : date('Y-m-d');
        $ngayHenWithTime = $ngayHen . ' ' . date('H:i:s');

        try {
            DB::beginTransaction();
            $appointment = LichHen::create([
                'MaBenhNhan' => $request->MaBenhNhan,
                'MaBacSi' => $maBacSi,
                'NgayHen' => $ngayHenWithTime,
                'MaTimeSlot' => null,
                'GhiChuBenhNhan' => $request->GhiChuBenhNhan,
                'LyDoKham' => $request->LyDoKham,
                'KieuLich' => 'KhamNgoai',
                'TrangThai' => 'DaDen',
                'ThoiGianDen' => now()
            ]);
            DB::commit();

            return response()->json([
                'message' => 'Walk-in created',
                'data' => $appointment->fresh(['bacsi', 'benhnhan', 'timeslot', 'ketquakham'])
            ], 201);
        } catch (\PDOException $e) {
            DB::rollBack();
            if ($e->getCode() == '45000') {
                return response()->json(['error' => 'Booking limit exceeded. You can only book 1 appointment per day.'], 422);
            }
            return response()->json(['error' => 'Failed to create walk-in', 'details' => $e->getMessage()], 422);
        }
    }

    /**
     * Create appointment by doctor (follow-up)
     */
    public function storeByDoctor(Request $request)
    {
        $user = auth('api')->user();
        if (!in_array($user->Role, ['BacSi', 'Admin'])) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'MaBenhNhan' => 'required|exists:benhnhan,MaBenhNhan',
            'MaBacSi' => 'nullable|exists:bacsi,MaBacSi',
            'NgayHen' => 'required|date',
            'MaTimeSlot' => 'required|exists:timeslot,MaTimeSlot',
            'LyDoKham' => 'nullable|string',
            'GhiChuBenhNhan' => 'nullable|string',
            'KieuLich' => 'nullable|in:DatTruoc,TaiKham,KhamNgoai'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $maBacSi = $request->MaBacSi ?? ($user->Role === 'BacSi' ? $user->bacsi->MaBacSi : null);
        if (!$maBacSi) {
            return response()->json(['error' => 'MaBacSi is required'], 422);
        }

        $timeslot = TimeSlot::find($request->MaTimeSlot);
        if (!$timeslot) {
            return response()->json(['error' => 'TimeSlot not found'], 400);
        }

        // Kiểm tra bác sĩ đã bị đặt lịch ở khung giờ này chưa
        $isBooked = LichHen::where('MaBacSi', $maBacSi)
            ->whereDate('NgayHen', date('Y-m-d', strtotime($request->NgayHen)))
            ->where('MaTimeSlot', $request->MaTimeSlot)
            ->whereNotIn('TrangThai', ['DaHuy', 'KhongDen'])
            ->exists();

        if ($isBooked) {
             return response()->json(['error' => 'Khung giờ này đã có người đặt, vui lòng chọn khung giờ khác.'], 409);
        }

        $ngayHenWithTime = date('Y-m-d', strtotime($request->NgayHen)) . ' ' . $timeslot->GioBatDau;

        try {
            DB::beginTransaction();
            $appointment = LichHen::create([
                'MaBenhNhan' => $request->MaBenhNhan,
                'MaBacSi' => $maBacSi,
                'NgayHen' => $ngayHenWithTime,
                'MaTimeSlot' => $request->MaTimeSlot,
                'GhiChuBenhNhan' => $request->GhiChuBenhNhan,
                'LyDoKham' => $request->LyDoKham,
                'KieuLich' => $request->KieuLich ?? 'TaiKham',
                'TrangThai' => 'ChoXacNhan'
            ]);
            DB::commit();

            return response()->json([
                'message' => 'Appointment created',
                'data' => $appointment->fresh(['bacsi', 'benhnhan', 'timeslot', 'ketquakham'])
            ], 201);
        } catch (\PDOException $e) {
            DB::rollBack();
            if ($e->getCode() == '45000') {
                return response()->json(['error' => 'Booking limit exceeded. You can only book 1 appointment per day.'], 422);
            }
            return response()->json(['error' => 'Failed to create appointment', 'details' => $e->getMessage()], 422);
        }
    }
}
