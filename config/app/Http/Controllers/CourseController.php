<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Department;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::query();
        if ($request->has('department_id')) {
            $query->where('department_id', $request->get('department_id'));
        }
        return $query->orderBy('code')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'code' => 'nullable|string',
            'name' => 'required|string',
            'units' => 'nullable|integer|min:0',
            'status' => 'required|in:Active,Inactive',
            'description' => 'nullable|string',
        ]);

        $data['units'] = $data['units'] ?? 0;
        return Course::create($data);
    }

    public function show($id)
    {
        return Course::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        $data = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'code' => 'nullable|string',
            'name' => 'required|string',
            'units' => 'nullable|integer|min:0',
            'status' => 'required|in:Active,Inactive',
            'description' => 'nullable|string',
        ]);
        $course->update($data);
        return $course;
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        return response()->json(['success' => true]);
    }
}
