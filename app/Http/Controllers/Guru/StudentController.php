<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Attendance;
use App\Models\ExamScore;
use App\Models\LanguageLevel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $classes = User::where('role', 'siswa')
            ->whereNotNull('class_name') //kelasnya kosong
            ->distinct() //ga nampilin data berulang kali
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

    public function create()
    {
        return view('guru.students.create');
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'name' => 'required|string|max:255',
            'nis' => 'required|string|max:30|unique:users,nis',
            'class_name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $validateData['password'] = Hash::make($request->password);
        $validateData['role'] = 'siswa';

        $student = User::create($validateData);

        $student->profile_completed = true;
        $student->save();

        return redirect()->route('guru.students.index')
            ->with('success', 'Data siswa berhasil ditambahkan!');
    }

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
            ->get();

        // Progress belajar setiap level
        $progress = [];

        foreach ($levels as $level) {
            $scores = $examScores->filter(function ($score) use ($level) {
                return $score->examSchedule->level_id == $level->id;
            });

            $progress[$level->id] = [
                'average' => $scores->isNotEmpty()
                    ? round($scores->avg('score'), 2)
                    : null,
                'total' => $scores->count(),
            ];
        }

        // Riwayat absensi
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