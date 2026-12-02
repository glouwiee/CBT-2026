<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([ //ga wajib diisi, tp kalau diisi harus ymd
            'date' => 'nullable|date_format:Y-m-d',
        ]);
        //ambil tgl secara otomatis
        $date = $request->input('date', now()->toDateString());

        $students = User::where('role', 'siswa')
            ->orderBy('name')->get();

        $attendances = Attendance::whereDate('attendance_date', $date)
            ->pluck('status', 'student_id'); //pluck buat ambil kolom tertentu

        return view('guru.attendances.index', compact(
            'students', 'attendances', 'date'
        ));
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'attendance_date' => 'required|date_format:Y-m-d',
            'status' => 'required|array', //validasi wadah datanya
            'status.*' => 'required|in:hadir,izin,sakit,alfa', //validasi data didalam wadah
        ]);

        $students = User::where('role', 'siswa')->get();

        // Memastikan semua siswa sudah diabsen
        foreach ($students as $student) {
            //isset ngecek apakah variable udh ada nilainya
            if (!isset($validateData['status'][$student->id])) {
                return back()->withInput()->withErrors([
                    'status' => 'Status seluruh siswa wajib diisi.'
                ]);
            }
        }

        // Menyimpan absensi siswa
        //db::transaction itu kalau 1 gagal, semua gagal
        DB::transaction(function () use ($students, $validateData) {

            foreach ($students as $student) {
                Attendance::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'attendance_date' => $validateData['attendance_date'],
                    ],
                    [
                        'status' => $validateData['status'][$student->id],
                    ]
                );
            }

        });

        return redirect()->route('guru.attendances.index', [
            'date' => $validateData['attendance_date']
        ])->with('success', 'Absensi siswa berhasil disimpan!');
    }
}