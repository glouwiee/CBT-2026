<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\UserController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\GuruController;

use App\Http\Controllers\Guru\MaterialController;
use App\Http\Controllers\Guru\ExamScheduleController;
use App\Http\Controllers\Guru\HomeworkController;
use App\Http\Controllers\Guru\DictionaryController;
use App\Http\Controllers\Guru\AnnouncementController;
use App\Http\Controllers\Guru\KeyPicketController;
use App\Http\Controllers\Guru\AttendanceController;
use App\Http\Controllers\Guru\StudentController;

use App\Http\Controllers\Siswa\DashboardController;
use App\Http\Controllers\Siswa\MaterialController as SiswaMaterialController;
use App\Http\Controllers\Siswa\ExamScheduleController as SiswaExamScheduleController;
use App\Http\Controllers\Siswa\HomeworkController as SiswaHomeworkController;
use App\Http\Controllers\Siswa\DictionaryController as SiswaDictionaryController;
use App\Http\Controllers\Siswa\AnnouncementController as SiswaAnnouncementController;
use App\Http\Controllers\Siswa\KeyPicketController as SiswaKeyPicketController;
use App\Http\Controllers\Siswa\AttendanceController as SiswaAttendanceController;

use App\Http\Middleware\EnsureProfileCompleted;


// AUTENTIKASI

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [UserController::class, 'index'])
    ->name('login');

Route::post('/login', [UserController::class, 'login'])
    ->middleware('throttle:6,1')
    ->name('login.store');

Route::get('/register', [UserController::class, 'create'])
    ->name('register');

Route::post('/register', [UserController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('register.store');

Route::post('/logout', [UserController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// LENGKAPI PROFIL

Route::middleware('auth')->group(function () {

    Route::get('/lengkapi-profil', [UserController::class, 'completeProfile'])
        ->name('profile.complete');

    Route::post('/lengkapi-profil', [UserController::class, 'saveProfile'])
        ->name('profile.complete.store');

});


// HALAMAN GURU

Route::middleware(['auth', 'role:guru', EnsureProfileCompleted::class])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [GuruController::class, 'dashboard'])
            ->name('dashboard');

        // Profil
        Route::get('/profile', [ProfileController::class, 'editTeacher'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'updateTeacher'])
            ->name('profile.update');

        // Materi
        Route::resource('materi', MaterialController::class)
            ->names('materials');

        // Jadwal Ulangan
        Route::resource('jadwal-ulangan', ExamScheduleController::class)
            ->names('exam-schedules');

        Route::post('/jadwal-ulangan/{id}/scores', [ExamScheduleController::class, 'storeScores'])
            ->name('exam-schedules.scores.store');

        // PR
        Route::resource('pr', HomeworkController::class)
            ->names('homeworks');

        Route::put('/pr/submissions/{id}/grade', [HomeworkController::class, 'grade'])
            ->name('homeworks.grade');

        Route::get('/pr/submissions/{id}/answer', [HomeworkController::class, 'answer'])
            ->name('homeworks.answer');

        // Rekomendasi Kamus
        Route::get('/rekomendasi-kamus', [DictionaryController::class, 'index'])
            ->name('dictionary.index');

        // Pengumuman
        Route::resource('pengumuman', AnnouncementController::class)
            ->names('announcements')
            ->except(['show']);

        // Piket Kunci
        Route::resource('jadwal-piket', KeyPicketController::class)
            ->names('key-pickets')
            ->except(['show', 'create']);

        // Absensi
        Route::get('/absensi', [AttendanceController::class, 'index'])
            ->name('attendances.index');

        Route::post('/absensi', [AttendanceController::class, 'store'])
            ->name('attendances.store');

        // Data Siswa
        Route::resource('data-siswa', StudentController::class)
            ->names('students')
            ->only(['index', 'create', 'store', 'show']);
            
        Route::put('/data-siswa/{id}/level', [StudentController::class, 'updateLevel'])
            ->name('students.level.update');

    });


// HALAMAN SISWA

Route::middleware(['auth', 'role:siswa', EnsureProfileCompleted::class])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Profil
        Route::get('/profile', [ProfileController::class, 'editStudent'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'updateStudent'])
            ->name('profile.update');

        // Materi
        Route::get('/materi', [SiswaMaterialController::class, 'index'])
            ->name('materials.index');

        // Jadwal Ulangan
        Route::get('/jadwal-ulangan', [SiswaExamScheduleController::class, 'index'])
            ->name('exam-schedules.index');

        // Rekomendasi Kamus
        Route::get('/rekomendasi-kamus', [SiswaDictionaryController::class, 'index'])
            ->name('dictionary.index');

        // Pengumuman
        Route::get('/pengumuman', [SiswaAnnouncementController::class, 'index'])
            ->name('announcements.index');

        // Piket Kunci
        Route::get('/jadwal-piket', [SiswaKeyPicketController::class, 'index'])
            ->name('key-pickets.index');

        // PR
        Route::get('/pr', [SiswaHomeworkController::class, 'index'])
            ->name('homeworks.index');

        Route::get('/pr/{id}', [SiswaHomeworkController::class, 'show'])
            ->name('homeworks.show');

        Route::post('/pr/{id}/submit', [SiswaHomeworkController::class, 'submit'])
            ->name('homeworks.submit');

        Route::get('/pr/submissions/{id}/answer', [SiswaHomeworkController::class, 'answer'])
            ->name('homeworks.answer');

        // Absensi
        Route::get('/absensi', [SiswaAttendanceController::class, 'index'])
            ->name('attendances.index');

    });