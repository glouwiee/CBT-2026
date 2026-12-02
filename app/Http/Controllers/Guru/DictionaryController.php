<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;

class DictionaryController extends Controller
{
    public function index()
    {
        $dictionaries = [
            [
                'icon' => 'DU',
                'name' => 'Duden Online',
                'description' => 'Kamus standar Bahasa Jerman dengan definisi, ejaan, dan contoh penggunaan kata.',
                'url' => 'https://www.duden.de/',
            ],
            [
                'icon' => 'LE',
                'name' => 'LEO.org',
                'description' => 'Kamus dwibahasa dengan contoh frasa, pelafalan, dan forum diskusi bahasa.',
                'url' => 'https://www.leo.org/',
            ],
            [
                'icon' => 'DW',
                'name' => 'DWDS',
                'description' => 'Sumber kosakata Bahasa Jerman lengkap dengan asal kata dan contoh dari korpus.',
                'url' => 'https://www.dwds.de/',
            ],
        ];

        return view('guru.dictionary', compact('dictionaries'));
    }
}