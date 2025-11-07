<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolYear extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', // e.g. 2025-2026
        'status', // Active/Inactive
        'start_date',
        'end_date',
    ];
}
