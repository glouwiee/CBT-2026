@extends('layouts.auth')

@section('title', 'Lengkapi Profil')

@section('content')

<div class="auth-heading">

    <span class="auth-label">

        {{ $user->role === 'guru' ? 'IDENTITAS GURU' : 'IDENTITAS SISWA' }}

    </span>

    <h2>Lengkapi Profil</h2>

    <p>

        Lengkapi identitasmu sebelum masuk ke dashboard.

    </p>

</div>

<div class="auth-account">

    <span>Akun terdaftar</span>

    <strong>{{ $user->email }}</strong>

</div>

<form action="{{ route('profile.complete.store') }}"
      method="POST">

    @csrf

    <div class="auth-field">

        <label for="name">Nama Lengkap</label>

        <input type="text"
               id="name"
               name="name"
               value="{{ old('name', $user->name === 'Pengguna Baru' ? '' : $user->name) }}"
               placeholder="Masukkan nama lengkap"
               required>

    </div>

    @if($user->role === 'guru')

        <div class="auth-field">

            <label for="salutation">Sapaan</label>

            <select name="salutation"
                    id="salutation"
                    required>

                <option value="">
                    Pilih sapaan
                </option>

                <option value="Herr"
                    {{ old('salutation', $user->salutation) === 'Herr' ? 'selected' : '' }}>

                    Herr (Laki-laki)

                </option>

                <option value="Frau"
                    {{ old('salutation', $user->salutation) === 'Frau' ? 'selected' : '' }}>

                    Frau (Perempuan)

                </option>

            </select>

        </div>

    @else

        <div class="auth-field">

            <label for="nis">NIS</label>

            <input type="text"
                   id="nis"
                   name="nis"
                   value="{{ old('nis', $user->nis) }}"
                   placeholder="Masukkan NIS"
                   required>

        </div>

        <div class="auth-field">

            <label for="class_name">Kelas</label>

            <input type="text"
                   id="class_name"
                   name="class_name"
                   value="{{ old('class_name', $user->class_name) }}"
                   placeholder="Contoh: XI IPA 1"
                   required>

        </div>

    @endif

    <button type="submit" class="auth-button">

        Masuk Dashboard

    </button>

</form>

<form action="{{ route('logout') }}"
      method="POST"
      class="auth-logout">

    @csrf

    <button type="submit">

        Keluar dari akun

    </button>

</form>

@endsection