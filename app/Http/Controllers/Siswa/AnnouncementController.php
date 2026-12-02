<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::whereDate(
                'announcement_date', '<=', today()
            )
            ->orderByDesc('announcement_date')
            ->orderByDesc('id')
            ->get();

        return view('siswa.pengumuman', compact('announcements'));
    }
}