<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\KeyPicket;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KeyPicketController extends Controller
{
    public function index()
    {
        $students = User::where('role', 'siswa')
            ->orderBy('name')->get();

        $pickets = KeyPicket::with(['student1', 'student2'])
            ->orderBy('picket_date')->get();

        return view('guru.key-pickets.index', compact('students', 'pickets'));
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'picket_date' => 'required|date',
            'student_1_id' => 'required|exists:users,id,role,siswa',
            'student_2_id' => 'required|different:student_1_id|exists:users,id,role,siswa',
        ]);

        // Mengecek jadwal piket siswa
        $error = $this->checkPicket($validateData);

        if ($error) {
            return back()->withInput()->withErrors([
                'picket' => $error
            ]);
        }

        KeyPicket::create($validateData);

        return redirect()->route('guru.key-pickets.index')
            ->with('success', 'Jadwal piket berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $picket = KeyPicket::findOrFail($id);

        $students = User::where('role', 'siswa')
            ->orderBy('name')->get();

        return view('guru.key-pickets.edit', compact('picket', 'students'));
    }

    public function update(Request $request, $id)
    {
        $picket = KeyPicket::findOrFail($id);

        $validateData = $request->validate([
            'picket_date' => 'required|date',
            'student_1_id' => 'required|exists:users,id,role,siswa',
            'student_2_id' => 'required|different:student_1_id|exists:users,id,role,siswa',
        ]);

        // Mengecek jadwal selain jadwal yang sedang diedit
        $error = $this->checkPicket($validateData, $id);

        if ($error) {
            return back()->withInput()->withErrors([
                'picket' => $error
            ]);
        }

        $picket->update($validateData);

        return redirect()->route('guru.key-pickets.index')
            ->with('success', 'Jadwal piket berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $picket = KeyPicket::findOrFail($id);
        $picket->delete();

        return redirect()->route('guru.key-pickets.index')
            ->with('success', 'Jadwal piket berhasil dihapus!');
    }

    // Validasi maksimal 1 kali piket dalam 2 minggu
    private function checkPicket($data, $id = null)
    {
        $startDate = Carbon::parse($data['picket_date'])
            ->subDays(13)->toDateString();

        $endDate = Carbon::parse($data['picket_date'])
            ->addDays(13)->toDateString();

        $students = [
            $data['student_1_id'],
            $data['student_2_id']
        ];

        foreach ($students as $studentId) {

            $query = KeyPicket::whereBetween('picket_date', [
                $startDate, $endDate
            ])->where(function ($query) use ($studentId) {
                $query->where('student_1_id', $studentId)
                    ->orWhere('student_2_id', $studentId);
            });

            // Mengabaikan jadwal yang sedang diedit
            if ($id !== null) {
                $query->where('id', '!=', $id);
            }

            if ($query->exists()) {
                $student = User::findOrFail($studentId);

                return $student->name .
                    ' sudah memiliki jadwal piket dalam rentang 2 minggu. Silakan pilih siswa lain.';
            }
        }

        return null;
    }
}