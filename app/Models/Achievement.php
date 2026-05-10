<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'student_id',
        'course',
        'event_title',
        'award',
        'participation',
        'date',
        'remarks',
        'photo',
        'competition_id',
        'status',
    ];
}
