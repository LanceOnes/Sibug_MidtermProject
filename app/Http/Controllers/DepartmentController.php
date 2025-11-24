<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = Department::with('positions')->withCount(['employees', 'positions'])->latest()->get();
        
        return view('departments.index', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
            'description' => 'nullable|string',
            'positions' => 'nullable|string',
        ]);

        $department = Department::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
        ]);

        // Handle positions if provided
        if (!empty($validated['positions'])) {
            $positionNames = array_filter(array_map('trim', explode(',', $validated['positions'])));
            foreach ($positionNames as $positionName) {
                if (!empty($positionName)) {
                    Position::create([
                        'name' => $positionName,
                        'department_id' => $department->id,
                    ]);
                }
            }
        }

        return redirect()->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('departments')->ignore($department->id)],
            'description' => 'nullable|string',
            'positions' => 'nullable|string',
        ]);

        $department->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
        ]);

        // Handle positions if provided
        if (isset($validated['positions'])) {
            $positionNames = array_filter(array_map('trim', explode(',', $validated['positions'])));
            
            // Get existing position names for this department
            $existingPositions = $department->positions()->pluck('name')->toArray();
            
            // Add new positions
            foreach ($positionNames as $positionName) {
                if (!empty($positionName) && !in_array($positionName, $existingPositions)) {
                    Position::create([
                        'name' => $positionName,
                        'department_id' => $department->id,
                    ]);
                }
            }
        }

        return redirect()->route('departments.index')
            ->with('success', 'Department updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}
