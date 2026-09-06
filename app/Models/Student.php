<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'other_names',
        'class',
        'birth',
        'profile',
        'student_id',
    ];

protected $casts = [
    'birth' => 'date',
];

}
  
