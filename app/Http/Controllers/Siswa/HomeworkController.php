<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Homework;
use App\Models\HomeworkSubmission;
use App\Models\Category;
use App\Models\LanguageLevel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HomeworkController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $levels = LanguageLevel::all();
        $studentId = Auth::id();

        $query = Homework::with([
            'category',
            'level',
            'submissions' => function ($query) use ($studentId) {
                $query->where('student_id', $studentId);
            }
        ]);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('level_id')) {
            $query->where('level_id', $request->level_id);
        }

        if ($request->status == 'selesai') {
            //muncul status selesai kalo udah submit
            $query->whereHas('submissions', function ($query) use ($studentId) {
                $query->where('student_id', $studentId)
                    ->whereNotNull('submitted_at');
            });
        }

        if ($request->status == 'belum') {
            $query->whereDoesntHave('submissions', function ($query) use ($studentId) {
                $query->where('student_id', $studentId)
                    ->whereNotNull('submitted_at');
            });
        }

        $homeworks = $query->orderBy('deadline')->get();

        return view('siswa.homeworks.index', compact(
            'homeworks',
            'categories',
            'levels'
        ));
    }

    public function show($id)
    {
        $homework = Homework::with([
            'category',
            'level',
            'teacher'
        ])->findOrFail($id);

        $submission = HomeworkSubmission::where('homework_id', $id)
            ->where('student_id', Auth::id())
            ->first();

        return view('siswa.homeworks.show', compact(
            'homework',
            'submission'
        ));
    }

    public function submit(Request $request, $id)
    {
        $homework = Homework::findOrFail($id);
        //lt : less than
        if (today()->lt($homework->assigned_at)) {
            return back()->withErrors([
                'file' => 'PR belum dapat dikerjakan.'
            ]);
        }
        //gt: greater than
        if (now()->gt($homework->deadline)) {
            return back()->withErrors([
                'file' => 'Batas waktu pengumpulan sudah berakhir.'
            ]);
        }

        $request->validate([
            'file' => 'required|image|mimes:jpg,jpeg,png|extensions:jpg,jpeg,png|max:5120',
        ]);

        $submission = HomeworkSubmission::where('homework_id', $id)
            ->where('student_id', Auth::id())
            ->first();

        if ($submission && $submission->score !== null) {
            return back()->withErrors([
                'file' => 'PR yang sudah dinilai tidak dapat diubah.'
            ]);
        }
        //ambil alamat file jwbn lama siswa trs ditampung ke oldfile biar bisa upload selagi blm dinilai
        $oldFile = $submission?->file_path;

        $filePath = $request->file('file')
            ->store('homework-submissions', 'local');

        if (!$filePath) {
            return back()->withErrors([
                'file' => 'Foto jawaban gagal disimpan.'
            ]);
        }

        HomeworkSubmission::updateOrCreate(
            [
                'homework_id' => $id,
                'student_id' => Auth::id(),
            ],
            [
                'file_path' => $filePath,
                'submitted_at' => now(), //ngecek deadline uda apa blum
            ]
        );

        if ($oldFile) {
            Storage::disk('local')->delete($oldFile);
        }

        return redirect()->route('siswa.homeworks.show', $id)
            ->with('success', 'PR berhasil dikumpulkan!');
    }
        //liat jwbn sndiri
    public function answer($id)
{
    $submission = HomeworkSubmission::where('student_id', Auth::id())
        ->findOrFail($id);

    if (!$submission->submitted_at || !$submission->file_path) {
        abort(404); //Kalau PR belum dikumpulkan atau alamat filenya kosong, muncul error 404.
    }

    $file = storage_path('app/private/' . $submission->file_path);
    //Membuat alamat lengkap menuju foto jawaban siswa di storage private.

    if (!file_exists($file)) {
        abort(404);//foto ga ada di storage
    }

    return response()->file($file);
}
}