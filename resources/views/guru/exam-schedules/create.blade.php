@extends('layouts.guru')

@section('title', 'Tambah Jadwal Ulangan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/exam-schedules.css') }}">
@endpush

@section('content')

<div class="breadcrumb">DeutschClass <span>/</span> Jadwal Ulangan <span>/</span> Tambah</div>

<div class="page-heading schedule-heading">
    <h2>Tambah Jadwal Ulangan</h2>
</div>

<div class="schedule-form-panel">
    @if ($errors->any())
        <div class="alert-error">
            <strong>Jadwal gagal disimpan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guru.exam-schedules.store') }}" method="POST">
        @csrf

        <label for="level_id">Level Bahasa</label>
        <select id="level_id" name="level_id" required>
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

        <label for="title">Nama Ulangan</label>
        <input id="title" type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Ulangan Harian — Lektion 3" required>
        @error('title')
            <small class="field-error">{{ $message }}</small>
        @enderror

        @include('guru.exam-schedules.material-options', [
    'selectedMaterials' => old('material_ids', [])
        ])  

        <label for="description">Deskripsi Tambahan</label>
        <textarea id="description" name="description" placeholder="Contoh: Präsens, Personalpronomen, Wortschatz: Familie &amp; Schule">{{ old('description') }}</textarea>
        @error('description')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <div class="schedule-time-grid">
            <div class="schedule-time-field">
                <label for="exam_date">Tanggal Ulangan</label>
                <input id="exam_date" type="date" name="exam_date" value="{{ old('exam_date') }}" required>
                @error('exam_date')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="schedule-form-actions">
            <a href="{{ route('guru.exam-schedules.index') }}" class="schedule-cancel-btn">Batal</a>
            <button type="submit" class="schedule-add-btn">Simpan Jadwal</button>
        </div>
    </form>
</div>

@endsection
