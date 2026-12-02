<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LanguageLevel extends Model
{
    protected $fillable = [
        'level_name',
        'description',
    ];

    public function students()
    {
        return $this->hasMany(User::class, 'level_id')
            ->where('role', 'siswa');
    }

    public function examSchedules()
    {
        return $this->hasMany(ExamSchedule::class);
    }
}