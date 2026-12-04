@extends('layouts.guru')

@section('title', 'Edit Jadwal Ulangan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/exam-schedules.css') }}">
@endpush

@section('content')

<div class="breadcrumb">DeutschClass <span>/</span> Jadwal Ulangan <span>/</span> Edit</div>

<div class="page-heading schedule-heading">
    <h2>Edit Jadwal Ulangan</h2>
</div>

<div class="schedule-form-panel">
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

    <form action="{{ route('guru.exam-schedules.update', $schedule->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="level_id">Level Bahasa</label>
        <select id="level_id" name="level_id" required>
            @foreach ($levels as $level)
                <option value="{{ $level->id }}" {{ old('level_id', $schedule->level_id) == $level->id ? 'selected' : '' }}>
                    {{ $level->level_name }}
                </option>
            @endforeach
        </select>
        @error('level_id')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label for="title">Nama Ulangan</label>
        <input id="title" type="text" name="title" value="{{ old('title', $schedule->title) }}" required>
        @error('title')
            <small class="field-error">{{ $message }}</small>
        @enderror

        @include('guru.exam-schedules.material-options', [
            'selectedMaterials' => old(
                'material_ids',
                $schedule->materials->pluck('id')->toArray()
            )
        ])

        <label for="description">Deskripsi Tambahan</label>
        <textarea id="description" name="description">{{ old('description', $schedule->description) }}</textarea>
        @error('description')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <div class="schedule-time-grid">
            <div class="schedule-time-field">
                <label for="exam_date">Tanggal Ulangan</label>
                <input id="exam_date" type="date" name="exam_date" value="{{ old('exam_date', $schedule->exam_date) }}" required>
                @error('exam_date')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="schedule-form-actions">
            <a href="{{ route('guru.exam-schedules.index') }}" class="schedule-cancel-btn">Batal</a>
            <button type="submit" class="schedule-add-btn">Simpan Perubahan</button>
        </div>
    </form>
</div>

@endsection