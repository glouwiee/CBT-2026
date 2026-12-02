@extends('layouts.guru')

@section('title', 'Tambah Siswa')

@section('content')

<div class="breadcrumb">
    DeutschClass / Data Siswa / Tambah Siswa
</div>

<div class="student-heading">
    <h1>Tambah Siswa</h1>
</div>

@if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="student-form-panel">

    <h3>Informasi Siswa</h3>

    <p>Lengkapi data dan akun siswa baru.</p>

    <form action="{{ route('guru.students.store') }}"
          method="POST">

        @csrf

        <div class="student-form-grid">

            <div class="student-field">
                <label>Nama Lengkap</label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       required>
            </div>

            <div class="student-field">
                <label>NIS</label>

                <input type="text"
                       name="nis"
                       value="{{ old('nis') }}"
                       placeholder="Masukkan NIS"
                       required>
            </div>

            <div class="student-field">
                <label>Kelas</label>

                <input type="text"
                       name="class_name"
                       value="{{ old('class_name') }}"
                       placeholder="Contoh: XII TKJ 1"
                       required>
            </div>

            <div class="student-field">
                <label>Email</label>

                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="Masukkan email siswa"
                       required>
            </div>

            <div class="student-field">
                <label>Password</label>

                <input type="password"
                       name="password"
                       placeholder="Minimal 8 karakter"
                       autocomplete="new-password"
                       required>
            </div>

            <div class="student-field">
                <label>Konfirmasi Password</label>

                <input type="password"
                       name="password_confirmation"
                       placeholder="Ulangi password"
                       autocomplete="new-password"
                       required>
            </div>

        </div>

        <div class="student-form-actions">

            <a href="{{ route('guru.students.index') }}"
               class="student-cancel">
                Batal
            </a>

            <button type="submit" class="student-add">
                Simpan Siswa
            </button>

        </div>

    </form>

</div>

@endsection