<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // List all students
    public function index()
    {
        // Optional filter by status (e.g., status=Archived or status=Active)
        $status = request('status');
        if ($status) {
            return Student::where('status', $status)->get();
        }
        return Student::all();
    }

    // Store new student
    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|unique:students',
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'middle_name' => 'nullable|string',
            'sex' => 'nullable|string',
            'age' => 'nullable|integer|min:0',
            'date_of_birth' => 'nullable|date',
            'contact_number' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'zip_code' => 'nullable|string',
            'date_enrolled' => 'nullable|date',
            'email' => 'required|email|unique:students',
            'department' => 'required',
            'course_id' => 'nullable|exists:courses,id',
            'school_year_id' => 'nullable|exists:school_years,id',
            'year' => 'required',
            'status' => 'required',
        ]);

        // Build display name if not provided explicitly
        $name = $request->input('name');
        if (!$name) {
            $fn = trim((string)($data['first_name'] ?? ''));
            $mn = trim((string)($data['middle_name'] ?? ''));
            $ln = trim((string)($data['last_name'] ?? ''));
            $nameParts = array_filter([$fn, $mn, $ln]);
            $name = implode(' ', $nameParts) ?: null;
        }

        // Handle profile photo if present (multipart)
        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $data['profile_photo_path'] = $path;
        }

        $data['name'] = $name ?? $request->input('name') ?? '';
        return Student::create($data);
    }

    // Show single student
    public function show($id)
    {
        return Student::findOrFail($id);
    }

    // Update student
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $data = $request->validate([
            'student_id' => 'required|unique:students,student_id,' . $id,
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'middle_name' => 'nullable|string',
            'sex' => 'nullable|string',
            'age' => 'nullable|integer|min:0',
            'date_of_birth' => 'nullable|date',
            'contact_number' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'zip_code' => 'nullable|string',
            'date_enrolled' => 'nullable|date',
            'name' => 'nullable|string',
            'email' => 'required|email|unique:students,email,' . $id,
            'department' => 'required',
            'course_id' => 'nullable|exists:courses,id',
            'school_year_id' => 'nullable|exists:school_years,id',
            'year' => 'required',
            'status' => 'required',
        ]);

        // Build display name if not provided
        $name = $request->input('name');
        if (!$name) {
            $fn = trim((string)($data['first_name'] ?? $student->first_name ?? ''));
            $mn = trim((string)($data['middle_name'] ?? $student->middle_name ?? ''));
            $ln = trim((string)($data['last_name'] ?? $student->last_name ?? ''));
            $nameParts = array_filter([$fn, $mn, $ln]);
            $name = implode(' ', $nameParts) ?: $student->name;
        }

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $data['profile_photo_path'] = $path;
        }

        $data['name'] = $name;
        $student->update($data);
        return $student;
    }

    // Delete student
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();
        return response()->json(['success' => true]);
    }

    // Archive student (set status to Archived)
    public function archive($id)
    {
        $student = Student::findOrFail($id);
        $student->status = 'Archived';
        $student->save();
        return response()->json($student);
    }

    // Unarchive student (set status to Active)
    public function unarchive($id)
    {
        $student = Student::findOrFail($id);
        $student->status = 'Active';
        $student->save();
        return response()->json($student);
    }
}
