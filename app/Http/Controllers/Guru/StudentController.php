<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Attendance;
use App\Models\ExamScore;
use App\Models\LanguageLevel;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $classes = User::where('role', 'siswa')
            ->whereNotNull('class_name') //kelasnya kosong
            ->distinct() //ga nampilin nama kelas berulang kali
            ->orderBy('class_name')
            ->pluck('class_name');

        $query = User::where('role', 'siswa');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('nis', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('class_name')) {
            //query ambil data berdasarkan kelas aja
            $query->where('class_name', $request->class_name);
        }

        $students = $query->orderBy('name')->get();
        $totalStudents = $students->count();

        return view('guru.students.index', compact(
            'students',
            'classes',
            'totalStudents'
        ));
    }
    //detail siswa
    public function show($id)
    {
        $student = User::with('level')
            ->where('role', 'siswa')
            ->findOrFail($id);

        $levels = LanguageLevel::orderBy('level_name')->get();

        // Riwayat nilai ulangan
        $examScores = ExamScore::with([
            'examSchedule.level',
            'teacher'
        ])
            ->where('student_id', $id)
            ->latest()
            ->get(); //ambil semua data ulangan yg uda disaring

        // Progress belajar setiap level
        //array kosong buat simpen perhitungan progress siswa
        $progress = [];

        foreach ($levels as $level) {
            //examscores dapet nilai setelah difilter pake level biar tau levelnya dmna
            $scores = $examScores->filter(function ($score) use ($level) {
                //return nampilin nilai ulangan yang sesuai sama levelnya
                return $score->examSchedule->level_id == $level->id;
            });

            $progress[$level->id] = [
                //ngecek ada nilai ulangan ga di level nya
                'average' => $scores->isNotEmpty()
                //kalo ada berarti itung score terus dibuletin 2 angka dibelakang koma
                    ? round($scores->avg('score'), 2)
                    //kalo gaada berarti ya null
                    : null,
                'total' => $scores->count(),
            ];
        }

        // Riwayat absensi - ambil data di model
        $attendances = Attendance::where('student_id', $id)
            ->orderByDesc('attendance_date')
            ->get();

        $hadir = $attendances->where('status', 'hadir')->count();
        $izin = $attendances->where('status', 'izin')->count();
        $sakit = $attendances->where('status', 'sakit')->count();
        $alfa = $attendances->where('status', 'alfa')->count();

        return view('guru.students.show', compact(
            'student',
            'levels',
            'examScores',
            'progress',
            'attendances',
            'hadir',
            'izin',
            'sakit',
            'alfa'
        ));
    }

    // Memperbarui level bahasa Jerman siswa
    public function updateLevel(Request $request, $id)
    {
        $student = User::where('role', 'siswa')
            ->findOrFail($id);

        $validateData = $request->validate([
            'level_id' => 'required|exists:language_levels,id',
        ]);

        $student->update($validateData);

        return redirect()
            ->route('guru.students.show', $id)
            ->with('success', 'Level bahasa Jerman siswa berhasil diperbarui!');
    }
}