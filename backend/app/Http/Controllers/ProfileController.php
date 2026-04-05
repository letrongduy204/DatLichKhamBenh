<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Fetch user profile based on role
     */
    public function getProfile()
    {
        $user = auth('api')->user();

        if ($user->Role === 'Admin') {
            return response()->json($user->load('admin'));
        } elseif ($user->Role === 'BacSi') {
            return response()->json($user->load('bacsi.chuyenkhoa'));
        } elseif ($user->Role === 'BenhNhan') {
            return response()->json($user->load('benhnhan'));
        }

        return response()->json(['error' => 'Invalid role'], 400);
    }

    /**
     * Update user profile based on role
     */
    public function updateProfile(Request $request)
    {
        $user = auth('api')->user();

        // Common validation
        $rules = [
            'HoTen' => 'sometimes|string|max:100',
        ];

        if ($user->Role === 'BacSi') {
            $rules['SoDienThoai'] = 'sometimes|string|max:15';
            $rules['MaChuyenKhoa'] = 'sometimes|exists:chuyenkhoa,MaChuyenKhoa';
        } elseif ($user->Role === 'BenhNhan') {
            $rules['NgaySinh'] = 'sometimes|date';
            $rules['GioiTinh'] = 'sometimes|in:Nam,Nu,Khac';
            $rules['SoDienThoai'] = 'sometimes|string|max:15';
            $rules['DiaChi'] = 'sometimes|string|max:255';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Updating profile details based on role
        if ($user->Role === 'Admin') {
            if ($request->has('HoTen')) {
                $user->admin()->update(['HoTen' => $request->HoTen]);
            }
        } elseif ($user->Role === 'BacSi') {
            // Bác sĩ KHÔNG được tự sửa tên (chỉ Admin mới có quyền)
            $bacsiData = $request->only(['SoDienThoai']); // Loại bỏ HoTen và MaChuyenKhoa khỏi quyền tự cập nhật
            if (!empty($bacsiData)) {
                $user->bacsi()->update($bacsiData);
            }
        } elseif ($user->Role === 'BenhNhan') {
            $benhnhanData = $request->only(['HoTen', 'NgaySinh', 'GioiTinh', 'SoDienThoai', 'DiaChi']);
            if (!empty($benhnhanData)) {
                $user->benhnhan()->update($benhnhanData);
            }
        }

        // Optionally updating password if provided
        if ($request->filled('MatKhau')) {
            $user->update(['MatKhau' => Hash::make($request->MatKhau)]);
        }

        return response()->json([
            'message' => 'Profile updated successfully',
        ]);
    }
}
