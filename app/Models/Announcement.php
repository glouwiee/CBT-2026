<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'content',
        'announcement_date',
    ];

    protected $casts = [
        'announcement_date' => 'date',
    ];

public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}
}