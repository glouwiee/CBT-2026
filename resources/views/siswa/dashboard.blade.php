@extends('layouts.siswa')

@section('title', 'Dashboard')

@section('content')

{{-- SAPAAN SISWA --}}

<div class="sd-welcome">

    <span class="sd-label">

        {{ strtoupper($greeting) }},
        {{ strtoupper(explode(' ', trim($student->name))[0]) }}!

    </span>

    <h1>Siap belajar hari ini?</h1>

    <p>
        Berikut kegiatan kelas dan tugas yang perlu kamu perhatikan.
    </p>

</div>

{{-- PENGUMUMAN DAN PIKET --}}

<div class="sd-highlight">

    <div class="sd-announcement">

        <span class="sd-label">

            @if($announcement && $announcement->user)

                PENGUMUMAN DARI
                {{ strtoupper(trim(
                    $announcement->user->salutation . ' ' .
                    $announcement->user->name
                )) }}

            @else

                PENGUMUMAN TERBARU

            @endif

        </span>

        @if($announcement)

            <h3>{{ $announcement->title }}</h3>

            <p>
                {{ \Illuminate\Support\Str::limit(
                    $announcement->content, 150
                ) }}
            </p>

        @else

            <h3>Belum ada pengumuman</h3>

            <p>
                Pengumuman terbaru dari guru akan muncul di sini.
            </p>

        @endif

        <a href="{{ route('siswa.announcements.index') }}"
           class="sd-link">

            Lihat pengumuman <i data-lucide="arrow-right"></i>

        </a>

    </div>

    {{-- PIKET KUNCI --}}

    <div class="sd-picket">

        <div class="sd-picket-label">

            <i data-lucide="key"></i>

            Piket kunci hari ini

        </div>

        @forelse($keyPickets as $picket)

            <div class="sd-picket-entry">

                <h3>

                    {{ $picket->student1?->name ?? '-' }}

                    &

                    {{ $picket->student2?->name ?? '-' }}

                </h3>

                @if(
                    //kalo student 1 / 2 login tapi jadi tugas, munculin km bertugas
                    $picket->student_1_id == $student->id ||
                    $picket->student_2_id == $student->id
                )

                    <span class="sd-duty-badge">

                        <i data-lucide="check-circle"></i>

                        Kamu bertugas hari ini!

                    </span>

                @endif

            </div>

        @empty

            <h3>Tidak ada jadwal piket hari ini</h3>

            <p>Belum ada siswa yang dijadwalkan.</p>

        @endforelse

        <a href="{{ route('siswa.key-pickets.index') }}"
           class="sd-link sd-picket-link">

            Lihat jadwal piket <i data-lucide="arrow-right"></i>

        </a>

    </div>

</div>

{{-- PR DAN JADWAL ULANGAN --}}

<div class="sd-middle-grid">

    {{-- PR BELUM SELESAI --}}

    <div class="sd-card">

        <div class="sd-card-heading">

            <h3>PR Belum Selesai</h3>
                {{--kalo kosong = ijo krn uda isi, kl merah masi ada yg blm dikerjain--}}
            <span class="sd-badge {{ $homeworks->isEmpty() ? 'green' : 'red' }}">

                {{ $homeworks->count() }} tugas

            </span>

        </div>

        @forelse($homeworks->take(3) as $homework)

            <div class="sd-homework-item">

                <div>

                    @if(now()->gt($homework->deadline))

                        <span class="sd-badge red">

                            Terlambat

                        </span>

                    @else

                        <span class="sd-badge gold">

                            Tenggat
                            {{ \Carbon\Carbon::parse($homework->deadline)
                                ->locale('id')
                                ->translatedFormat('d M') }}

                        </span>

                    @endif

                    <h4>{{ $homework->title }}</h4>

                    <p>

                        {{ \Illuminate\Support\Str::limit(
                            $homework->instructions, 100
                        ) }}

                    </p>

                </div>

                <a href="{{ route('siswa.homeworks.show', $homework->id) }}"
                   class="sd-button dark">

                    Lihat PR

                </a>

            </div>

        @empty

            <div class="sd-empty-state">

                <div class="sd-empty-icon">

                    <i data-lucide="clipboard-check"></i>

                </div>

                <h4>Tidak ada PR yang belum dikumpulkan</h4>

                <p>
                    Tugas baru dari guru akan ditampilkan di sini.
                </p>

            </div>

        @endforelse

        <a href="{{ route('siswa.homeworks.index') }}"
           class="sd-link sd-section-link">

            Lihat semua PR <i data-lucide="arrow-right"></i>

        </a>

    </div>

    {{-- JADWAL ULANGAN --}}

    <div class="sd-card">

        <div class="sd-card-heading">

            <h3>Jadwal Ulangan Terdekat</h3>

            @if($exam)

                <span class="sd-badge gold">

                    {{ \Carbon\Carbon::parse($exam->exam_date)
                        ->locale('id')
                        ->translatedFormat('d F') }}

                </span>

            @endif

        </div>

        @if($exam)

            <div class="sd-exam">

                <h2>{{ $exam->title }}</h2>

                <p>Materi yang akan diujikan:</p>

                <div class="sd-exam-material">

                    {{ $exam->tested_material ?? 'Belum ada informasi materi.' }}

                </div>

                @if($exam->notes)

                    <p>{{ $exam->notes }}</p>

                @endif

            </div>

        @else

            <div class="sd-empty-state">

                <div class="sd-empty-icon">

                    <i data-lucide="calendar-days"></i>

                </div>

                <h4>Belum ada jadwal ulangan</h4>

                <p>
                    Jadwal ulangan mendatang akan muncul di sini.
                </p>

            </div>

        @endif

        <a href="{{ route('siswa.exam-schedules.index') }}"
           class="sd-link sd-section-link">

            Lihat jadwal ulangan <i data-lucide="arrow-right"></i>

        </a>

    </div>

</div>

{{-- MATERI PEMBELAJARAN TERBARU --}}

<div class="sd-material-heading">

    <div>

        <span class="sd-label">
            DeutschClass
        </span>

        <h2>Materi Pembelajaran Terbaru</h2>

    </div>

    <a href="{{ route('siswa.materials.index') }}"
       class="sd-link">

        Lihat semua materi <i data-lucide="arrow-right"></i>

    </a>

</div>

<div class="sd-material-grid">

    @forelse($materials as $material)

        <div class="sd-card sd-material-card">

            <div class="sd-material-top">

                <span class="sd-badge gold">

                    {{ $material->category->name ?? 'Materi' }}

                </span>

                <small>

                    {{ $material->created_at
                        ->locale('id')
                        ->translatedFormat('d F Y') }}

                </small>

            </div>

            <div class="sd-file-icon">

                <i data-lucide="file-text"></i>

            </div>

            <h3>{{ $material->title }}</h3>

            <p>

                {{ \Illuminate\Support\Str::limit(
                    $material->description ?? '', 120
                ) }}

            </p>

            @if($material->file_path)

                <a href="{{ asset('storage/' . $material->file_path) }}"
                   class="sd-button"
                   download>

                    <i data-lucide="download"></i>

                    Unduh Materi

                </a>

            @endif

        </div>

    @empty

        <div class="sd-card sd-material-empty">

            <div class="sd-empty-state">

                <div class="sd-empty-icon">

                    <i data-lucide="book-open"></i>

                </div>

                <h4>Belum ada materi pembelajaran</h4>

                <p>
                    Materi yang diunggah oleh guru akan muncul di sini.
                </p>

            </div>

        </div>

    @endforelse

</div>

@endsection