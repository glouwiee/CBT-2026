@extends('layouts.guru')

@section('title', 'Data Siswa')

@section('content')

<div class="breadcrumb">
    DeutschClass
</div>

<div class="student-heading">

    <h1>Data Siswa</h1>

    <a href="{{ route('guru.students.create') }}"
       class="student-add">
        <i data-lucide="plus"></i>
        Tambah Siswa
    </a>

</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="student-filter-panel">

    <form action="{{ route('guru.students.index') }}"
          method="GET"
          class="student-filter">

        <div class="student-field">

            <label>Cari siswa</label>

            <input type="search"
                   name="search"
                   placeholder="Nama atau NIS..."
                   value="{{ request('search') }}">

        </div>

        <div class="student-field">

            <label>Kelas</label>

            <select name="class_name"
                    onchange="this.form.submit()">

                <option value="">Semua Kelas</option>

                @foreach($classes as $class)

                    <option value="{{ $class }}"
                        {{ request('class_name') == $class ? 'selected' : '' }}>
                        {{ $class }}
                    </option>

                @endforeach

            </select>

        </div>

        <button type="submit" class="student-search">
            Cari
        </button>

    </form>

    <div class="student-total">

        <strong>{{ $totalStudents }}</strong>

        <span>Siswa terdaftar</span>

    </div>

</div>

<div class="student-table-panel">

    <table class="student-table">

        <thead>
            <tr>
                <th>NO.</th>
                <th>NAMA LENGKAP</th>
                <th>NIS</th>
                <th>KELAS</th>
                <th>STATUS</th>
                <th>AKSI</th>
            </tr>
        </thead>

        <tbody>

            @forelse($students as $student)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>
                        <strong>{{ $student->name }}</strong>
                    </td>

                    <td>{{ $student->nis ?? '-' }}</td>

                    <td>{{ $student->class_name ?? '-' }}</td>

                    <td>
                        <span class="student-status">
                            Aktif
                        </span>
                    </td>

                    <td>

                        <a href="{{ route('guru.students.show', $student->id) }}"
                           class="student-detail">
                            Lihat detail <i data-lucide="arrow-right"></i>
                        </a>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6" class="student-empty">
                        Belum ada data siswa yang ditemukan.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection