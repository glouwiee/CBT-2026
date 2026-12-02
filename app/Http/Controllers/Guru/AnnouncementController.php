<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest('announcement_date')
            ->latest('id')
            ->get();

        return view('guru.announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('guru.announcements.create');
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'announcement_date' => 'required|date',
        ]);
        //catet guru siapa yang buat negumuman
        $validateData['user_id'] = Auth::id();

        Announcement::create($validateData);

        return redirect()->route('guru.announcements.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);

        return view('guru.announcements.edit', compact('announcement'));
    }

    public function update(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);

        $validateData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'announcement_date' => 'required|date',
        ]);

        $announcement->update($validateData);

        return redirect()->route('guru.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);

        $announcement->delete();

        return redirect()->route('guru.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}