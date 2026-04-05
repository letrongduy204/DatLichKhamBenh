<?php

namespace App\Http\Controllers;

use App\Models\BacSi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DoctorController extends Controller
{
    /**
     * List all doctors
     */
    public function index(Request $request)
    {
        $query = BacSi::with(['chuyenkhoa', 'user']);

        if ($request->has('specialty')) {
            $query->where('MaChuyenKhoa', $request->specialty);
        }

        if ($request->has('status')) {
            $query->where('TrangThai', $request->status);
        }

        return response()->json($query->get());
    }

    /**
     * Get a specific doctor
     */
    public function show($id)
    {
        $bacsi = BacSi::with('chuyenkhoa')->find($id);

        if (!$bacsi) {
            return response()->json(['error' => 'Doctor not found'], 404);
        }

        return response()->json($bacsi);
    }

    /**
     * Update a doctor's schedule receiving status
     */
    public function updateStatus(Request $request, $id)
    {
        $user = auth('api')->user();

        // Admin can update any doctor, a doctor can only update themselves
        if ($user->Role !== 'Admin' && (! ($user->Role === 'BacSi' && $user->bacsi->MaBacSi == $id))) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $bacsi = BacSi::find($id);
        if (!$bacsi) {
            return response()->json(['error' => 'Doctor not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'TrangThai' => 'required|in:NhanLich,KhongNhanLich,NghiPhep'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $bacsi->update(['TrangThai' => $request->TrangThai]);

        return response()->json(['message' => 'Status updated successfully', 'data' => $bacsi]);
    }

    /**
     * Update doctor assignment
     */
    public function updateAssignment(Request $request, $id)
    {
        $user = auth('api')->user();

        if ($user->Role !== 'Admin') {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $bacsi = BacSi::find($id);
        if (!$bacsi) {
            return response()->json(['error' => 'Doctor not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'MaChuyenKhoa' => 'required|exists:chuyenkhoa,MaChuyenKhoa'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $bacsi->update(['MaChuyenKhoa' => $request->MaChuyenKhoa]);

        return response()->json(['message' => 'Assignment updated successfully', 'data' => $bacsi]);
    }

    /**
     * Upload doctor avatar
     */
    public function uploadAvatar(Request $request, $id)
    {
        $user = auth('api')->user();

        // Admin can update any doctor
        if ($user->Role !== 'Admin') {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $bacsi = BacSi::find($id);
        if (!$bacsi) {
            return response()->json(['error' => 'Doctor not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'anh_dai_dien' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        if ($request->hasFile('anh_dai_dien')) {
            $path = $request->file('anh_dai_dien')->store('avatars/doctors', 'public');
            
            // Generate full URL
            $url = asset('storage/' . $path);

            $bacsi->update(['anh_dai_dien' => $url]);

            return response()->json([
                'message' => 'Avatar uploaded successfully', 
                'anh_dai_dien' => $url
            ]);
        }

        return response()->json(['error' => 'Image upload failed'], 500);
    }

    /**
     * Update doctor info (Bio, Phone)
     */
    public function updateInfo(Request $request, $id)
    {
        $user = auth('api')->user();

        if ($user->Role !== 'Admin') {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $bacsi = BacSi::find($id);
        if (!$bacsi) {
            return response()->json(['error' => 'Doctor not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'SoDienThoai' => 'nullable|string|max:15',
            'gioithieu_banthan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $bacsi->update($request->only(['SoDienThoai', 'gioithieu_banthan']));

        return response()->json(['message' => 'Doctor info updated successfully', 'data' => $bacsi]);
    }
}
