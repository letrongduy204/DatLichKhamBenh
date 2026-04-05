<?php

namespace App\Http\Controllers;

use App\Models\LichHen;
use App\Models\BacSi;
use App\Models\BenhNhan;
use App\Models\ChuyenKhoa;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function getDashboardData()
    {
        if (auth('api')->user()->Role !== 'Admin') {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $totalDoctors = BacSi::count();
        $totalSpecialties = ChuyenKhoa::count();
        
        $todayStr = date('Y-m-d');
        $todayAppointmentsCount = LichHen::whereDate('NgayHen', $todayStr)->count();
        
        $totalPatients = BenhNhan::count();
        
        $completedAppointmentsCount = LichHen::where('TrangThai', 'HoanThanh')->count();

        // Get 5 recent appointments
        $recentAppointments = LichHen::with(['benhnhan', 'bacsi', 'timeslot'])
            ->orderBy('MaLichHen', 'desc')
            ->take(5)
            ->get();

        return response()->json([
            'stats' => [
                'total_doctors' => $totalDoctors,
                'total_specialties' => $totalSpecialties,
                'today_appointments' => $todayAppointmentsCount,
                'total_patients' => $totalPatients,
                'completed_appointments' => $completedAppointmentsCount,
            ],
            'recent_appointments' => $recentAppointments
        ]);
    }
}
