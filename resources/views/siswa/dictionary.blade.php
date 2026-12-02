@extends('layouts.siswa')

@section('title', 'Rekomendasi Kamus')

@section('content')

<div class="breadcrumb">
    DeutschClass
</div>

<div class="page-heading">
    <h1>Rekomendasi Kamus</h1>
</div>

<p class="sr-description">
    Gunakan rekomendasi kamus berikut untuk membantu
    pembelajaran bahasa Jerman.
</p>

<div class="sr-grid">

    @foreach($dictionaries as $dictionary)

        <div class="sd-card sr-card">

            <div class="sr-icon">
                <i data-lucide="book-open"></i>
            </div>

            <h3>{{ $dictionary['name'] }}</h3>

            <p>{{ $dictionary['description'] }}</p>

            <a href="{{ $dictionary['url'] }}"
               target="_blank"
               rel="noopener noreferrer"
               class="sd-button">

                Buka Kamus

                <i data-lucide="external-link"></i>

            </a>

        </div>

    @endforeach

</div>

@endsection