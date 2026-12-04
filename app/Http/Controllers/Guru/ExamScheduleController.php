<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\ExamSchedule;
use App\Models\ExamScore;
use App\Models\LanguageLevel;
use App\Models\User;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ExamScheduleController extends Controller
{
    public function index()
    {
        $schedules = ExamSchedule::with(['level', 'materials'])
            ->orderBy('exam_date')
            ->get();

        return view('guru.exam-schedules.index', compact('schedules'));
    }

    public function create()
    {
        $levels = LanguageLevel::all();
        $materials = Material::orderBy('title')->get();

        return view('guru.exam-schedules.create', compact(
            'levels',
            'materials'
        ));
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'level_id' => 'required|exists:language_levels,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'exam_date' => 'required|date',
            'material_ids' => 'required|array|min:1',
            'material_ids.*' => [
                'required',
                'distinct',
                Rule::exists('materials', 'id')
                    ->where('level_id', $request->level_id),
            ],
        ]);

        $materialIds = $validateData['material_ids'];

        unset($validateData['material_ids']);

        DB::transaction(function () use ($validateData, $materialIds) {
            $schedule = ExamSchedule::create($validateData);

            $schedule->materials()->attach($materialIds);
        });

        return redirect()->route('guru.exam-schedules.index')
            ->with('success', 'Jadwal ulangan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $schedule = ExamSchedule::with('materials')->findOrFail($id);

        $levels = LanguageLevel::all();
        $materials = Material::orderBy('title')->get();

        return view('guru.exam-schedules.edit', compact(
            'schedule',
            'levels',
            'materials'
        ));
    }

    public function update(Request $request, $id)
    {
        $schedule = ExamSchedule::findOrFail($id);

        $validateData = $request->validate([
            'level_id' => 'required|exists:language_levels,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'exam_date' => 'required|date',
            'material_ids' => 'required|array|min:1',
            'material_ids.*' => [
                'required',
                'distinct',
                Rule::exists('materials', 'id')
                    ->where('level_id', $request->level_id),
            ],
        ]);

        if ($schedule->scores()->exists() &&
            $schedule->level_id != $validateData['level_id']) {
            return back()->withInput()->withErrors([
                'level_id' => 'Level tidak dapat diubah karena nilai ulangan sudah tersedia.',
            ]);
        }

        $materialIds = $validateData['material_ids'];

        unset($validateData['material_ids']);

        DB::transaction(function () use ($schedule, $validateData, $materialIds) {
            $schedule->update($validateData);

            $schedule->materials()->sync($materialIds);
        });

        return redirect()->route('guru.exam-schedules.index')
            ->with('success', 'Jadwal ulangan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $schedule = ExamSchedule::findOrFail($id);

        if ($schedule->scores()->exists()) {
            return back()->with(
                'error',
                'Jadwal tidak dapat dihapus karena sudah memiliki nilai siswa.'
            );
        }

        $schedule->delete();

        return redirect()->route('guru.exam-schedules.index')
            ->with('success', 'Jadwal ulangan berhasil dihapus!');
    }

    // Menampilkan halaman input nilai
    public function show($id)
    {
        $schedule = ExamSchedule::with('level')->findOrFail($id);

        $students = User::where('role', 'siswa')
            ->orderBy('class_name')
            ->orderBy('name')
            ->get();

        $scores = ExamScore::with('teacher')
            ->where('exam_schedule_id', $id)
            ->get()
            ->keyBy('student_id');

        return view('guru.exam-schedules.scores', compact(
            'schedule',
            'students',
            'scores'
        ));
    }

    public function storeScores(Request $request, $id)
    {
        $schedule = ExamSchedule::findOrFail($id);

        $validateData = $request->validate([
            'scores' => 'required|array', //buat tempat isi nilai
            'scores.*' => 'nullable|numeric|min:0|max:100', //nilai bisa kosong
        ]);

        DB::transaction(function () use ($validateData, $schedule) {

            //ambil data validasi yg udah ada scorenya
            foreach ($validateData['scores'] as $studentId => $score) {

                User::where('role', 'siswa')->findOrFail($studentId);

                //kalau data gak kosong baru jalanin updateorcreate
                if ($score !== null) {
                    ExamScore::updateOrCreate(
                        [
                            'exam_schedule_id' => $schedule->id,
                            'student_id' => $studentId,
                        ],
                        [
                            'teacher_id' => Auth::id(),
                            'score' => $score,
                        ]
                    );
                }
            }
        });

        return redirect()
            ->route('guru.exam-schedules.show', $schedule->id)
            ->with('success', 'Nilai ulangan berhasil disimpan!');
    }
}