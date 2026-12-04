@extends('layouts.guru')

@section('title', 'Jadwal Ulangan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/exam-schedules.css') }}">
@endpush

@section('content')

<div class="breadcrumb">DeutschClass <span>/</span> Jadwal Ulangan</div>

<div class="page-heading schedule-heading">
    <h2>Jadwal Ulangan</h2>
    <a href="{{ route('guru.exam-schedules.create') }}" class="schedule-add-btn">
        <i data-lucide="plus"></i>
        Tambah Jadwal
    </a>
</div>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert-error">{{ session('error') }}</div>
@endif

<div class="schedule-list">
    @forelse ($schedules as $schedule)
        @php
        //startofday buat mulai  hitungan ke awal hari 00:00
            $examDate = \Carbon\Carbon::parse($schedule->exam_date)->startOfDay(); 
        //ambil tanggal harini langsung pukul 00:00
            $today = \Carbon\Carbon::today();
            //diffindays buat ngitung selisih kelipatan 2
            $diffDays = $today->diffInDays($examDate, false);

            //kalau selisihnya 0 hari maka tampilin hari ini
            if ($diffDays == 0) {
                $statusText = 'Hari ini';
                $statusClass = 'status-today';
            
            //kalo selisih lebih dari 0 hari sampe 7 maka tampilin jumlah harinya
            } elseif ($diffDays > 0 && $diffDays <= 7) {
                $statusText = $diffDays . ' hari lagi';
                $statusClass = 'status-soon';
            
            //kalo lebih dari 7 hari 
            } elseif ($diffDays > 7) {
                $statusText = 'Akan datang';
                $statusClass = 'status-upcoming';
            } else {
                $statusText = 'Selesai';
                $statusClass = 'status-done';
            }
        @endphp

        <article class="schedule-card">
            <div class="schedule-date-box">
                <span class="schedule-date-day">{{ $examDate->format('d') }}</span>
                <span class="schedule-date-month">{{ strtoupper($examDate->format('M')) }}</span>
            </div>

            <div class="schedule-info">
                <div class="schedule-label">NAMA ULANGAN</div>
                <h3>{{ $schedule->title }}</h3>
                <p class="schedule-meta">
                    <span class="schedule-level-pill">{{ $schedule->level?->level_name ?? '-' }}</span>
                </p>
            </div>

           <div class="schedule-details">
    <div class="schedule-label">MATERI YANG DIUJIKAN</div>

    @forelse ($schedule->materials as $material)
        <p>• {{ $material->title }}</p>
    @empty
        <p>Belum ada materi yang dipilih.</p>
    @endforelse

    @if ($schedule->description)
        <p>{{ $schedule->description }}</p>
    @endif
</div>

            <div class="schedule-right">
                <span class="schedule-status {{ $statusClass }}">{{ $statusText }}</span>

                <div class="schedule-actions">
                    <a href="{{ route('guru.exam-schedules.show', $schedule->id) }}"
                         class="schedule-action-btn score-btn">
                            <i data-lucide="clipboard-check"></i>
                               Input Nilai
                    </a>

                    <a href="{{ route('guru.exam-schedules.edit', $schedule->id) }}" class="schedule-action-btn" title="Edit Jadwal"><i data-lucide="pencil"></i> Edit</a>

                    <form action="{{ route('guru.exam-schedules.destroy', $schedule->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jadwal ulangan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="schedule-action-btn delete-btn" title="Hapus Jadwal"><i data-lucide="trash-2"></i> Hapus</button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <div class="schedule-empty">
            <p>Belum ada jadwal ulangan yang dibuat.</p>
            <a href="{{ route('guru.exam-schedules.create') }}" class="schedule-add-btn">
                <i data-lucide="plus"></i>
                Tambah Jadwal Pertama
            </a>
        </div>
    @endforelse
</div>

@endsection