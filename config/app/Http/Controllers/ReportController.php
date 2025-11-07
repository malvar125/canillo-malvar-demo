<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\Course;
use App\Models\SchoolYear;

class ReportController extends Controller
{
    public function summary()
    {
        return [
            // Totals
            'students' => Student::count(),
            'faculty' => Faculty::count(),
            // Accurate status-specific counts
            'studentsActive' => Student::where('status', 'Active')->count(),
            'studentsArchived' => Student::where('status', 'Archived')->count(),
            'facultyActive' => Faculty::where('status', 'Active')->count(),
            'facultyArchived' => Faculty::where('status', 'Archived')->count(),
            // Other aggregates
            'departments' => Department::count(),
            'courses' => Course::count(),
            'activeSchoolYears' => SchoolYear::where('status', 'Active')->count(),
        ];
    }
}
