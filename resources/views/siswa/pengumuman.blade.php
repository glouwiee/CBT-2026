@extends('layouts.siswa')

@section('title', 'Pengumuman')

@section('content')

<div class="breadcrumb">
    DeutschClass
</div>

<div class="page-heading">
    <h1>Pengumuman Kelas</h1>
</div>

<div class="sa-board">

    @forelse($announcements as $announcement)

        <div class="sa-item">

            <div class="sa-dot {{ $loop->first ? 'latest' : '' }}">
            </div>

            <div class="sa-content">

                <div class="sa-top">

                    <span class="sa-date">

                        {{ $announcement->announcement_date->locale('id')->translatedFormat('l, d F Y') }}

                    </span>

                    @if($loop->first)

                        <span class="sd-badge gold">
                            Terbaru
                        </span>

                    @endif

                </div>

                <h3>{{ $announcement->title }}</h3>

                <p>{{ $announcement->content }}</p>

            </div>

        </div>

    @empty

        <div class="sm-empty">

            <i data-lucide="bell"></i>

            <h3>Belum ada pengumuman</h3>

            <p>Pengumuman dari guru akan muncul di sini.</p>

        </div>

    @endforelse

</div>

@endsection