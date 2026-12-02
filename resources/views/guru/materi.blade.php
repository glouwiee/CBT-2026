@extends('layouts.guru')

@section('title', 'Materi Pembelajaran')

@section('content')

<div class="breadcrumb">DeutschClass <span>/</span></div>

<div class="page-heading">
    <h2>Materi Pembelajaran</h2>

    <a href="{{ route('guru.materials.create') }}" class="primary-button">
        <i data-lucide="plus"></i>
        Tambah Materi
    </a>
</div>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('guru.materials.index') }}" method="GET" class="filter-panel">

    <label>
        Filter Kategori
        <select name="category_id">
            <option value="">Semua Kategori</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(request('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </label>

    <label>
        Filter Level
        <select name="level_id">
            <option value="">Semua Level</option>

            @foreach ($levels as $level)
                <option value="{{ $level->id }}"
                    @selected(request('level_id') == $level->id)>
                    {{ $level->level_name }}
                </option>
            @endforeach
        </select>
    </label>

    <label class="search-label">
        Cari Materi
        <span class="search-input">
            <i data-lucide="search"></i>
            <input type="search" name="search"
                value="{{ request('search') }}"
                placeholder="Ketik judul materi...">
        </span>
    </label>

    <button type="submit" class="primary-button">Cari</button>

</form>

<div class="material-grid">

    @forelse ($materials as $material)

        <article class="material-card">

            <div class="material-card-top">

                <span class="category-badge">
                    {{ $material->category?->name ?? '-' }}
                </span>

                <time>
                    {{ $material->created_at?->format('d F Y') }}
                </time>

            </div>

            <div class="file-icon"><i data-lucide="file-text"></i></div>

            <h3>{{ $material->title }}</h3>

            <p>
                Level: {{ $material->level?->level_name ?? '-' }}
            </p>

            <p>{{ $material->description }}</p>

            <div class="material-actions">

                @if ($material->file_path)
                    <a href="{{ asset('storage/' . $material->file_path) }}"
                        class="download-button" download>
                        Unduh Materi
                    </a>
                @endif

                <a href="{{ route('guru.materials.edit', $material->id) }}"
                    class="icon-button" title="Edit Materi">
                    <i data-lucide="pencil"></i>
                </a>

                <form action="{{ route('guru.materials.destroy', $material->id) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus materi ini?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="icon-button delete-button"
                        title="Hapus Materi">
                        <i data-lucide="trash-2"></i>
                    </button>

                </form>

            </div>

        </article>

    @empty

        <p>Belum ada materi pembelajaran.</p>

    @endforelse

</div>

@endsection