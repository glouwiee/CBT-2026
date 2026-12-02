<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - DeutschClass</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/siswa.css') }}">

    @stack('styles')
</head>
<body>

    <div class="student-layout">

        <aside class="siswa-sidebar">

            <div class="siswa-brand">
                <div class="siswa-logo">
                    <i data-lucide="graduation-cap"></i>
                </div>

                <div>
                    <h2>DeutschClass</h2>
                </div>
            </div>

            <div class="siswa-menu-label">
                RUANG KELAS
            </div>

            <nav class="siswa-navigation">

                <a href="{{ route('siswa.dashboard') }}"
                    class="siswa-menu {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-dashboard"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('siswa.materials.index') }}"
                    class="siswa-menu {{ request()->routeIs('siswa.materials.*') ? 'active' : '' }}">
                    <i data-lucide="book-open"></i>
                    <span>Materi Pembelajaran</span>
                </a>

                <a href="{{ route('siswa.exam-schedules.index') }}"
                    class="siswa-menu {{ request()->routeIs('siswa.exam-schedules.*') ? 'active' : '' }}">
                    <i data-lucide="calendar-days"></i>
                    <span>Jadwal Ulangan</span>
                </a>

                <a href="{{ route('siswa.homeworks.index') }}"
                    class="siswa-menu {{ request()->routeIs('siswa.homeworks.*') ? 'active' : '' }}">
                    <i data-lucide="clipboard-list"></i>
                    <span>Pekerjaan Rumah (PR)</span>
                </a>

                <a href="{{ route('siswa.dictionary.index') }}"
                    class="siswa-menu {{ request()->routeIs('siswa.dictionary.*') ? 'active' : '' }}">
                    <i data-lucide="book-a"></i>
                    <span>Rekomendasi Kamus</span>
                </a>

                <a href="{{ route('siswa.announcements.index') }}"
                    class="siswa-menu {{ request()->routeIs('siswa.announcements.*') ? 'active' : '' }}">
                    <i data-lucide="megaphone"></i>
                    <span>Pengumuman</span>
                </a>

                <a href="{{ route('siswa.key-pickets.index') }}"
                    class="siswa-menu {{ request()->routeIs('siswa.key-pickets.*') ? 'active' : '' }}">
                    <i data-lucide="key-round"></i>
                    <span>Jadwal Piket Kunci</span>
                </a>

                <a href="{{ route('siswa.attendances.index') }}"
                    class="siswa-menu {{ request()->routeIs('siswa.attendances.*') ? 'active' : '' }}">
                    <i data-lucide="clipboard-check"></i>
                    <span>Absensi Siswa</span>
                </a>

            </nav>

            <div class="siswa-sidebar-bottom">

                <a href="{{ route('siswa.profile.edit') }}"
                    class="siswa-profile">

                    <div class="siswa-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>

                    <div>
                        <strong>{{ Auth::user()->name }}</strong>
                        <small>Siswa · {{ Auth::user()->class_name ?? '-' }}</small>
                    </div>

                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="siswa-logout">
                        <i data-lucide="log-out"></i>
                        Keluar
                    </button>
                </form>

            </div>

        </aside>

        <main class="siswa-main">

            <header class="siswa-topbar">

                <div>
                    <h2>@yield('title', 'Dashboard')</h2>
                </div>

                <div class="siswa-topbar-right">

                    <div class="siswa-date">
                        <i data-lucide="calendar-days"></i>
                        {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                    </div>

                    <a href="{{ route('siswa.profile.edit') }}"
                        class="siswa-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </a>

                </div>

            </header>

            <div class="siswa-content">
                @yield('content')
            </div>

        </main>

    </div>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>

    @stack('scripts')

</body>
</html>