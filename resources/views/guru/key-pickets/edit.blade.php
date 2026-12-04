@extends('layouts.guru')

@section('title', 'Edit Jadwal Piket Kunci')

@section('content')

<div class="breadcrumb">
    DeutschClass / Jadwal Piket Kunci / Edit Jadwal
</div>

<div class="page-heading">
    <h1>Edit Jadwal Piket Kunci</h1>
</div>

@if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="picket-form-panel">
    
<div class="picket-form-heading">
    <h3>EDIT JADWAL</h3>
    <p>Perbarui petugas piket kunci</p>
    <p class="picket-notice">
        Setiap siswa hanya boleh bertugas dengan jarak minimal 14 hari.
    </p>
</div>

    <form action="{{ route('guru.key-pickets.update', $picket->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="picket-edit-form">

            <div class="picket-field">
                <label>Tanggal</label>

                <input type="date"
                       name="picket_date"
                       value="{{ old('picket_date', $picket->picket_date->format('Y-m-d')) }}"
                       required>
            </div>

            <div class="picket-field">
                <label>Siswa Bertugas 1</label>

                <select name="student_1_id" required>

                    <option value="">Pilih siswa</option>

                    @foreach($students as $student)
                        <option value="{{ $student->id }}"
                            {{ old('student_1_id', $picket->student_1_id) == $student->id ? 'selected' : '' }}>
                            {{ $student->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="picket-field">
                <label>Siswa Bertugas 2</label>

                <select name="student_2_id" required>

                    <option value="">Pilih siswa</option>

                    @foreach($students as $student)
                        <option value="{{ $student->id }}"
                            {{ old('student_2_id', $picket->student_2_id) == $student->id ? 'selected' : '' }}>
                            {{ $student->name }}
                        </option>
                    @endforeach

                </select>
            </div>

        </div>

        <div class="picket-edit-buttons">

            <a href="{{ route('guru.key-pickets.index') }}"
               class="picket-cancel">
                Batal
            </a>

            <button type="submit" class="picket-save">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection