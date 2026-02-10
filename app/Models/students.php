<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class students extends Model
{
    /** @use HasFactory<\Database\Factories\StudentsFactory> */
    protected $fillable = [
        'student_no',
        'first_name',
        'last_name',
        'email',
        'birthdate',
    ];

    protected $casts = [
        'birthdate' => 'date',
    ];
}
