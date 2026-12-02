@extends('layouts.siswa')

@section('title', 'Profil Siswa')

@section('content')

<div class="breadcrumb">
    DeutschClass <span>/</span> Profil Siswa
</div>

<div class="page-heading">
    <h2>Profil Saya</h2>
    <p>Kelola informasi akun siswa.</p>
</div>

<div class="form-panel dc-profile-panel">

    <div class="dc-profile-header">
        <div class="dc-profile-avatar">
            {{ strtoupper(substr($user->name, 0, 2)) }}
        </div>

        <div>
            <h3>{{ $user->name }}</h3>
            <p>Siswa · {{ $user->class_name }}</p>
        </div>
    </div>

    @if (session('success'))
        <div class="dc-profile-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('siswa.profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama lengkap</label>
        <input type="text" name="name"
               value="{{ old('name', $user->name) }}" required>

        <label>NIS</label>
        <input type="text" name="nis"
               value="{{ old('nis', $user->nis) }}" required>

        <label>Kelas</label>
        <input type="text" name="class_name"
               value="{{ old('class_name', $user->class_name) }}"
               placeholder="Contoh: XI TEK 1" required>

        <label>Email</label>
        <input type="email" value="{{ $user->email }}" readonly>

<label>Role</label>
<input type="text" value="Siswa" disabled>

        <div class="form-actions">
            <button type="submit" class="primary-button">
                Simpan Perubahan
            </button>
        </div>
    </form>

</div>

@endsection