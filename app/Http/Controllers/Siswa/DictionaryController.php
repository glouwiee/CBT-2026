<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;

class DictionaryController extends Controller
{
    public function index()
    {
        $dictionaries = [
            [
                'icon' => 'DU',
                'name' => 'Duden Online',
                'description' => 'Kamus bahasa Jerman untuk mencari arti kata, ejaan, dan tata bahasa.',
                'url' => 'https://www.duden.de/',
            ],
            [
                'icon' => 'LE',
                'name' => 'LEO.org',
                'description' => 'Kamus online untuk membantu menerjemahkan kosakata bahasa Jerman.',
                'url' => 'https://www.leo.org/',
            ],
            [
                'icon' => 'DW',
                'name' => 'DWDS',
                'description' => 'Kamus digital bahasa Jerman dengan informasi penggunaan kata.',
                'url' => 'https://www.dwds.de/',
            ],
        ];

        return view('siswa.dictionary', compact('dictionaries'));
    }
}