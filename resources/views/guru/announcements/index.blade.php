@extends('layouts.guru')

@section('title', 'Pengumuman')

@section('content')

<div class="breadcrumb">DeutschClass <span>/</span></div>

<div class="announcement-heading">
    <h2>Pengumuman Kelas</h2>

    <a href="{{ route('guru.announcements.create') }}"
        class="announcement-add">
        <i data-lucide="plus"></i>
        Tambah Pengumuman
    </a>
</div>

@if (session('success'))
    <div class="announcement-success">
        {{ session('success') }}
    </div>
@endif

<div class="announcement-board">

    @forelse ($announcements as $announcement)

        <div class="announcement-item">

            <div class="announcement-dot {{ $loop->first ? 'latest' : '' }}"></div>

            <div class="announcement-content">

                <div class="announcement-date">
                    {{ $announcement->announcement_date->translatedFormat('d F Y') }}

                    @if ($loop->first)
                        <span class="announcement-badge">
                            Terbaru
                        </span>
                    @endif
                </div>

                <h3>{{ $announcement->title }}</h3>

                <p>{{ $announcement->content }}</p>

            </div>

            <div class="announcement-actions">

                <a href="{{ route('guru.announcements.edit', $announcement->id) }}"
                    class="announcement-edit">
                    Edit
                </a>

                <form action="{{ route('guru.announcements.destroy', $announcement->id) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="announcement-delete">
                        <i data-lucide="trash-2"></i>
                        Hapus
                    </button>

                </form>

            </div>

        </div>

    @empty

        <div class="announcement-empty">
            <h3>Belum ada pengumuman</h3>
            <p>Silakan tambahkan pengumuman baru.</p>
        </div>

    @endforelse

</div>

@endsection