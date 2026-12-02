<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamSchedule extends Model
{
    protected $fillable = [
        'level_id',
        'title',
        'description',
        'exam_date',
    ];

    public function level()
    {
        return $this->belongsTo(LanguageLevel::class);
    }

    public function scores()
    {
        return $this->hasMany(ExamScore::class);
    }
}