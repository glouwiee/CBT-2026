<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeyPicket extends Model
{
    protected $table = 'key_pickets';

    protected $fillable = [
        'picket_date',
        'student_1_id',
        'student_2_id',
    ];

    protected $casts = [
        'picket_date' => 'date',
    ];

    public function student1()
    {
        return $this->belongsTo(User::class, 'student_1_id');
    }

    public function student2()
    {
        return $this->belongsTo(User::class, 'student_2_id');
    }
}