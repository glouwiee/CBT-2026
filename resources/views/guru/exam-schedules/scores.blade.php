
@extends('layouts.guru')

@section('title', 'Input Nilai Ulangan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/exam-schedules.css') }}">
@endpush

@section('content')

<div class="breadcrumb">
    DeutschClass <span>/</span> Jadwal Ulangan
    <span>/</span> Input Nilai
</div>

<div class="page-heading schedule-heading">
    <h2>Input Nilai Ulangan</h2>

    <a href="{{ route('guru.exam-schedules.index') }}"
        class="schedule-cancel-btn">
        Kembali
    </a>
</div>

@if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="schedule-form-panel">

    <div class="exam-score-info">
        <span class="schedule-level-pill">
            {{ $schedule->level->level_name }}
        </span>

        <h3>{{ $schedule->title }}</h3>

        <p>
            {{ \Carbon\Carbon::parse($schedule->exam_date)->translatedFormat('d F Y') }}
        </p>

        <p>{{ $schedule->description }}</p>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="exam-score-summary">
        <div>
            <span>Total Siswa</span>
            <strong>{{ $students->count() }}</strong>
        </div>

        <div>
            <span>Sudah Dinilai</span>
            <strong>{{ $scores->count() }}</strong>
        </div>

        <div>
            <span>Belum Dinilai</span>
            <strong>
                {{ $students->count() - $scores->count() }}
            </strong>
        </div>
    </div>

    <form action="{{ route('guru.exam-schedules.scores.store', $schedule->id) }}"
        method="POST">

        @csrf

        <p class="exam-score-note">
            Masukkan nilai antara 0 sampai 100.
            Kosongkan jika siswa belum dinilai.
            Mengosongkan nilai yang sudah tersimpan tidak akan menghapusnya.
        </p>

        <div class="exam-score-table-wrapper">

            <table class="exam-score-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Nilai</th>
                        <th>Guru Penilai</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($students as $student)

                        @php
                            $score = $scores->get($student->id);
                        @endphp

                        <tr>
                            {{--ambil nomor urut dari 1--}}
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $student->name }}</td>

                            <td>{{ $student->nis ?? '-' }}</td>

                            <td>{{ $student->class_name ?? '-' }}</td>

                            <td>
                                <input
                                    type="number"
                                    {{--kelompokin nilai berdasarkan id siswa--}}
                                    name="scores[{{ $student->id }}]"
                                    {{--ambil input nilai yang uda ada kalo gaada berarti kosongin--}}
                                    value="{{ old('scores.' . $student->id, $score?->score) }}"
                                    min="0"
                                    max="100"
                                    step="0.01"
                                    placeholder="—"
                                    class="exam-score-input"
                                >
                            </td>

                            <td>
                                {{ $score?->teacher?->name ?? '-' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                Belum ada data siswa.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>

        </div>

        <div class="schedule-form-actions">

            <a href="{{ route('guru.exam-schedules.index') }}"
                class="schedule-cancel-btn">
                Kembali
            </a>

            @if ($students->isNotEmpty())
                <button type="submit" class="schedule-add-btn">
                    Simpan Nilai
                </button>
            @endif

        </div>

    </form>

</div>

@endsection
