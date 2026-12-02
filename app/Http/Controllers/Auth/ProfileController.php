<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function editTeacher()
    {
        $user = Auth::user();

        return view('guru.profile.edit', compact('user'));
    }

    public function updateTeacher(Request $request)
    {
        $validateData = $request->validate([
            'name' => 'required|string|max:255',
            'salutation' => 'required|in:Herr,Frau',
        ]);

        $user = User::findOrFail(Auth::id());
        $user->update($validateData);

        return redirect()->route('guru.profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function editStudent()
    {
        $user = Auth::user();

        return view('siswa.profile.edit', compact('user'));
    }

    public function updateStudent(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        $validateData = $request->validate([
            'name' => 'required|string|max:255',
            'nis' => [
                'required',
                'string',
                'max:30',
                Rule::unique('users', 'nis')->ignore($user->id),
            ],
            'class_name' => 'required|string|max:100',
        ]);

        $user->update($validateData);

        return redirect()->route('siswa.profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}