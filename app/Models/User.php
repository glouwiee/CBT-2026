<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nis',
        'class_name',
        'salutation',
        'level_id',
    ];

    protected $attributes = [
        'profile_completed' => false,
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'profile_completed' => 'boolean',
        ];
    }

    public function homeworks()
    {
        return $this->hasMany(Homework::class, 'teacher_id');
    }

    public function homeworkSubmissions()
    {
        return $this->hasMany(
            HomeworkSubmission::class,
            'student_id'
        );
    }

    public function level()
    {
        return $this->belongsTo(LanguageLevel::class);
    }

//nilai yanng diterima siswa
    public function examScores()
    {
        return $this->hasMany(ExamScore::class, 'student_id');
    }
        //nilai yang dikasi guru
    public function gradedExamScores()
    {
        return $this->hasMany(ExamScore::class, 'teacher_id');
    }
}