@extends('layouts.siswa')

@section('title', 'Jadwal Ulangan')

@section('content')

<div class="breadcrumb">
    DeutschClass
</div>

<div class="page-heading">
    <h1>Jadwal Ulangan</h1>
</div>

<div class="se-grid">

    @forelse ($exams as $exam)

        @php
            $score = $scores->get($exam->id);
        @endphp

        <div class="sd-card se-card">

            <div class="se-card-top">

                <div class="sd-file-icon">
                    <i data-lucide="calendar-days"></i>
                </div>

                @if (\Carbon\Carbon::parse($exam->exam_date)->isToday())

                    <span class="sd-badge gold">Hari ini</span>

                @elseif (\Carbon\Carbon::parse($exam->exam_date)->isFuture())

                    <span class="sd-badge gold">Mendatang</span>

                @else

                    <span class="se-past">Terlewati</span>

                @endif

            </div>

            <span class="sd-badge gold">
                {{ $exam->level->level_name ?? '-' }}
            </span>

            <h3>{{ $exam->title }}</h3>

            <div class="se-date">
                <i data-lucide="calendar-days"></i>

                {{ \Carbon\Carbon::parse($exam->exam_date)->locale('id')->translatedFormat('l, d F Y') }}
            </div>

            <div class="se-material">
    <span>Materi yang diujikan:</span>

    @forelse ($exam->materials as $material)
        <p>• {{ $material->title }}</p>
    @empty
        <p>Belum ada materi yang dipilih.</p>
    @endforelse

    @if ($exam->description)
        <p>{{ $exam->description }}</p>
    @endif
</div>

            <div class="se-score-panel">

                <span>Nilai Ulangan</span>

                @if ($score)

                    <h2>{{ $score->score + 0 }}</h2>

                    <p>
                        Guru Penilai:
                        {{ $score->teacher->name ?? '-' }}
                    </p>

                @else

                    <h2>—</h2>

                    <p>Belum dinilai</p>

                @endif

            </div>

        </div>

    @empty

        <div class="sd-card sm-empty">

            <h3>Belum ada jadwal ulangan</h3>

            <p>Jadwal dari guru akan muncul di sini.</p>

        </div>

    @endforelse

</div>

@endsection