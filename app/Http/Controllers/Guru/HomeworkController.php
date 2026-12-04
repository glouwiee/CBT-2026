<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Homework;
use App\Models\HomeworkSubmission;
use App\Models\Category;
use App\Models\LanguageLevel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HomeworkController extends Controller
{
    // Menampilkan daftar PR
    public function index(Request $request)
    {
        $categories = Category::all();
        $levels = LanguageLevel::all();
        $totalStudents = User::where('role', 'siswa')->count();

        $query = Homework::with(['category', 'level'])
            ->withCount('submissions')
            ->where('teacher_id', Auth::id());

        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->level_id) {
            $query->where('level_id', $request->level_id);
        }

        if ($request->status == 'submitted') {
            $query->has('submissions');
        }
        //tugas yang belum dikumpulin semua murid pake perbandingan
        if ($request->status == 'not_submitted') {
            $query->has('submissions', '<', $totalStudents);
        }

        $homeworks = $query->latest()->get();

        return view('guru.homeworks.index', compact(
            'homeworks', 'categories', 'levels', 'totalStudents'
        ));
    }

    // Menampilkan form tambah PR
    public function create()
    {
        $categories = Category::all();
        $levels = LanguageLevel::all();

        return view('guru.homeworks.create', compact('categories', 'levels'));
    }

    // Menyimpan PR baru
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'level_id' => 'required|exists:language_levels,id',
            'instructions' => 'required|string',
            'assigned_at' => 'required|date',
            //deadline dihari / setelah dibuat
            'deadline' => 'required|date|after_or_equal:assigned_at',
            'file' => 'nullable|file|mimes:pdf|max:5120',
        ]);
        //unset buat hapus data file dari array validasi
        unset($validateData['file']);

        $validateData['teacher_id'] = Auth::id();

        if ($request->hasFile('file')) { //kalo guru input file bakal disimpen di storage public
            $path = $request->file('file')->store('homeworks', 'public');

            if (!$path) { //path buat simpen alamat file
                return back()->withInput()->withErrors([
                    'file' => 'File gagal disimpan.'
                ]);
            }
            //masukin alamat file ke array yg udah diubah sm unset
            $validateData['file_path'] = $path;
        }

        Homework::create($validateData);

        return redirect()->route('guru.homeworks.index')
            ->with('success', 'PR berhasil ditambahkan.');
    }

// Menampilkan detail PR
public function show($id)
{
    $homework = Homework::with(['category', 'level', 'submissions'])
        ->where('teacher_id', Auth::id())
        ->findOrFail($id);

    // Menampilkan 10 siswa per halaman
    $students = User::where('role', 'siswa')
        ->orderBy('name')
        ->paginate(10);

    // Menyesuaikan jawaban dengan ID siswa
    $submissions = $homework->submissions->keyBy('student_id');

    // Menghitung seluruh siswa
    $totalStudents = $students->total();

    // Menghitung siswa yang sudah mengumpulkan PR
    $totalSubmitted = $homework->submissions()
        ->whereNotNull('submitted_at')
        ->whereHas('student', function ($query) {
            $query->where('role', 'siswa');
        })
        ->count();

    return view('guru.homeworks.show', compact(
        'homework',
        'students',
        'submissions',
        'totalStudents',
        'totalSubmitted'
    ));
}

    // Menampilkan form edit PR
    public function edit($id)
    {
        $homework = Homework::where('teacher_id', Auth::id())
            ->findOrFail($id);

        $categories = Category::all();
        $levels = LanguageLevel::all();

        return view('guru.homeworks.edit', compact(
            'homework', 'categories', 'levels'
        ));
    }

    // Memperbarui PR
    public function update(Request $request, $id)
    {
        $homework = Homework::where('teacher_id', Auth::id())
            ->findOrFail($id);

        $validateData = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'level_id' => 'required|exists:language_levels,id',
            'instructions' => 'required|string',
            'assigned_at' => 'required|date',
            'deadline' => 'required|date|after_or_equal:assigned_at',
            'file' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        unset($validateData['file']);

        $oldFile = $homework->file_path;

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('homeworks', 'public');

            if (!$path) {
                return back()->withInput()->withErrors([
                    'file' => 'File gagal disimpan.'
                ]);
            }

            $validateData['file_path'] = $path;
        }

        $homework->update($validateData);

        if ($request->hasFile('file') && $oldFile) {
            Storage::disk('public')->delete($oldFile);
        }

        return redirect()->route('guru.homeworks.index')
            ->with('success', 'PR berhasil diperbarui.');
    }

    // Menghapus PR
    public function destroy($id)
    {
        $homework = Homework::where('teacher_id', Auth::id())
            ->findOrFail($id);

        $file = $homework->file_path;
        $submissions = $homework->submissions;

        $homework->delete();

        if ($file) {
            //soal
            Storage::disk('public')->delete($file);
        }

        foreach ($submissions as $submission) {
            if ($submission->file_path) {
                //storage::disk milih file private yg bakal dihapus
                //buat jawaban siswa
                Storage::disk('local')->delete($submission->file_path);
            }
        }

        return redirect()->route('guru.homeworks.index')
            ->with('success', 'PR berhasil dihapus.');
    }

    // Memberikan nilai PR
    public function grade(Request $request, $id)
    {
        $submission = HomeworkSubmission::findOrFail($id);
        //id guru yg buat pr sama yg bakal login beda akses
        if ($submission->homework->teacher_id != Auth::id()) {
            abort(403);  //tidak punya akses
        }
        //kalo siswa belum kumpulin pr bakal stop
        if (!$submission->submitted_at) {
            abort(404); //data halaman tidak ditemukan
        }

        $validateData = $request->validate([
            'score' => 'required|numeric|min:0|max:100',
            'feedback' => 'nullable|string|max:2000',
        ]);

        $submission->update($validateData);

        return redirect()->route('guru.homeworks.show', $submission->homework_id)
            ->with('success', 'Nilai PR berhasil disimpan.');
    }

    // Menampilkan foto jawaban siswa
    public function answer($id)
    {
        $submission = HomeworkSubmission::findOrFail($id);

        if ($submission->homework->teacher_id != Auth::id()) {
            abort(403);
        }

        if (!$submission->submitted_at || !$submission->file_path) {
            abort(404);
        }

        $file = storage_path('app/private/' . $submission->file_path);
        //yang atas cek di db, yg ini cek lgsg di storage
        if (!file_exists($file)) {
            abort(404);
        }

        return response()->file($file);
    }
}