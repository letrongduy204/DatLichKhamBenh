<?php

namespace App\Http\Controllers;

use App\Models\BenhNhan;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Search for patients by name or phone (Doctor/Admin only)
     */
    public function search(Request $request)
    {
        $user = auth('api')->user();

        if (!in_array($user->Role, ['Admin', 'BacSi'])) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $query = $request->input('query');
        
        if (empty($query)) {
            return response()->json([]);
        }

        $patients = BenhNhan::where('HoTen', 'LIKE', "%{$query}%")
            ->orWhere('SoDienThoai', 'LIKE', "%{$query}%")
            ->limit(10)
            ->get();

        return response()->json($patients);
    }

    /**
     * Get detail of a specific patient
     */
    public function show($id)
    {
        $user = auth('api')->user();
        
        if (!in_array($user->Role, ['Admin', 'BacSi'])) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $patient = BenhNhan::find($id);

        if (!$patient) {
            return response()->json(['error' => 'Patient not found'], 404);
        }

        return response()->json($patient);
    }

    /**
     * Update patient info (Doctor/Admin only)
     */
    public function update(Request $request, $id)
    {
        $user = auth('api')->user();
        
        if (!in_array($user->Role, ['Admin', 'BacSi'])) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $patient = BenhNhan::find($id);

        if (!$patient) {
            return response()->json(['error' => 'Patient not found'], 404);
        }

        $patient->update($request->only(['SoDienThoai', 'DiaChi', 'NhomMau', 'DiUng']));

        return response()->json(['message' => 'Patient info updated', 'data' => $patient]);
    }
}
