@extends('layouts.guru')

@section('title', 'Profil Guru')

@section('content')

<div class="breadcrumb">
    DeutschClass <span>/</span> Profil Guru
</div>

<div class="page-heading">
    <h2>Profil Saya</h2>
    <p>Kelola informasi akun guru.</p>
</div>

<div class="form-panel dc-profile-panel">

    <div class="dc-profile-header">
        <div class="dc-profile-avatar">
            {{ strtoupper(substr($user->name, 0, 2)) }}
        </div>

        <div>
            <h3>{{ $user->salutation }} {{ $user->name }}</h3>
            <p>Guru Bahasa Jerman</p>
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

    <form action="{{ route('guru.profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama lengkap</label>
        <input type="text" name="name"
               value="{{ old('name', $user->name) }}" required>

        <label>Sapaan</label>
        <select name="salutation" required>
            <option value="">Pilih sapaan</option>

            <option value="Herr"
                @selected(old('salutation', $user->salutation) == 'Herr')>
                Herr
            </option>

            <option value="Frau"
                @selected(old('salutation', $user->salutation) == 'Frau')>
                Frau
            </option>
        </select>

        <label>Email</label>
        <input type="email" value="{{ $user->email }}" readonly>

        <label>Role</label>
<input type="text" value="Guru" disabled>

        <div class="form-actions">
            <button type="submit" class="primary-button">
                Simpan Perubahan
            </button>
        </div>
    </form>

</div>

@endsection