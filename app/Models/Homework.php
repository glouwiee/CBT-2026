<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Homework extends Model
{
    protected $table = 'homeworks';

    protected $fillable = [
        'teacher_id',
        'category_id',
        'level_id',
        'title',
        'instructions',
        'file_path',
        'assigned_at',
        'deadline',
    ];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'date',
            'deadline' => 'datetime',
        ];
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function level()
    {
    return $this->belongsTo(LanguageLevel::class, 'level_id');
    }
    public function submissions()
    {
        return $this->hasMany(HomeworkSubmission::class);
    }
}