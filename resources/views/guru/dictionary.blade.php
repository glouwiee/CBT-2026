@extends('layouts.guru')

@section('title', 'Rekomendasi Kamus')

@section('content')

<div class="breadcrumb">DeutschClass <span>/</span></div>

<div class="page-heading">
    <h2>Rekomendasi Kamus Bahasa Jerman</h2>
</div>

<p class="dictionary-description">
    Gunakan sumber tepercaya berikut untuk mencari arti dan memahami penggunaan kosakata.
</p>

<div class="dictionary-grid">
    @foreach ($dictionaries as $dictionary)
        <article class="dictionary-card">

            <div class="dictionary-icon">
                <i data-lucide="book-open"></i>
            </div>

            <h3>{{ $dictionary['name'] }}</h3>

            <p>{{ $dictionary['description'] }}</p>

            <a href="{{ $dictionary['url'] }}"
                target="_blank"
                rel="noopener noreferrer"
                class="dictionary-button">
                <i data-lucide="external-link"></i>
                Buka Website Kamus
            </a>

        </article>
    @endforeach
</div>

@endsection