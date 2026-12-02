@extends('layouts.siswa')

@section('title', 'Absensi Siswa')

@section('content')

<div class="breadcrumb">
    DeutschClass
</div>

<div class="page-heading">
    <h1>Riwayat Absensi Saya</h1>
</div>

{{-- Ringkasan Absensi --}}

<div class="sat-summary">

    <div class="sat-card">

        <div class="sat-card-info">

            <span>Kehadiran</span>

            <h2>{{ $total > 0 ? $percentage . '%' : '-' }}</h2>

            <small>Seluruh riwayat kehadiran</small>

        </div>

        <div class="sat-icon">
            <i data-lucide="check"></i>
        </div>

    </div>

    <div class="sat-card">

        <div class="sat-card-info">

            <span>Hadir</span>

            <h2>{{ $hadir }}</h2>

            <small>Dari {{ $total }} pertemuan</small>

        </div>

        <div class="sat-icon">
            <i data-lucide="calendar"></i>
        </div>

    </div>

    <div class="sat-card">

        <div class="sat-card-info">

            <span>Izin / Sakit / Alfa</span>

            <h2>{{ $izin }} / {{ $sakit }} / {{ $alfa }}</h2>

            <small>Rekap pribadi</small>

        </div>

        <div class="sat-icon">
            <i data-lucide="clock"></i>
        </div>

    </div>

</div>

{{-- Tabel Riwayat Absensi --}}

<div class="sat-table-panel">

    <table class="sat-table">

        <thead>

            <tr>
                <th>TANGGAL PEMBELAJARAN</th>
                <th>MATERI</th>
                <th>STATUS</th>
                <th>CATATAN</th>
            </tr>

        </thead>

        <tbody>

            @forelse($attendances as $attendance)

                @php
                    $status = strtolower($attendance->status);

                    if ($status == 'alpha') {
                        $status = 'alfa';
                    }
                @endphp

                <tr>

                    <td class="sat-date">

                        {{ \Carbon\Carbon::parse($attendance->attendance_date)->locale('id')->translatedFormat('d F Y') }}

                    </td>

                    <td>
                        {{ $attendance->material ?? '—' }}
                    </td>

                    <td>

                        <span class="sat-status {{ $status }}">

                            {{ ucfirst($status) }}

                        </span>

                    </td>

                    <td>
                        {{ $attendance->notes ?? '—' }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4">

                        <div class="sat-empty">

                            <i data-lucide="calendar"></i>

                            <h3>Belum ada riwayat absensi</h3>

                            <p>
                                Data kehadiran akan muncul setelah
                                guru menginput absensi.
                            </p>

                        </div>

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection