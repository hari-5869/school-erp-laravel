<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'teacher_name',
        'email',
        'phone',
        'qualification',
        'photo',
        'address',
        'status'
    ];
}