
@extends('layouts.guru')

@section('title', 'Tambah Materi')

@section('content')

<div class="breadcrumb">DeutschClass <span>/</span> Materi Pembelajaran <span>/</span> Tambah Materi</div>

<div class="page-heading">
    <h2>Tambah Materi Pembelajaran</h2>
</div>

<div class="form-panel">
    @if ($errors->any())
        <div class="alert-error">
            <strong>Materi gagal disimpan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guru.materials.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Judul Materi</label>
        <input type="text" name="title" placeholder="Masukkan judul materi" value="{{ old('title') }}" required>
        @error('title')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>Kategori</label>
        <select name="category_id" required>
            <option value="">Pilih Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>Level Bahasa</label>
        <select name="level_id" required>
            <option value="">Pilih Level</option>
            @foreach ($levels as $level)
                <option value="{{ $level->id }}" {{ old('level_id') == $level->id ? 'selected' : '' }}>
                    {{ $level->level_name }}
                </option>
            @endforeach
        </select>
        @error('level_id')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>Deskripsi</label>
        <textarea name="description" placeholder="Masukkan deskripsi materi">{{ old('description') }}</textarea>
        @error('description')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>Upload File Materi (PDF/Word)</label>
        <input type="file" name="file" accept=".pdf,.doc,.docx" required>
        @error('file')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <div class="form-actions">
            <a href="{{ route('guru.materials.index') }}">Batal</a>
            <button type="submit" class="primary-button">Simpan Materi</button>
        </div>
    </form>
</div>

@endsection
