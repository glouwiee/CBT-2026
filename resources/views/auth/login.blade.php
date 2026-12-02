@extends('layouts.auth')

@section('title', 'Login')

@section('content')

<div class="auth-heading">

    <span class="auth-label">
        WILLKOMMEN
    </span>

    <h2>Selamat Datang!</h2>

    <p>Masuk untuk melanjutkan pembelajaran.</p>

</div>

<form action="{{ route('login.store') }}" method="POST">

    @csrf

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
               placeholder="Masukkan password"
               autocomplete="current-password"
               required>

    </div>

    <button type="submit" class="auth-button">

        Masuk

    </button>

</form>

<div class="auth-bottom">

    Belum punya akun?

    <a href="{{ route('register') }}">
        Daftar sekarang
    </a>

</div>

@endsection