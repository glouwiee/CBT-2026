<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Announcement;
use App\Models\KeyPicket;
use App\Models\Homework;
use App\Models\ExamSchedule;
use App\Models\Material;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $student = User::findOrFail(Auth::id());
        $today = today();

        // Sapaan siswa
        $hour = now()->hour;

        if ($hour < 11) {
            $greeting = 'Guten Morgen';
        } elseif ($hour < 18) {
            $greeting = 'Guten Tag';
        } else {
            $greeting = 'Guten Abend';
        }

        // Pengumuman terbaru
        $announcement = Announcement::with('user')
            ->whereDate('announcement_date', '<=', $today)
            ->latest('announcement_date')
            ->latest('id')
            ->first();

        // Piket kunci hari ini
        $keyPickets = KeyPicket::with(['student1', 'student2'])
            ->whereDate('picket_date', $today)
            ->get();

        // PR yang belum dikumpulkan dari hari ini atau kemarin
        $homeworks = Homework::whereDate('assigned_at', '<=', $today)
            ->whereDoesntHave('submissions', function ($query) {
                $query->where('student_id', Auth::id())
                    ->whereNotNull('submitted_at');
            })
            ->orderBy('deadline')
            ->get();

        // Jadwal ulangan terdekat
        $exam = ExamSchedule::whereDate('exam_date', '>=', $today)
            ->orderBy('exam_date')
            ->first();

        // Materi terbaru
        $materials = Material::with('category')
            ->latest()
            ->take(3)
            ->get();

        return view('siswa.dashboard', compact(
            'student',
            'greeting',
            'announcement',
            'keyPickets',
            'homeworks',
            'exam',
            'materials'
        ));
    }
}