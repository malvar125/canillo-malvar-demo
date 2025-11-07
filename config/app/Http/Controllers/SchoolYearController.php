<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolYear;

class SchoolYearController extends Controller
{
    public function index()
    {
        return SchoolYear::orderByDesc('status')->orderBy('name')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|unique:school_years,name',
            'status' => 'required|in:Active,Inactive',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);
        // Ensure only one Active at a time
        if (($data['status'] ?? 'Inactive') === 'Active') {
            SchoolYear::where('status', 'Active')->update(['status' => 'Inactive']);
        }
        return SchoolYear::create($data);
    }

    public function show($id)
    {
        return SchoolYear::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $sy = SchoolYear::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|unique:school_years,name,' . $id,
            'status' => 'required|in:Active,Inactive',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);
        // Ensure only one Active at a time
        if (($data['status'] ?? $sy->status) === 'Active') {
            SchoolYear::where('id', '!=', $sy->id)->where('status', 'Active')->update(['status' => 'Inactive']);
        }
        $sy->update($data);
        return $sy;
    }

    public function destroy($id)
    {
        $sy = SchoolYear::findOrFail($id);
        $sy->delete();
        return response()->json(['success' => true]);
    }
}
