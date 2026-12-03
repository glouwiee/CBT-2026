@extends('layouts.siswa')

@section('title', 'Pekerjaan Rumah (PR)')

@section('content')

<div class="breadcrumb">
    DeutschClass
</div>

<div class="sh-heading">

    <h1>Detail Pekerjaan Rumah</h1>

    <a href="{{ route('siswa.homeworks.index') }}" class="sd-button">
        <i data-lucide="arrow-left"></i>
        Kembali
    </a>

</div>

@if(session('success'))

    <div class="alert-success">
        {{ session('success') }}
    </div>

@endif

@if($errors->any())

    <div class="alert-error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>

@endif

<div class="sd-card sh-detail">

    <div class="sh-card-top">

        <span class="sd-badge gold">
            {{ $homework->category->name ?? 'PR' }}
        </span>

        <span class="sd-badge red">
            Tenggat
            {{ $homework->deadline->locale('id')->translatedFormat('d F Y') }}
            ·
            {{ $homework->deadline->format('H.i') }}
        </span>

    </div>

    <h1>{{ $homework->title }}</h1>

    <p class="sh-assigned">
        Diberikan
        {{ $homework->assigned_at->locale('id')->translatedFormat('d F Y') }}
        oleh {{ $homework->teacher->name ?? 'Guru' }}
    </p>

    {{-- Instruksi PR --}}

    <div class="sh-instructions">

        <span class="sd-label">INSTRUKSI</span>

        <p>{{ $homework->instructions }}</p>

        @if($homework->file_path)

            <a href="{{ asset('storage/' . $homework->file_path) }}"
               class="sd-button"
               download>

                <i data-lucide="download"></i>
                Unduh File Soal

            </a>

        @endif

    </div>

    {{-- Jawaban yang sudah dikumpulkan --}}

    @if($submission && $submission->submitted_at)

        <div class="sh-submitted">

            <strong><i data-lucide="circle-check"></i> PR Sudah Dikumpulkan</strong>

            <p>
                Dikumpulkan pada
                {{ $submission->submitted_at->locale('id')->translatedFormat('d F Y, H:i') }}
            </p>

            @if($submission->file_path)

                <a href="{{ route('siswa.homeworks.answer', $submission->id) }}"
                   target="_blank"
                   rel="noopener noreferrer">

                    <img src="{{ route('siswa.homeworks.answer', $submission->id) }}"
                         class="sh-answer-image"
                         alt="Foto jawaban PR">

                </a>

            @endif

        </div>

        {{-- Nilai dan feedback --}}

        <div class="sh-result">

            @if($submission->score !== null)

                <span class="sd-label">
                    NILAI DARI GURU
                </span>

                <h2>{{ $submission->score }}/100</h2>

                <strong>Feedback Guru</strong>

                <p>
                    {{ $submission->feedback ?? 'Belum ada feedback.' }}
                </p>

            @else

                <p>PR sedang menunggu penilaian dari guru.</p>

            @endif

        </div>

    @endif

    {{-- Form pengumpulan --}}

    @if(today()->lt($homework->assigned_at))

        <div class="sh-expired">
            PR belum dapat dikerjakan.
        </div>

    @elseif(now()->lte($homework->deadline) &&
                        //sudah isi tp scocre nya null
        (!$submission || $submission->score === null))

        <form action="{{ route('siswa.homeworks.submit', $homework->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="sh-upload">

                <label>Upload Foto Jawaban</label>

                <p>
                    Foto hasil pekerjaanmu di buku latihan.
                    Format JPG, JPEG, atau PNG, maksimal 5 MB.
                </p>

                <input type="file"
                       name="file"
                       accept=".jpg,.jpeg,.png"
                       required>

            </div>

            <div class="sh-confirmation">

                <i data-lucide="check"></i>

                <div>

                    <strong>Sudah selesai mengerjakan?</strong>

                    <p>
                        Pastikan jawaban telah lengkap sebelum dikumpulkan.
                    </p>

                </div>

                <button type="submit" class="sd-button dark">

                    {{ $submission ? 'Kumpulkan Ulang' : 'Selesai Mengerjakan' }}

                </button>

            </div>

        </form>

    @elseif(!$submission || !$submission->submitted_at)

        <div class="sh-expired">
            Batas waktu pengumpulan PR sudah berakhir.
        </div>

    @endif

</div>

@endsection