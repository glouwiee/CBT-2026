@extends('layouts.guru')

@section('title', 'Detail PR')

@section('content')

<div class="breadcrumb">
    DeutschClass <span>/</span> Board PR
    <span>/</span> Detail PR
</div>

<div class="page-heading">
    <h2>Detail Pekerjaan Rumah</h2>

    <a href="{{ route('guru.homeworks.index') }}"
       class="primary-button">
        Kembali
    </a>
</div>

@if (session('success'))
    <div class="alert-success">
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

<div class="form-panel">

    <span class="category-badge">
        {{ $homework->category?->name ?? '-' }}
    </span>

    <h2>{{ $homework->title }}</h2>

    <div class="pr-detail-info">

        <div>
            <small>Level Bahasa</small>
            <strong>{{ $homework->level?->level_name ?? '-' }}</strong>
        </div>

        <div>
            <small>Tanggal Penugasan</small>
            <strong>
                {{ $homework->assigned_at->format('d/m/Y') }}
            </strong>
        </div>

        <div>
            <small>Deadline</small>
            <strong>
                {{ $homework->deadline->format('d/m/Y H:i') }}
            </strong>
        </div>

    </div>

    <h3>Instruksi Pengerjaan</h3>

    <p class="pr-instructions">{{ $homework->instructions }}</p>

    @if ($homework->file_path)
        <a href="{{ asset('storage/' . $homework->file_path) }}"
           target="_blank"
           rel="noopener"
           class="download-button">
            Lihat Lampiran PR
        </a>
    @endif

    <div class="form-actions">

        <a href="{{ route('guru.homeworks.edit', $homework->id) }}"
           class="primary-button">
            Edit PR
        </a>

        <form action="{{ route('guru.homeworks.destroy', $homework->id) }}"
              method="POST"
              onsubmit="return confirm('Hapus PR beserta seluruh jawaban dan nilai siswa?')">

            @csrf
            @method('DELETE')

            <button type="submit" class="pr-delete-button">
                <i data-lucide="trash-2"></i>
                Hapus PR
            </button>

        </form>

    </div>

</div>

@php
    $totalStudents = $students->count();

    $totalSubmitted = $students->filter(function ($student) use ($submissions) {
        return $submissions->get($student->id)?->submitted_at !== null;
    })->count();
@endphp

<div class="pr-summary">

    <div class="pr-summary-card">
        <small>Total Siswa</small>
        <h2>{{ $totalStudents }}</h2>
    </div>

    <div class="pr-summary-card">
        <small>Sudah Mengumpulkan</small>
        <h2>{{ $totalSubmitted }}</h2>
    </div>

    <div class="pr-summary-card">
        <small>Belum Mengumpulkan</small>
        <h2>{{ $totalStudents - $totalSubmitted }}</h2>
    </div>

</div>

<div class="page-heading">
    <h2>Pengumpulan Jawaban Siswa</h2>
</div>

@forelse ($students as $student)

    @php
        $submission = $submissions->get($student->id);
    @endphp

    <div class="form-panel pr-student-card">

        <div class="pr-student-header">

            <div>
                <h3>{{ $student->name }}</h3>

                <p>
                    NIS: {{ $student->nis ?? '-' }}
                    · {{ $student->class_name ?? '-' }}
                </p>
            </div>

            @if ($submission && $submission->submitted_at)

                @if ($submission->score !== null)
                    <span class="pr-status submitted">
                        Sudah Dinilai
                    </span>
                @else
                    <span class="pr-status submitted">
                        Sudah Mengumpulkan
                    </span>
                @endif

            @else

                <span class="pr-status pending">
                    Belum Mengumpulkan
                </span>

            @endif

        </div>

        @if ($submission && $submission->submitted_at)

            <p class="pr-submitted-date">
                Dikumpulkan:
                {{ $submission->submitted_at->format('d/m/Y H:i') }}
            </p>

            @if ($submission->file_path)

                <a href="{{ route('guru.homeworks.answer', $submission->id) }}"
                   target="_blank"
                   rel="noopener">

                    <img
                        src="{{ route('guru.homeworks.answer', $submission->id) }}"
                        alt="Jawaban PR siswa"
                        class="pr-answer-image"
                    >

                </a>

                <p>Klik foto untuk memperbesar jawaban.</p>

            @endif

            <form action="{{ route('guru.homeworks.grade', $submission->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <label>Nilai (0–100)</label>

                <input type="number"
                       name="score"
                       min="0"
                       max="100"
                       step="0.01"
                       value="{{ $submission->score }}"
                       placeholder="Masukkan nilai"
                       required>

                <label>Feedback Guru</label>

                <textarea name="feedback"
                          rows="3"
                          maxlength="2000"
                          placeholder="Berikan komentar atau saran...">{{ $submission->feedback }}</textarea>

                <div class="form-actions">
                    <button type="submit" class="primary-button">
                        Simpan Nilai
                    </button>
                </div>

            </form>

        @endif

    </div>

@empty

    <div class="form-panel">
        <p>Belum ada siswa yang terdaftar.</p>
    </div>

@endforelse

@endsection