@extends('layouts.guru')

@section('title', 'Absensi Siswa')

@section('content')

<div class="breadcrumb">
    DeutschClass
</div>

<div class="attendance-heading">
    <h1>Input Absensi Siswa</h1>

    <button type="submit"
            form="attendance-form"
            class="attendance-save"
            @disabled($students->isEmpty())>
        Simpan Absensi
    </button>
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

{{-- Pilih Tanggal --}}

<div class="attendance-date-panel">

    <div class="attendance-date-info">

        <i data-lucide="calendar-days"></i>

        <div>
            <span>Pilih Tanggal Pembelajaran</span>

            <strong> {{--ubah angka jadi tampilan tanggal--}}
                {{ \Carbon\Carbon::parse($date)->locale('id')->translatedFormat('l, d F Y') }}
            </strong>
        </div>

    </div>

    <form action="{{ route('guru.attendances.index') }}"
          method="GET">
        {{--tampilin pilihan tanggal--}}
        <input type="date"
               name="date"
               {{--tampilin tnaggal dari controller--}}
               value="{{ $date }}"
               class="attendance-date-input"
               {{--form dikirim ke index ketika tanggal diubah--}}
               onchange="this.form.submit()"
               required>

    </form>

</div>

{{-- Form Absensi --}}

<form action="{{ route('guru.attendances.store') }}"
      method="POST"
      id="attendance-form">

    @csrf

    <input type="hidden"
           name="attendance_date"
           value="{{ $date }}">

    <div class="attendance-table-panel">

        <table class="attendance-table">

            <thead>
                <tr>
                    <th>NO.</th>
                    <th>NAMA SISWA</th>
                    <th>STATUS KEHADIRAN</th>
                </tr>
            </thead>

            <tbody>

                @forelse($students as $student)

                    @php //ambil status student yg lama 
                        $selectedStatus = old(
                            'status.' . $student->id,
                            //isi kehadiran otomatis yg gada status jd hadir
                            $attendances[$student->id] ?? 'hadir'
                        );
                    @endphp

                    <tr>

                        <td>
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </td>

                        <td>
                            <div class="attendance-student">

                                <strong>
                                    {{ $student->name }}
                                </strong>

                                <span>
                                    NIS {{ $student->nis ?? '-' }}
                                </span>

                            </div>
                        </td>

                        <td>

                            <div class="attendance-options">

                                @foreach(['hadir', 'izin', 'sakit', 'alfa'] as $status)

                                    <label class="attendance-option {{ $status }}">

                                        <input type="radio"
                                               name="status[{{ $student->id }}]"
                                               value="{{ $status }}"
                                               @checked($selectedStatus === $status)
                                               required>

                                        <span>
                                            {{ ucfirst($status) }}
                                        </span>

                                    </label>

                                @endforeach

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="attendance-empty">
                            Belum ada siswa yang terdaftar.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</form>

@endsection