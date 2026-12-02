<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::where('student_id', Auth::id())
            ->orderByDesc('attendance_date')
            ->get();

        $total = $attendances->count();

        $hadir = $attendances->where('status', 'hadir')->count();
        $izin = $attendances->where('status', 'izin')->count();
        $sakit = $attendances->where('status', 'sakit')->count();
        $alfa = $attendances->where('status', 'alfa')->count();

        $percentage = 0;

        if ($total > 0) {
            $percentage = round(($hadir / $total) * 100);
        }

        return view('siswa.absensi', compact(
            'attendances',
            'total',
            'hadir',
            'izin',
            'sakit',
            'alfa',
            'percentage'
        ));
    }
}