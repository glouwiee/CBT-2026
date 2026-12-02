<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\KeyPicket;
use App\Models\User;
use Illuminate\Http\Request;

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
}