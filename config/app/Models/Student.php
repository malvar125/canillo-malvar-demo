<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'name',
        'first_name',
        'last_name',
        'middle_name',
        'sex',
        'age',
        'date_of_birth',
        'contact_number',
        'address',
        'city',
        'zip_code',
        'date_enrolled',
        'profile_photo_path',
        'email',
        'department',
        'course_id',
        'school_year_id',
        'year',
        'status',
    ];
}
