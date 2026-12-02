@extends('layouts.guru')

@section('title', 'Tambah PR')

@section('content')

<div class="breadcrumb">DeutschClass <span>/</span> Board PR <span>/</span> Tambah PR</div>

<div class="page-heading">
    <h2>Tambah Pekerjaan Rumah</h2>
</div>

<div class="form-panel">
    @if ($errors->any())
        <div class="alert-error">
            <strong>PR gagal disimpan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guru.homeworks.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Judul PR</label>
        <input type="text" name="title" placeholder="Masukkan judul PR" value="{{ old('title') }}" required>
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

        <label>Instruksi Pengerjaan</label>
        <textarea name="instructions" placeholder="Masukkan instruksi pengerjaan PR" required>{{ old('instructions') }}</textarea>
        @error('instructions')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>Upload File Tugas (PDF) - Opsional</label>
        <input type="file" name="file" accept=".pdf">
        <small>Format PDF, maksimal 5 MB.</small>
        @error('file')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>Tanggal Pemberian PR</label>
        <input type="date" name="assigned_at" value="{{ old('assigned_at', date('Y-m-d')) }}" required>
        @error('assigned_at')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>Deadline Pengumpulan</label>
        <input type="datetime-local" name="deadline" value="{{ old('deadline') }}" required>
        @error('deadline')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <div class="form-actions">
            <a href="{{ route('guru.homeworks.index') }}">Batal</a>
            <button type="submit" class="primary-button">Simpan PR</button>
        </div>
    </form>
</div>

@endsection