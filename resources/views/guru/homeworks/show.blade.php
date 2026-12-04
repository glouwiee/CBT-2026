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

<div class="form-panel pr-table-panel">

    <div class="pr-table-wrapper">

        <table class="pr-submission-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Status</th>
                    <th>Jawaban</th>
                    <th>Nilai</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($students as $student)

                    @php
                        $submission = $submissions->get($student->id);
                    @endphp

                    <tr>

                        <td>
                            {{ $students->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <strong>{{ $student->name }}</strong>

                            <p class="pr-student-nis">
                                NIS: {{ $student->nis ?? '-' }}
                            </p>
                        </td>

                        <td>
                            {{ $student->class_name ?? '-' }}
                        </td>

                        <td>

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

                        </td>

                        <td>

                            @if ($submission && $submission->submitted_at)

                                @if ($submission->file_path)

                                    <a href="{{ route('guru.homeworks.answer', $submission->id) }}"
                                       target="_blank"
                                       rel="noopener"
                                       class="download-button">

                                        <i data-lucide="image"></i>
                                        Lihat Foto

                                    </a>

                                @endif

                                <p class="pr-submitted-date">
                                    {{ $submission->submitted_at->format('d/m/Y H:i') }}
                                </p>

                            @else

                                —

                            @endif

                        </td>

                        <td>

                            @if ($submission && $submission->score !== null)

                                {{ $submission->score + 0 }}

                            @else

                                —

                            @endif

                        </td>

                        <td>

                            @if ($submission && $submission->submitted_at)

                                <details class="pr-grade-details">

                                    <summary class="primary-button">

                                        @if ($submission->score !== null)
                                            Edit Nilai
                                        @else
                                            Beri Nilai
                                        @endif

                                    </summary>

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
                                                  placeholder="Berikan komentar...">{{ $submission->feedback }}</textarea>

                                        <button type="submit"
                                                class="primary-button">
                                            Simpan Nilai
                                        </button>

                                    </form>

                                </details>

                            @else

                                —

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7">
                            Belum ada siswa yang ditampilkan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @if ($students->total() > 0)

        <div class="pr-pagination">

            <p>
                Menampilkan {{ $students->firstItem() }}
                – {{ $students->lastItem() }}
                dari {{ $students->total() }} siswa
            </p>

            <div class="pr-pagination-buttons">

                @if (!$students->onFirstPage())

                    <a href="{{ $students->previousPageUrl() }}"
                       class="download-button">

                        <i data-lucide="chevron-left"></i>
                        Sebelumnya

                    </a>

                @endif

                <span>
                    {{ $students->currentPage() }}
                    /
                    {{ $students->lastPage() }}
                </span>

                @if ($students->hasMorePages())

                    <a href="{{ $students->nextPageUrl() }}"
                       class="download-button">

                        Selanjutnya
                        <i data-lucide="chevron-right"></i>

                    </a>

                @endif

            </div>

        </div>

    @endif

</div>

@endsection