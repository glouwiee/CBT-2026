@extends('layouts.siswa')

@section('title', 'Pekerjaan Rumah (PR)')

@section('content')

<div class="breadcrumb">
    DeutschClass
</div>

<div class="page-heading">
    <h1>Pekerjaan Rumah (PR)</h1>
</div>

<div class="filter-panel">

    <form action="{{ route('siswa.homeworks.index') }}"
          method="GET"
          class="sm-filter">

        <div class="sm-field">
            <label>Cari PR</label>

            <input type="search"
                   name="search"
                   placeholder="Cari judul PR..."
                   value="{{ request('search') }}">
        </div>

        <div class="sm-field">
            <label>Kategori</label>

            <select name="category_id"
                    onchange="this.form.submit()">

                <option value="">Semua Kategori</option>

                @foreach($categories as $category)

                    <option value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>
        </div>

        <div class="sm-field">
            <label>Level</label>

            <select name="level_id"
                    onchange="this.form.submit()">

                <option value="">Semua Level</option>

                @foreach($levels as $level)

                    <option value="{{ $level->id }}"
                        {{ request('level_id') == $level->id ? 'selected' : '' }}>

                        {{ $level->level_name }}

                    </option>

                @endforeach

            </select>
        </div>

        <div class="sm-field">
            <label>Status</label>

            <select name="status"
                    onchange="this.form.submit()">

                <option value="">Semua Status</option>

                <option value="belum"
                    {{ request('status') == 'belum' ? 'selected' : '' }}>
                    Belum Dikumpulkan
                </option>

                <option value="selesai"
                    {{ request('status') == 'selesai' ? 'selected' : '' }}>
                    Sudah Dikumpulkan
                </option>

            </select>
        </div>

        <button type="submit" class="sd-button dark">
            Cari
        </button>

        <a href="{{ route('siswa.homeworks.index') }}"
           class="sd-button">
            Reset
        </a>

    </form>

</div>

<div class="sh-grid">

    @forelse($homeworks as $homework)

        @php
            $submission = $homework->submissions->first();
        @endphp

        <div class="sd-card sh-card">

            <div class="sh-card-top">

                <span class="sd-badge gold">
                    {{ $homework->category->name ?? 'PR' }}
                </span>

                @if($submission && $submission->score !== null)

                    <span class="sh-status green">
                        Sudah Dinilai
                    </span>

                @elseif($submission && $submission->submitted_at)

                    <span class="sh-status green">
                        Sudah Dikumpulkan
                    </span>

                @elseif(now()->gt($homework->deadline))

                    <span class="sh-status red">
                        Terlambat
                    </span>

                @else

                    <span class="sh-status gray">
                        Belum Dikumpulkan
                    </span>

                @endif

            </div>

            <div class="sd-file-icon">
                <i data-lucide="clipboard-list"></i>
            </div>

            <h3>{{ $homework->title }}</h3>

            <span class="sm-level">
                {{ $homework->level->level_name ?? '-' }}
            </span>

            <p>
                {{ \Illuminate\Support\Str::limit($homework->instructions, 120) }}
            </p>

            <div class="sh-deadline">

                <i data-lucide="calendar"></i>

                Tenggat:
                {{ $homework->deadline->locale('id')->translatedFormat('d F Y') }}

            </div>

            @if($submission && $submission->score !== null)

                <div class="sh-score-small">
                    Nilai: {{ $submission->score }}/100
                </div>

            @endif

            <a href="{{ route('siswa.homeworks.show', $homework->id) }}"
               class="sd-button dark">

                Lihat PR

                <i data-lucide="arrow-right"></i>

            </a>

        </div>

    @empty

        <div class="sd-card sm-empty">

            <i data-lucide="clipboard-list"></i>

            <h3>Belum ada PR ditemukan</h3>

            <p>PR yang diberikan guru akan muncul di sini.</p>

        </div>

    @endforelse

</div>

@endsection