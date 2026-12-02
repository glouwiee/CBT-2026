@extends('layouts.siswa')

@section('title', 'Jadwal Piket Kunci')

@section('content')

<div class="breadcrumb">
    DeutschClass
</div>

<div class="page-heading">
    <h1>Jadwal Piket Ambil Kunci</h1>
</div>

<div class="sp-notice">

    <i data-lucide="key"></i>

    <div>

        <strong>Jadwal Piket Kunci</strong>

        <p>
            Perhatikan jadwal dan petugas piket
            yang telah ditentukan oleh guru.
        </p>

    </div>

</div>

<div class="picket-table-panel">

    <table class="picket-table">

        <thead>
            <tr>
                <th>TANGGAL</th>
                <th>SISWA BERTUGAS 1</th>
                <th>SISWA BERTUGAS 2</th>
                <th>STATUS</th>
            </tr>
        </thead>

        <tbody>

            @forelse($pickets as $picket)

                <tr class="{{ in_array(auth()->id(), [$picket->student_1_id, $picket->student_2_id]) ? 'sp-my-picket' : '' }}">

                    <td>
                        {{ $picket->picket_date->locale('id')->translatedFormat('d F Y') }}
                    </td>

                    <td>

                        {{ $picket->student1->name }}

                        @if(auth()->id() == $picket->student_1_id)

                            <span class="sd-badge gold">
                                Kamu
                            </span>

                        @endif

                    </td>

                    <td>

                        {{ $picket->student2->name }}

                        @if(auth()->id() == $picket->student_2_id)

                            <span class="sd-badge gold">
                                Kamu
                            </span>

                        @endif

                    </td>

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

                </tr>

            @empty

                <tr>
                    <td colspan="4" class="picket-empty">
                        Belum ada jadwal piket kunci.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection