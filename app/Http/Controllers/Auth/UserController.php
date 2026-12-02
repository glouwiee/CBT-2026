<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Menampilkan halaman login
    public function index()
    {
        return view('auth.login');
    }

    // Menampilkan halaman registrasi
    public function create()
    {
        return view('auth.register');
    }

    // Menyimpan akun baru
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'role' => 'required|in:guru,siswa',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'teacher_code' => 'required_if:role,guru|nullable|string',
        ]);

        if ($request->role == 'guru') {
            $code = config('deutschclass.teacher_registration_code');
            //hash equals buat bandingin 2 string, $code ambil dari config
            if (!$code || !hash_equals($code, $request->teacher_code)) {
                return back()->withErrors([
                    'teacher_code' => 'Kode registrasi guru salah.',
                ])->withInput($request->only('email', 'role')); //biar user ga input email, role lagi
            }
        }

        unset($validateData['teacher_code']);

        $validateData['name'] = 'Pengguna Baru';
        $validateData['password'] = Hash::make($request->password);

        User::create($validateData);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Memproses login
    public function login(Request $request)
    {
        $validateData = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($validateData)) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        $user = User::findOrFail(Auth::id());
        //!in array buat usir pengguna role selain guru dan siswa
        if (!in_array($user->role, ['guru', 'siswa'])) {
            return $this->logout($request);
        }
        //kalau profile belom lengkap bakal ke profile complete blade
        if (!$user->profile_completed) {
            return redirect()->route('profile.complete');
        }
        //kalo lengkap ke dashboard
        return redirect()->route($user->role . '.dashboard');
    }

    // Menampilkan halaman lengkapi profil
    public function completeProfile()
    {
        $user = User::findOrFail(Auth::id());

        abort_unless(in_array($user->role, ['guru', 'siswa']), 403);

        if ($user->profile_completed) {
            return redirect()->route($user->role . '.dashboard');
        }

        return view('auth.complete-profile', compact('user'));
    }

    // Menyimpan kelengkapan profil
    public function saveProfile(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        abort_unless(in_array($user->role, ['guru', 'siswa']), 403);

        if ($user->profile_completed) {
            return redirect()->route($user->role . '.dashboard');
        }

        if ($user->role == 'guru') {
            $validateData = $request->validate([
                'name' => 'required|string|max:255',
                'salutation' => 'required|in:Herr,Frau',
            ]);
        } else {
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
        }

        $validateData['profile_completed'] = true;

        User::where('id', $user->id)->update($validateData);

        return redirect()->route($user->role . '.dashboard')
            ->with('success', 'Profil berhasil dilengkapi!');
    }

    // Keluar dari akun
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}