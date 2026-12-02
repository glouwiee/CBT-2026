<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\KeyPicket;

class KeyPicketController extends Controller
{
    public function index()
    {
        $pickets = KeyPicket::with(['student1', 'student2'])
            ->orderBy('picket_date')
            ->get();

        return view('siswa.jadwal-piket', compact('pickets'));
    }
}