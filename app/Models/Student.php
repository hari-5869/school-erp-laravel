<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    //
  protected $fillable = [
    'gr_no',
    'admission_no',
    'first_name',
    'last_name',
    'dob',
    'gender',
    'father_name',
    'mother_name',
    'mobile',
    'email',
    'address',
    'photo',
    'admission_class',
    'current_class'
];
}
