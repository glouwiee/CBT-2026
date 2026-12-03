@extends('layouts.guru')

@section('title', 'Board PR')

@section('content')
<div class="breadcrumb">DeutschClass <span>/</span></div>

<div class="page-heading">
    <h2>Semua Pekerjaan Rumah</h2>
    <a href="{{ route('guru.homeworks.create') }}" class="primary-button pr-add-button">
        <i data-lucide="plus"></i>
        Tambah PR
    </a>
</div>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('guru.homeworks.index') }}" method="GET" class="filter-panel">
    <label>
        Filter Kategori
        <select name="category_id">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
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
                <option value="{{ $level->id }}" @selected(request('level_id') == $level->id)>
                    {{ $level->level_name }}
                </option>
            @endforeach
        </select>
    </label>

    <label class="search-label">
        Cari PR
        <span class="search-input">
            <i data-lucide="search"></i>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Ketik judul PR...">
        </span>
    </label>

    <button type="submit" class="primary-button">Cari</button>
</form>

<div class="material-grid">
    @forelse ($homeworks as $homework)
        <article class="material-card">
            <div class="material-card-top">
                <span class="category-badge">{{ $homework->category?->name ?? '-' }}</span>
                <time>{{ $homework->assigned_at?->format('d F Y') }}</time>
            </div>

            <div class="file-icon"><i data-lucide="file-text"></i></div>
            <h3>{{ $homework->title }}</h3>
            <p>Level: {{ $homework->level?->level_name ?? '-' }}</p>
            <p>Deadline: {{ $homework->deadline?->format('d F Y, H:i') }}</p>
            <p>Sudah Mengumpulkan: {{ $homework->submissions_count }} siswa</p>
            <p>Belum Mengumpulkan: {{ $totalStudents - $homework->submissions_count }} siswa</p>

            <div class="material-actions">
                <a href="{{ route('guru.homeworks.show', $homework->id) }}" class="download-button">Lihat Detail</a>
                <a href="{{ route('guru.homeworks.edit', $homework->id) }}" class="icon-button" title="Edit PR"><i data-lucide="pencil"></i></a>
                <form action="{{ route('guru.homeworks.destroy', $homework->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus PR ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="icon-button delete-button" title="Hapus PR"><i data-lucide="trash-2"></i></button>
                </form>
            </div>
        </article>
    @empty
        <p>Belum ada pekerjaan rumah.</p>
    @endforelse
</div>
@endsection