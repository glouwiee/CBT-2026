@extends('layouts.guru')

@section('title', 'Edit PR')

@section('content')

<div class="breadcrumb">
    DeutschClass <span>/</span> Board PR
    <span>/</span> Edit PR
</div>

<div class="page-heading">
    <h2>Edit Pekerjaan Rumah</h2>
</div>

<div class="form-panel">

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('guru.homeworks.update', $homework->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label>Judul PR</label>

        <input type="text"
               name="title"
               value="{{ old('title', $homework->title) }}"
               required>

        <label>Kategori</label>

        <select name="category_id" required>

            <option value="">Pilih Kategori</option>

            @foreach ($categories as $category)

                <option value="{{ $category->id }}"
                    @selected(old('category_id', $homework->category_id) == $category->id)>

                    {{ $category->name }}

                </option>

            @endforeach

        </select>

        <label>Level Bahasa</label>

        <select name="level_id" required>

            <option value="">Pilih Level</option>

            @foreach ($levels as $level)

                <option value="{{ $level->id }}"
                    @selected(old('level_id', $homework->level_id) == $level->id)>

                    {{ $level->level_name }}

                </option>

            @endforeach

        </select>

        <label>Instruksi Pengerjaan</label>

        <textarea name="instructions"
                  rows="5"
                  required>{{ old('instructions', $homework->instructions) }}</textarea>

        <label>Lampiran PR</label>

        @if ($homework->file_path)

            <p>
                <a href="{{ asset('storage/' . $homework->file_path) }}"
                   target="_blank"
                   rel="noopener">
                    Lihat file saat ini
                </a>
            </p>

        @endif

        <input type="file" name="file" accept=".pdf">

        <small>
            Kosongkan jika tidak ingin mengganti lampiran.
            Format PDF, maksimal 5 MB.
        </small>

        <label>Tanggal Pemberian PR</label>

        <input type="date"
               name="assigned_at"
               value="{{ old('assigned_at', $homework->assigned_at->format('Y-m-d')) }}"
               required>

        <label>Deadline Pengumpulan</label>

        <input type="datetime-local"
               name="deadline"
               value="{{ old('deadline', $homework->deadline->format('Y-m-d\TH:i')) }}"
               required>

        <div class="form-actions">

            <a href="{{ route('guru.homeworks.index') }}">
                Batal
            </a>

            <button type="submit" class="primary-button">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection