<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faculty;

class FacultyController extends Controller
{
    // List all faculty
    public function index()
    {
        // Optional filter by status
        $status = request('status');
        if ($status) {
            return Faculty::where('status', $status)->get();
        }
        return Faculty::all();
    }

    // Store new faculty
    public function store(Request $request)
    {
        $data = $request->validate([
            'faculty_id' => 'required|unique:faculties',
            'name' => 'nullable|string',
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'middle_name' => 'nullable|string',
            'sex' => 'nullable|string|in:Male,Female,Other',
            'age' => 'nullable|integer|min:0',
            'date_of_birth' => 'nullable|date',
            'contact_number' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'zip_code' => 'nullable|string',
            'date_hired' => 'nullable|date',
            'experience' => 'nullable|integer|min:0',
            'email' => 'required|email|unique:faculties',
            'department' => 'nullable|string',
            'position' => 'nullable|string',
            'courses' => 'nullable|integer|min:0',
            'school_year_id' => 'nullable|exists:school_years,id',
            'designation' => 'nullable|string',
            'status' => 'required|in:Active,On Leave,Inactive,Archived',
        ]);
        // Defaults when fields are omitted from UI
        if (!array_key_exists('department', $data)) { $data['department'] = ''; }
        if (!array_key_exists('courses', $data)) { $data['courses'] = 0; }
        if (!array_key_exists('position', $data) || !$data['position']) { $data['position'] = 'Professor'; }
        // Build display name if missing
        $name = $request->input('name');
        if (!$name) {
            $fn = trim((string)($data['first_name'] ?? ''));
            $mn = trim((string)($data['middle_name'] ?? ''));
            $ln = trim((string)($data['last_name'] ?? ''));
            $parts = array_filter([$fn, $mn, $ln]);
            $name = implode(' ', $parts) ?: null;
        }
        // Ensure non-null name for DB column; fallback to email or faculty_id
        if (!$name) { $name = $data['email'] ?? $data['faculty_id'] ?? 'Unnamed Faculty'; }
        if ($name) { $data['name'] = $name; }
        // Handle profile photo upload (optional)
        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $data['profile_photo_path'] = $path;
        }
        $created = Faculty::create($data);
        return response()->json($created, 201);
    }

    // Show single faculty
    public function show($id)
    {
        return Faculty::findOrFail($id);
    }

    // Update faculty
    public function update(Request $request, $id)
    {
        $faculty = Faculty::findOrFail($id);
        $data = $request->validate([
            'faculty_id' => 'required|unique:faculties,faculty_id,' . $id,
            'name' => 'nullable|string',
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'middle_name' => 'nullable|string',
            'sex' => 'nullable|string|in:Male,Female,Other',
            'age' => 'nullable|integer|min:0',
            'date_of_birth' => 'nullable|date',
            'contact_number' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'zip_code' => 'nullable|string',
            'date_hired' => 'nullable|date',
            'experience' => 'nullable|integer|min:0',
            'email' => 'required|email|unique:faculties,email,' . $id,
            'department' => 'nullable|string',
            'position' => 'nullable|string',
            'courses' => 'nullable|integer|min:0',
            'school_year_id' => 'nullable|exists:school_years,id',
            'designation' => 'nullable|string',
            // Restrict status to the allowed set including new states
            'status' => 'required|in:Active,On Leave,Inactive,Archived',
        ]);
        if (!array_key_exists('department', $data)) { $data['department'] = $faculty->department ?? ''; }
        if (!array_key_exists('courses', $data)) { $data['courses'] = $faculty->courses ?? 0; }
        if (!array_key_exists('position', $data) || !$data['position']) { $data['position'] = $faculty->position ?? 'Professor'; }
        // Compute display name if missing
        $name = $request->input('name');
        if (!$name) {
            $fn = trim((string)($data['first_name'] ?? $faculty->first_name ?? ''));
            $mn = trim((string)($data['middle_name'] ?? $faculty->middle_name ?? ''));
            $ln = trim((string)($data['last_name'] ?? $faculty->last_name ?? ''));
            $parts = array_filter([$fn, $mn, $ln]);
            $name = implode(' ', $parts) ?: ($faculty->name ?? null);
        }
        // Ensure non-null name fallback
        if (!$name) { $name = $data['email'] ?? $data['faculty_id'] ?? $faculty->name ?? 'Unnamed Faculty'; }
        if ($name) { $data['name'] = $name; }
        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $data['profile_photo_path'] = $path;
        }
        $faculty->update($data);
        return response()->json($faculty->refresh(), 200);
    }

    // Delete faculty
    public function destroy($id)
    {
        $faculty = Faculty::findOrFail($id);
        $faculty->delete();
        return response()->json(['success' => true]);
    }

    // Archive faculty (set status to Archived)
    public function archive($id)
    {
        $faculty = Faculty::findOrFail($id);
        $faculty->status = 'Archived';
        $faculty->save();
        return response()->json($faculty);
    }

    // Unarchive faculty (set status to Active)
    public function unarchive($id)
    {
        $faculty = Faculty::findOrFail($id);
        $faculty->status = 'Active';
        $faculty->save();
        return response()->json($faculty);
    }
}
