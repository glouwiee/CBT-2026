@extends('layouts.guru')

@section('title', 'Edit Pengumuman')

@section('content')

<div class="breadcrumb">
    DeutschClass <span>/</span> Pengumuman <span>/</span> Edit
</div>

<div class="page-heading">
    <h2>Edit Pengumuman</h2>
</div>

<div class="form-panel">

    <form action="{{ route('guru.announcements.update', $announcement->id) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Judul Pengumuman</label>

            <input type="text" id="title" name="title"
                value="{{ old('title', $announcement->title) }}"
                maxlength="255" required>

            @error('title')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="announcement_date">Tanggal Pengumuman</label>

            <input type="date" id="announcement_date"
                name="announcement_date"
                value="{{ old('announcement_date', $announcement->announcement_date->format('Y-m-d')) }}"
                required>

            @error('announcement_date')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="content">Isi Pengumuman</label>

            <textarea id="content" name="content" rows="6"
                required>{{ old('content', $announcement->content) }}</textarea>

            @error('content')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-actions">

            <a href="{{ route('guru.announcements.index') }}"
                class="announcement-cancel">
                Batal
            </a>

            <button type="submit" class="announcement-save">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection
