@extends('layouts.guru')

@section('title', 'Detail Siswa')

@section('content')

<div class="breadcrumb">
    DeutschClass / Data Siswa / Detail Siswa
</div>

<div class="student-heading">

    <h1>Detail Siswa</h1>

    <a href="{{ route('guru.students.index') }}"
       class="student-cancel">
        ← Kembali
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

<div class="student-form-panel">

    <div class="student-profile">

        <div class="student-avatar">
            {{ strtoupper(substr($student->name, 0, 1)) }}
        </div>

        <div>
            <h2>{{ $student->name }}</h2>
        </div>

    </div>

    <div class="student-form-grid">

        <div class="student-info">
            <span>Nama Lengkap</span>
            <strong>{{ $student->name }}</strong>
        </div>

        <div class="student-info">
            <span>NIS</span>
            <strong>{{ $student->nis ?? '-' }}</strong>
        </div>

        <div class="student-info">
            <span>Kelas</span>
            <strong>{{ $student->class_name ?? '-' }}</strong>
        </div>

        <div class="student-info">
            <span>Email</span>
            <strong>{{ $student->email }}</strong>
        </div>

        <div class="student-info">
            <span>Level Bahasa Jerman</span>
            <strong>
                {{ $student->level?->level_name ?? 'Belum ditentukan' }}
            </strong>
        </div>

    </div>

</div>

{{-- LEVEL BAHASA JERMAN --}}

<h3 class="student-section-title">
    Level Bahasa Jerman
</h3>

<div class="student-form-panel">

    <form action="{{ route('guru.students.level.update', $student->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="student-level-form">

            <div class="student-level-field">

                <label>Level Aktif Siswa</label>

                <select name="level_id" required>

                    <option value="">
                        Pilih Level
                    </option>

                    @foreach ($levels as $level)
                        {{--nentuin id level yg bakal dikirim ke controller--}}
                        <option value="{{ $level->id }}"
                            {{ old('level_id', $student->level_id) == $level->id ? 'selected' : '' }}>

                            {{ $level->level_name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <button type="submit"
                    class="student-level-button">
                Simpan Level
            </button>

        </div>

        <p class="student-progress-note">
            Tentukan level awal siswa dan perbarui level
            setelah siswa dinyatakan lulus ujian akhir level.
        </p>

    </form>

</div>

{{-- PROGRESS BELAJAR --}}

<h3 class="student-section-title">
    Progress Belajar Bahasa Jerman
</h3>

<div class="student-form-panel">

    <p class="student-progress-note">
        Progress dihitung berdasarkan rata-rata nilai
        ulangan pada masing-masing level.
    </p>

    <div class="student-progress-grid">

        @foreach ($levels as $level)

            @php //ambil data berdasarkan id level 
                //misalnya average= 85 total=3
                $average = $progress[$level->id]['average'];
                $total = $progress[$level->id]['total'];
            @endphp

            <div class="student-progress-card">

                <div class="student-progress-header">

                    <div>

                        <h3>{{ $level->level_name }}</h3>

                        @if ($student->level_id == $level->id)

                            <span class="student-active-level">
                                Level Aktif
                            </span>

                        @endif

                    </div>

                    <strong> {{--kalo ada nilai avg tampilinnya pake persen--}}
                        {{ $average !== null ? $average . '%' : '-' }}
                    </strong>

                </div>

                <div class="student-progress-track">
                    {{--isi bar sesuai average yang ada--}}
                    <div class="student-progress-fill"
                         style="width: {{ $average ?? 0 }}%">
                    </div>

                </div>

                <p class="student-progress-note">

                    @if ($total > 0)

                        {{ $total }} ulangan dinilai

                    @else

                        Belum ada nilai ulangan

                    @endif

                </p>

            </div>

        @endforeach

    </div>

    <p class="student-progress-note">
        Progress menunjukkan rata-rata nilai ulangan,
        bukan persentase kelulusan level.
    </p>

</div>

{{-- RIWAYAT NILAI ULANGAN --}}

<h3 class="student-section-title">
    Riwayat Nilai Ulangan
</h3>

<div class="student-table-panel">

    <table class="student-table">

        <thead>
            <tr>
                <th>NO.</th>
                <th>ULANGAN</th>
                <th>LEVEL</th>
                <th>TANGGAL</th>
                <th>NILAI</th>
                <th>GURU PENILAI</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($examScores as $examScore)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ $examScore->examSchedule->title }}
                    </td>

                    <td>
                        {{ $examScore->examSchedule->level->level_name }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($examScore->examSchedule->exam_date)->locale('id')->translatedFormat('d F Y') }}
                    </td>

                    <td>
                        <strong>
                            {{ $examScore->score + 0 }}
                        </strong>
                    </td>

                    <td>
                        {{ $examScore->teacher?->name ?? '-' }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6" class="student-empty">
                        Belum ada nilai ulangan.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

{{-- REKAP KEHADIRAN --}}

<h3 class="student-section-title">
    Rekap Kehadiran
</h3>

<div class="student-summary-grid">

    <div class="student-summary hadir">
        <span>Hadir</span>
        <strong>{{ $hadir }}</strong>
    </div>

    <div class="student-summary izin">
        <span>Izin</span>
        <strong>{{ $izin }}</strong>
    </div>

    <div class="student-summary sakit">
        <span>Sakit</span>
        <strong>{{ $sakit }}</strong>
    </div>

    <div class="student-summary alfa">
        <span>Alfa</span>
        <strong>{{ $alfa }}</strong>
    </div>

</div>

{{-- RIWAYAT ABSENSI --}}

<h3 class="student-section-title">
    Riwayat Absensi
</h3>

<div class="student-table-panel">

    <table class="student-table">

        <thead>
            <tr>
                <th>NO.</th>
                <th>TANGGAL</th>
                <th>STATUS KEHADIRAN</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($attendances as $attendance)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ $attendance->attendance_date->locale('id')->translatedFormat('d F Y') }}
                    </td>

                    <td>
                        <span class="student-attendance {{ $attendance->status }}">
                            {{ ucfirst($attendance->status) }}
                        </span>
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="3" class="student-empty">
                        Belum ada riwayat absensi.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection