@extends('layouts.guru')

@section('title', 'Dashboard')

@section('content')

<div class="welcome">

    <small>
        {{ strtoupper($sapaan) }},
        {{ strtoupper(trim($user->salutation . ' ' . $user->name)) }}!
    </small>

    <h2>Ringkasan kelas hari ini.</h2>

    <p>Pantau kegiatan belajar Bahasa Jerman dalam satu tempat.</p>

    <a href="{{ route('guru.announcements.create') }}"
       class="add-button">

        <i data-lucide="plus"></i>
        Tambah Pengumuman

    </a>

</div>

{{-- KARTU RINGKASAN --}}
{{--di controller guru--}}
<div class="dashboard-cards">

    <div class="dashboard-card">

        <div>
            <small>Total Siswa</small>
            <h1>{{ $totalSiswa }}</h1>
            <p>Seluruh siswa yang terdaftar</p>
        </div>

        <div class="card-icon"><i data-lucide="users"></i></div>

    </div>

    <div class="dashboard-card">

        <div>
            <small>Total Materi</small>
            <h1>{{ $totalMateri }}</h1>
            <p>Materi pembelajaran</p>
        </div>

        <div class="card-icon"><i data-lucide="book-open"></i></div>

    </div>

    <div class="dashboard-card">

        <div>
            <small>Total PR Aktif</small>
            <h1>{{ $totalPR }}</h1>
            <p>PR yang sedang berjalan</p>
        </div>

        <div class="card-icon"><i data-lucide="clipboard-list"></i></div>

    </div>

</div>

{{-- JADWAL ULANGAN DAN PENGUMUMAN --}}

<div class="dashboard-middle">

    <div class="dashboard-box">

        <div class="box-header">

            <h3>Jadwal Ulangan & Pengumuman</h3>

            <a href="{{ route('guru.exam-schedules.index') }}">
                Lihat semua <i data-lucide="arrow-right"></i>
            </a>

        </div>

        @if($ulangan)

            <div class="schedule-item">

                <div class="date-box">

                    <strong> {{--misahin angka tanggal sama bulan, si carbon buat olah--}}
                        {{ \Carbon\Carbon::parse($ulangan->exam_date)->format('d') }}
                    </strong>

                    <small> {{--translatedformat buat bahasa carbon jadi bulan--}}
                        {{ strtoupper(\Carbon\Carbon::parse($ulangan->exam_date)->translatedFormat('M')) }}
                    </small>
                {{--strong small buat tampilan--}}
                </div>

                <div>

                    <small class="orange-text">ULANGAN</small>

                    <h4>{{ $ulangan->title }}</h4>

                    <p> {{--ambil materi sesuai ulangannya--}}
                        Materi: {{ $ulangan->description ?? '-' }}
                    </p>

                </div>

            </div>

        @else

            <div class="dashboard-empty">

                <div class="empty-icon"><i data-lucide="calendar-days"></i></div>

                <h4>Belum ada jadwal ulangan</h4>

                <p>Jadwal ulangan yang akan datang muncul di sini.</p>

                <a href="{{ route('guru.exam-schedules.create') }}">
                    <i data-lucide="plus"></i>
                    Tambah Jadwal Ulangan
                </a>

            </div>

        @endif

        @if($pengumuman)

            <div class="announcement-item">

                <span><i data-lucide="megaphone"></i></span>

                <div>

                    <small>Pengumuman terbaru</small>

                    <h4>{{ $pengumuman->title }}</h4>

                    <p> {{--illuminate support buat olah text dari pengumuman yang kolom text--}}
                        {{ \Illuminate\Support\Str::limit($pengumuman->content, 150) }}
                    </p>

                    <a href="{{ route('guru.announcements.index') }}"
                       class="dashboard-link">

                        Lihat pengumuman <i data-lucide="arrow-right"></i>

                    </a>

                </div>

            </div>

        @else

            <div class="announcement-item">

                <span><i data-lucide="megaphone"></i></span>

                <div>

                    <small>Pengumuman terbaru</small>

                    <h4>Belum ada pengumuman</h4>

                    <p>Pengumuman terbaru akan ditampilkan di sini.</p>

                    <a href="{{ route('guru.announcements.create') }}"
                       class="dashboard-link">

                        <i data-lucide="plus"></i>
                        Buat Pengumuman

                    </a>

                </div>

            </div>

        @endif

    </div>

    {{-- JADWAL PIKET --}}

    <div class="dashboard-box picket-box">

        <div class="box-header">

            <h3>Jadwal Piket Ambil Kunci</h3>

            <a href="{{ route('guru.key-pickets.index') }}">
                Lihat semua <i data-lucide="arrow-right"></i>
            </a>

        </div>

        <small>JADWAL MINGGU INI</small>

        @if($piket)

            <h4>

                {{ \Carbon\Carbon::parse($piket->picket_date)
                    ->locale('id')
                    ->translatedFormat('l, d F Y') }}

            </h4>

            <div class="picket-students">

                <div>

                    <small>01</small>

                    <strong>
                        {{ $piket->student1?->name ?? '-' }}
                    </strong>

                </div>

                <div>

                    <small>02</small>

                    <strong>
                        {{ $piket->student2?->name ?? '-' }}
                    </strong>

                </div>

            </div>

            <p class="picket-note">
                <i data-lucide="key-round"></i>
                Ambil kunci ruang Bahasa Jerman
            </p>

        @else

            <div class="dashboard-empty">

                <div class="empty-icon"><i data-lucide="key-round"></i></div>

                <h4>Belum ada jadwal piket</h4>

                <p>Belum ada siswa yang dijadwalkan untuk mengambil kunci.</p>

                <a href="{{ route('guru.key-pickets.index') }}">
                    Kelola Jadwal Piket <i data-lucide="arrow-right"></i>
                </a>

            </div>

        @endif

    </div>

</div>

{{-- REKAP ABSENSI --}}

<div class="dashboard-box attendance-box">

    <div class="box-header">

        <div>

            <small>REKAP HARI INI</small>

            <h3>Ringkasan Rekap Absensi</h3>

        </div>

        <a href="{{ route('guru.attendances.index') }}">
            Kelola Absensi <i data-lucide="arrow-right"></i>
        </a>

    </div>

    <div class="attendance-summary">

        <div>
            <h2><i data-lucide="circle-check"></i>{{ $hadir }}</h2>
            <p>Hadir</p>
        </div>

        <div>
            <h2><i data-lucide="clock-3"></i>{{ $izin }}</h2>
            <p>Izin</p>
        </div>

        <div>
            <h2><i data-lucide="heart-pulse"></i>{{ $sakit }}</h2>
            <p>Sakit</p>
        </div>

        <div>
            <h2><i data-lucide="circle-x"></i>{{ $alfa }}</h2>
            <p>Alfa</p>
        </div>

    </div>

</div>

@endsection