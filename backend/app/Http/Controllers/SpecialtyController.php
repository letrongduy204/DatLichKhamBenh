<?php

namespace App\Http\Controllers;

use App\Models\ChuyenKhoa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SpecialtyController extends Controller
{
    /**
     * Get all specialties
     */
    public function index()
    {
        return response()->json(ChuyenKhoa::all());
    }

    /**
     * Create a new specialty
     */
    public function store(Request $request)
    {
        // Require admin role
        if (auth('api')->user()->Role !== 'Admin') {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'TenChuyenKhoa' => 'required|string|max:100',
            'MoTa' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $chuyenkhoa = ChuyenKhoa::create($request->only(['TenChuyenKhoa', 'MoTa']));

        return response()->json(['message' => 'Specialty created successfully', 'data' => $chuyenkhoa], 201);
    }

    /**
     * Show a specialty
     */
    public function show($id)
    {
        $chuyenkhoa = ChuyenKhoa::find($id);

        if (!$chuyenkhoa) {
            return response()->json(['error' => 'Specialty not found'], 404);
        }

        return response()->json($chuyenkhoa);
    }

    /**
     * Update a specialty
     */
    public function update(Request $request, $id)
    {
        if (auth('api')->user()->Role !== 'Admin') {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $chuyenkhoa = ChuyenKhoa::find($id);

        if (!$chuyenkhoa) {
            return response()->json(['error' => 'Specialty not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'TenChuyenKhoa' => 'sometimes|string|max:100',
            'MoTa' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $chuyenkhoa->update($request->only(['TenChuyenKhoa', 'MoTa']));

        return response()->json(['message' => 'Specialty updated successfully', 'data' => $chuyenkhoa]);
    }

    /**
     * Delete a specialty
     */
    public function destroy($id)
    {
        if (auth('api')->user()->Role !== 'Admin') {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $chuyenkhoa = ChuyenKhoa::find($id);

        if (!$chuyenkhoa) {
            return response()->json(['error' => 'Specialty not found'], 404);
        }

        $chuyenkhoa->delete();

        return response()->json(['message' => 'Specialty deleted successfully']);
    }
}
