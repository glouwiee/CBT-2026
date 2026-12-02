<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\ExamSchedule;
use App\Models\ExamScore;
use Illuminate\Support\Facades\Auth;

class ExamScheduleController extends Controller
{
    public function index()
    {
        $exams = ExamSchedule::with('level')
            ->orderBy('exam_date')
            ->get();

        $scores = ExamScore::with('teacher')
            ->where('student_id', Auth::id())
            ->get()
            ->keyBy('exam_schedule_id');

        return view('siswa.jadwal-ulangan', compact(
            'exams',
            'scores'
        ));
    }
}