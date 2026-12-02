<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Material;
use App\Models\Homework;
use App\Models\ExamSchedule;
use App\Models\Announcement;
use App\Models\KeyPicket;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;

class GuruController extends Controller
{
    public function dashboard()
    {
        $user = User::findOrFail(Auth::id());
        $today = today();

        // Ringkasan kelas
        $totalSiswa = User::where('role', 'siswa')->count();
        $totalMateri = Material::count();

        $totalPR = Homework::where('teacher_id', $user->id)
            ->whereDate('assigned_at', '<=', $today)
            ->where('deadline', '>=', now())
            ->count();

        // Jadwal ulangan terdekat
        $ulangan = ExamSchedule::whereDate('exam_date', '>=', $today)
            ->orderBy('exam_date')
            ->first();

        // Pengumuman terbaru
        $pengumuman = Announcement::whereDate('announcement_date', '<=', $today)
            ->latest('announcement_date')
            ->latest('id')
            ->first();

        // Jadwal piket minggu ini
        $piket = KeyPicket::with(['student1', 'student2'])
            ->whereDate('picket_date', '>=', $today)
            ->whereDate('picket_date', '<=', now()->endOfWeek())
            ->orderBy('picket_date')
            ->first();

        // Rekap absensi
        $absensi = Attendance::whereDate('attendance_date', $today)
            ->get();

        $status = $absensi->pluck('status')
            ->map(fn ($item) => strtolower($item))
            ->countBy();

        $hadir = $status->get('hadir', 0);
        $izin = $status->get('izin', 0);
        $sakit = $status->get('sakit', 0);
        $alfa = $status->get('alfa', 0);

        // Sapaan berdasarkan waktu
        $jam = now()->hour;

        if ($jam < 11) {
            $sapaan = 'Selamat pagi';
        } elseif ($jam < 15) {
            $sapaan = 'Selamat siang';
        } elseif ($jam < 18) {
            $sapaan = 'Selamat sore';
        } else {
            $sapaan = 'Selamat malam';
        }

        //compact kirim variable controller ke blade
        return view('guru.dashboard', compact(
            'user',
            'totalSiswa',
            'totalMateri',
            'totalPR',
            'ulangan',
            'pengumuman',
            'piket',
            'hadir',
            'izin',
            'sakit',
            'alfa',
            'sapaan'
        ));
    }
}