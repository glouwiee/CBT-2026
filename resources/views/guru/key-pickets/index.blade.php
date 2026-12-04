@extends('layouts.guru')

@section('title', 'Jadwal Piket Kunci')

@section('content')

<div class="breadcrumb">
    DeutschClass / Jadwal Piket Kunci
</div>

<div class="page-heading">
    <h1>Jadwal Piket Ambil Kunci</h1>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="picket-form-panel">

<div class="picket-form-heading">
    <h3>TAMBAH JADWAL</h3>
    <p>Atur petugas piket kunci</p>
    <p class="picket-notice">
        Setiap siswa hanya boleh bertugas dengan jarak minimal 14 hari.
    </p>
</div>
    <form action="{{ route('guru.key-pickets.store') }}"
          method="POST"
          class="picket-form">

        @csrf

        <div class="picket-field">
            <label>Tanggal</label>
            <input type="date"
                   name="picket_date"
                   value="{{ old('picket_date') }}"
                   required>
        </div>

        <div class="picket-field">
            <label>Siswa Bertugas 1</label>

            <select name="student_1_id" required>
                <option value="">Pilih siswa</option>
                
                {{--nampilin demua data siswa  berdasarkan id untuk tugas 1 --}}
                @foreach($students as $student)
                    <option value="{{ $student->id }}"
                        {{ old('student_1_id') == $student->id ? 'selected' : '' }}>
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
                        {{ old('student_2_id') == $student->id ? 'selected' : '' }}>
                        {{ $student->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <button type="submit"
                class="picket-save"
                @disabled($students->count() < 2)>
            Simpan Jadwal
        </button>

    </form>

    @if($students->count() < 2)
        <p class="picket-notice">
            Minimal dua siswa harus terdaftar untuk membuat jadwal piket.
        </p>
    @endif

</div>

<div class="picket-table-panel">

    <table class="picket-table">

        <thead>
            <tr>
                <th>TANGGAL</th>
                <th>SISWA BERTUGAS 1</th>
                <th>SISWA BERTUGAS 2</th>
                <th>STATUS</th>
                <th>AKSI</th>
            </tr>
        </thead>

        <tbody>

            @forelse($pickets as $picket)

                <tr>
                    <td>
                        {{ $picket->picket_date->locale('id')->translatedFormat('d F Y') }}
                    </td>

                    <td>{{ $picket->student1->name }}</td>

                    <td>{{ $picket->student2->name }}</td>

                    <td>
                        @if($picket->picket_date->isToday())
                            <span class="picket-status today">
                                Hari ini
                            </span>
                        @elseif($picket->picket_date->isFuture())
                            <span class="picket-status scheduled">
                                Terjadwal
                            </span>
                        @else
                            <span class="picket-status past">
                                Terlewati
                            </span>
                        @endif
                    </td>

                    <td>
                        <div class="picket-actions">

                            <a href="{{ route('guru.key-pickets.edit', $picket->id) }}"
                               class="picket-edit">
                                Edit
                            </a>

                            <form action="{{ route('guru.key-pickets.destroy', $picket->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus jadwal piket ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="picket-delete">
                                    <i data-lucide="trash-2"></i>
                                    Hapus
                                </button>

                            </form>

                        </div>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5" class="picket-empty">
                        Belum ada jadwal piket kunci.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection