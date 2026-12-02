@extends('layouts.auth')

@section('title', 'Register')

@section('content')

<div class="auth-heading">

    <span class="auth-label">
        WILLKOMMEN
    </span>

    <h2>Buat Akun</h2>

    <p>Bergabung bersama DeutschClass.</p>

</div>

<form action="{{ route('register.store') }}" method="POST">

    @csrf

    <div class="auth-field">

        <label>Daftar sebagai</label>

        <div class="role-options">

            <label class="role-option">

                <input type="radio"
                       name="role"
                       value="guru"
                       {{ old('role') == 'guru' ? 'checked' : '' }}>

                <div>

                    <strong>Guru</strong>

                    <small>Lehrer / Lehrerin</small>

                </div>

            </label>

            <label class="role-option">

                <input type="radio"
                       name="role"
                       value="siswa"
                       {{ old('role', 'siswa') == 'siswa' ? 'checked' : '' }}>

                <div>

                    <strong>Siswa</strong>

                    <small>Schüler / Schülerin</small>

                </div>

            </label>

        </div>

    </div>

    <div class="auth-field">

        <label for="email">Email</label>

        <input type="email"
               id="email"
               name="email"
               value="{{ old('email') }}"
               placeholder="Masukkan email"
               autocomplete="email"
               required>

    </div>

    <div class="auth-field">

        <label for="password">Password</label>

        <input type="password"
               id="password"
               name="password"
               placeholder="Minimal 8 karakter"
               autocomplete="new-password"
               minlength="8"
               required>

    </div>

    <div class="auth-field">

        <label for="password_confirmation">
            Konfirmasi Password
        </label>

        <input type="password"
               id="password_confirmation"
               name="password_confirmation"
               placeholder="Ulangi password"
               autocomplete="new-password"
               required>

    </div>

    <div class="auth-field" id="teacher-code-field" hidden>

        <label for="teacher_code">
            Kode Registrasi Guru
        </label>

        <input type="password"
               id="teacher_code"
               name="teacher_code"
               placeholder="Masukkan kode khusus guru">

    </div>

    <button type="submit" class="auth-button">

        Daftar

    </button>

</form>

<div class="auth-bottom">

    Sudah punya akun?

    <a href="{{ route('login') }}">
        Masuk
    </a>

</div>

@endsection

@push('scripts')

<script>
    //querryselectorall buat ambil semua elemen html 
    const roles = document.querySelectorAll('input[name="role"]');

    const codeField = document.getElementById('teacher-code-field');

    const codeInput = document.getElementById('teacher_code');

    function updateRole() {

        const selectedRole =
            document.querySelector('input[name="role"]:checked');

        const isTeacher =
            selectedRole && selectedRole.value === 'guru';

        codeField.hidden = !isTeacher;
        //aktifin special token
        codeInput.required = isTeacher;
        //menentukan input wajib isi
        codeInput.disabled = !isTeacher;

        if (!isTeacher) {
            codeInput.value = '';
        } //kalo siswa kosongin kode khusus
    }

    roles.forEach(function (role) {

        role.addEventListener('change', updateRole);

    }); //menyimpan perubahan role

    updateRole();

</script>

@endpush