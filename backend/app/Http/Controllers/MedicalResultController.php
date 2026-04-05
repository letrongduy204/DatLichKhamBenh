<?php

namespace App\Http\Controllers;

use App\Models\KetQuaKham;
use App\Models\LichHen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MedicalResultController extends Controller
{
    /**
     * Get medical results for a patient or doctor
     */
    public function index(Request $request)
    {
        $user = auth('api')->user();

        $query = KetQuaKham::with(['lichhen.bacsi', 'lichhen.benhnhan']);

        if ($user->Role === 'BenhNhan') {
            $query->whereHas('lichhen', function ($q) use ($user) {
                $q->where('MaBenhNhan', $user->benhnhan->MaBenhNhan);
            });

            $results = $query->get();

            // Ẩn các chỉ số nhạy cảm với bệnh nhân (trừ khi bác sĩ cho phép)
            $results->transform(function ($result) {
                $sensitiveFields = ['CanNang', 'ChieuCao', 'HuyetAp'];
                $canView = (bool) ($result->bac_si_cho_phep_xem ?? false);
                if (!$canView) {
                    foreach ($sensitiveFields as $field) {
                        unset($result->$field);
                    }
                    $result->_notice = 'Một số chỉ số y tế chuyên sâu được ẩn. Liên hệ bác sĩ để xem thêm.';
                }
                return $result;
            });

            return response()->json($results);
        } elseif ($user->Role === 'BacSi') {
            if ($request->has('MaBenhNhan')) {
                $query->whereHas('lichhen', function ($q) use ($request) {
                    $q->where('MaBenhNhan', $request->MaBenhNhan);
                });
            } else {
                $query->whereHas('lichhen', function ($q) use ($user) {
                    $q->where('MaBacSi', $user->bacsi->MaBacSi);
                });
            }
        }

        if ($request->has('MaLichHen')) {
            $query->where('MaLichHen', $request->MaLichHen);
        }

        return response()->json($query->get());
    }

    /**
     * Create or update medical result (Doctor only)
     */
    public function store(Request $request)
    {
        $user = auth('api')->user();

        if ($user->Role !== 'BacSi') {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'MaLichHen' => 'required|exists:lichhen,MaLichHen',
            'TrieuChung' => 'nullable|string',
            'ChuanDoan' => 'nullable|string',
            'ChuanDoanICD' => 'nullable|string',
            'LoiKhuyen' => 'nullable|string',
            'DonThuoc' => 'nullable|string',
            'DonThuocChiTiet' => 'nullable|array',
            'NgayTaiKham' => 'nullable|date',
            'CanNang' => 'nullable|numeric',
            'ChieuCao' => 'nullable|integer',
            'HuyetAp' => 'nullable|string',
            'NhietDo' => 'nullable|numeric',
            'Mach' => 'nullable|integer',
            'SpO2' => 'nullable|integer',
            'NhipTho' => 'nullable|integer',
            'DaKy' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Verify that the doctor owns this appointment
        $lichHen = LichHen::find($request->MaLichHen);
        if ($lichHen->MaBacSi !== $user->bacsi->MaBacSi) {
            return response()->json(['error' => 'You do not have permission to update results for this appointment'], 403);
        }
        if (in_array($lichHen->TrangThai, ['DaHuy', 'KhongDen'])) {
            return response()->json(['error' => 'Appointment is not eligible for results'], 422);
        }

        $payload = $request->only([
            'TrieuChung',
            'ChuanDoan',
            'ChuanDoanICD',
            'LoiKhuyen',
            'DonThuoc',
            'NgayTaiKham',
            'CanNang',
            'ChieuCao',
            'HuyetAp',
            'NhietDo',
            'Mach',
            'SpO2',
            'NhipTho'
        ]);
        if ($request->has('DonThuocChiTiet')) {
            $payload['DonThuocChiTiet'] = json_encode($request->DonThuocChiTiet);
        }

        $result = KetQuaKham::updateOrCreate(
            ['MaLichHen' => $request->MaLichHen],
            $payload
        );

        if ($request->boolean('DaKy', false)) {
            $result->update(['DaKy' => true, 'ThoiGianKy' => now()]);
            $lichHen->update(['TrangThai' => 'HoanThanh', 'ThoiGianKetThuc' => now()]);
        }

        return response()->json(['message' => 'Medical result saved successfully', 'data' => $result]);
    }

    /**
     * Grant patient access to view sensitive vitals (Doctor only)
     */
    public function grantAccess(Request $request, $id)
    {
        $user = auth('api')->user();

        if ($user->Role !== 'BacSi') {
            return response()->json(['error' => 'Chỉ bác sĩ mới có thể cấp quyền này.'], 403);
        }

        $result = KetQuaKham::find($id);
        if (!$result) {
            return response()->json(['error' => 'Kết quả khám không tồn tại.'], 404);
        }

        // Đảm bảo bác sĩ này sở hữu kết quả
        $lichHen = LichHen::find($result->MaLichHen);
        if ($lichHen->MaBacSi !== $user->bacsi->MaBacSi) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $result->update(['bac_si_cho_phep_xem' => $request->input('grant', true)]);

        $msg = $request->input('grant', true) ? 'Đã cấp quyền xem chỉ số cho bệnh nhân.' : 'Đã thu hồi quyền xem chỉ số.';
        return response()->json(['message' => $msg, 'data' => $result]);
    }
}
