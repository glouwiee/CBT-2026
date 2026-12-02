
@extends('layouts.guru')

@section('title', 'Edit Materi')

@section('content')

<div class="breadcrumb">DeutschClass <span>/</span> Materi Pembelajaran <span>/</span> Edit Materi</div>

<div class="page-heading">
    <h2>Edit Materi Pembelajaran</h2>
</div>

<div class="form-panel">
    @if ($errors->any())
        <div class="alert-error">
            <strong>Perubahan gagal disimpan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guru.materials.update', $material->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Judul Materi</label>
        <input type="text" name="title" value="{{ old('title', $material->title) }}" required>
        @error('title')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>Kategori</label>
        <select name="category_id" required>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $material->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>Level Bahasa</label>
        <select name="level_id" required>
            @foreach ($levels as $level)
                <option value="{{ $level->id }}" {{ old('level_id', $material->level_id) == $level->id ? 'selected' : '' }}>
                    {{ $level->level_name }}
                </option>
            @endforeach
        </select>
        @error('level_id')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>Deskripsi</label>
        <textarea name="description">{{ old('description', $material->description) }}</textarea>
        @error('description')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>File Materi Saat Ini</label>
        <p>{{ basename($material->file_path) }}</p>

        <label>Ganti File Materi (Opsional)</label>
        <input type="file" name="file" accept=".pdf,.doc,.docx">
        @error('file')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <div class="form-actions">
            <a href="{{ route('guru.materials.index') }}">Batal</a>
            <button type="submit" class="primary-button">Simpan Perubahan</button>
        </div>
    </form>
</div>

@endsection
