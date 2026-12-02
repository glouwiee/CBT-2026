<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - DeutschClass</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @stack('styles')
</head>
<body>

    <div class="sidebar">
        <div class="logo">
            <h2><i data-lucide="graduation-cap"></i> DeutschClass</h2>
        </div>

        <a href="{{ route('guru.dashboard') }}"
            class="menu-item {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
            <span><i data-lucide="layout-dashboard"></i></span> Dashboard
        </a>

        <a href="{{ route('guru.materials.index') }}"
            class="menu-item {{ request()->routeIs('guru.materials.*') ? 'active' : '' }}">
            <span><i data-lucide="book-open"></i></span> Materi Pembelajaran
        </a>

        <a href="{{ route('guru.exam-schedules.index') }}"
            class="menu-item {{ request()->routeIs('guru.exam-schedules.*') ? 'active' : '' }}">
            <span><i data-lucide="calendar-days"></i></span> Jadwal Ulangan
        </a>

        <a href="{{ route('guru.homeworks.index') }}"
            class="menu-item {{ request()->routeIs('guru.homeworks.*') ? 'active' : '' }}">
            <span><i data-lucide="clipboard-list"></i></span> Pekerjaan Rumah (PR)
        </a>

        <a href="{{ route('guru.dictionary.index') }}"
            class="menu-item {{ request()->routeIs('guru.dictionary.*') ? 'active' : '' }}">
            <span><i data-lucide="book-a"></i></span> Rekomendasi Kamus
        </a>

        <a href="{{ route('guru.announcements.index') }}"
            class="menu-item {{ request()->routeIs('guru.announcements.*') ? 'active' : '' }}">
            <span><i data-lucide="megaphone"></i></span> Pengumuman
        </a>

        <a href="{{ route('guru.key-pickets.index') }}"
            class="menu-item {{ request()->routeIs('guru.key-pickets.*') ? 'active' : '' }}">
            <span><i data-lucide="key-round"></i></span> Jadwal Piket Kunci
        </a>

        <a href="{{ route('guru.attendances.index') }}"
            class="menu-item {{ request()->routeIs('guru.attendances.*') ? 'active' : '' }}">
            <span><i data-lucide="clipboard-check"></i></span> Absensi Siswa
        </a>

        <a href="{{ route('guru.students.index') }}"
            class="menu-item {{ request()->routeIs('guru.students.*') ? 'active' : '' }}">
            <span><i data-lucide="users"></i></span> Data Siswa
        </a>

        <div class="profile">
            <div class="profile-icon">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>

            <div>
                <strong>{{ Auth::user()->salutation }} {{ Auth::user()->name }}</strong>
                <p><a href="{{ route('guru.profile.edit') }}">Edit profil</a></p>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout">
                <i data-lucide="log-out"></i> Keluar
            </button>
        </form>
    </div>

    <div class="main">
        <div class="topbar">
            <div>
                <h3>@yield('title')</h3>
            </div>

            <div class="topbar-right">
                <span>{{ now()->translatedFormat('D, d F Y') }}</span>

                <div class="profile-icon">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
            </div>
        </div>

        <div class="content">
            @yield('content')
        </div>
    </div>

    <!-- Menampilkan Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>

</body>
</html>