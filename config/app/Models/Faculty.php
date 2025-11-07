<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use HasFactory;

    protected $fillable = [
        'faculty_id',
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
        'date_hired',
        'experience',
        'email',
        'department',
        'position',
        'courses',
        'school_year_id',
        'designation',
        'profile_photo_path',
        'status',
    ];
}
