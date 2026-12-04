<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'level_id',
        'title',
        'description',
        'file_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function level()
    {
        return $this->belongsTo(LanguageLevel::class);
    }
    public function examSchedules()
{
    return $this->belongsToMany(
        ExamSchedule::class,
        'exam_material'
    )->withTimestamps();
}
}
