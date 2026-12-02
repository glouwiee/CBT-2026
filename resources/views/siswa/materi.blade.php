@extends('layouts.siswa')

@section('title', 'Materi Pembelajaran')

@section('content')

<div class="breadcrumb">
    DeutschClass
</div>

<div class="page-heading">
    <h1>Materi Pembelajaran</h1>
</div>

{{-- Filter Materi --}}

<div class="filter-panel">

    <form action="{{ route('siswa.materials.index') }}"
          method="GET"
          class="sm-filter">

        <div class="sm-field">

            <label>Cari Materi</label>

            <input type="search"
                   name="search"
                   placeholder="Cari judul materi..."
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

        <button type="submit" class="sd-button dark">
            Cari Materi
        </button>

        <a href="{{ route('siswa.materials.index') }}"
           class="sd-button">
            Reset
        </a>

    </form>

</div>

{{-- Daftar Materi --}}

<div class="sd-material-grid">

    @forelse($materials as $material)

        <div class="sd-card sd-material-card">

            <div class="sd-material-top">

                <span class="sd-badge gold">
                    {{ $material->category->name ?? 'Materi' }}
                </span>

                <small>
                    {{ $material->created_at->locale('id')->translatedFormat('d F Y') }}
                </small>

            </div>

            <div class="sd-file-icon">

                <i data-lucide="file-text"></i>

            </div>

            <span class="sm-level">
                {{ $material->level->level_name ?? '-' }}
            </span>

            <h3>{{ $material->title }}</h3>

            <p>{{ $material->description }}</p>

            @if($material->file_path)

                <a href="{{ asset('storage/' . $material->file_path) }}"
                   class="sd-button"
                   download>

                    <i data-lucide="download"></i>

                    Unduh Materi

                </a>

            @else

                <span class="sm-no-file">
                    File belum tersedia
                </span>

            @endif

        </div>

    @empty

        <div class="sd-card sm-empty">

            <i data-lucide="book-open"></i>

            <h3>Belum ada materi ditemukan</h3>

            <p>
                Materi yang ditambahkan guru akan muncul di sini.
            </p>

        </div>

    @endforelse

</div>

@endsection