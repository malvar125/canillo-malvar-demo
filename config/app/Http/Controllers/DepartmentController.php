<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    // List all departments
    public function index()
    {
        // Return departments with dynamic counts derived from related data
        $departments = Department::orderBy('name')->get();

        // Count from respective tables:
        // - Faculty: match by department name string (faculties.department)
        // - Students: match by department name string (students.department)
        // - Courses: match by department_id foreign key
        $facultyCounts = \DB::table('faculties')
            ->selectRaw('department, COUNT(*) as cnt')
            ->groupBy('department')
            ->pluck('cnt', 'department');

        $studentCounts = \DB::table('students')
            ->selectRaw('department, COUNT(*) as cnt')
            ->groupBy('department')
            ->pluck('cnt', 'department');

        $courseCounts = \DB::table('courses')
            ->selectRaw('department_id, COUNT(*) as cnt')
            ->groupBy('department_id')
            ->pluck('cnt', 'department_id');

        foreach ($departments as $d) {
            $d->setAttribute('faculty', (int) ($facultyCounts[$d->name] ?? 0));
            $d->setAttribute('students', (int) ($studentCounts[$d->name] ?? 0));
            $d->setAttribute('courses', (int) ($courseCounts[$d->id] ?? 0));
        }

        return $departments;
    }

    // Store new department
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|unique:departments,name',
            'head' => 'nullable|string',
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        return Department::create($data);
    }

    // Show single department
    public function show($id)
    {
        return Department::findOrFail($id);
    }

    // Update department
    public function update(Request $request, $id)
    {
        $department = Department::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|unique:departments,name,' . $id,
            'head' => 'nullable|string',
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        $department->update($data);
        return $department;
    }

    // Delete department
    public function destroy($id)
    {
        $department = Department::findOrFail($id);
        $department->delete();
        return response()->json(['success' => true]);
    }
}
