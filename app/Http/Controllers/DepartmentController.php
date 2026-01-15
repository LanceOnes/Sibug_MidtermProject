<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Department::with('positions')->withCount(['employees', 'positions']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $departments = $query->latest()->get();
        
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
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy(Department $department)
    {
        $department->delete(); // Soft delete

        return redirect()->route('departments.index')
            ->with('success', 'Department moved to trash successfully.');
    }

    /**
     * Display trashed departments.
     */
    public function trash(Request $request)
    {
        $query = Department::onlyTrashed()->with('positions')->withCount(['employees', 'positions']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $departments = $query->latest('deleted_at')->get();
        
        return view('departments.trash', compact('departments'));
    }

    /**
     * Restore a trashed department.
     */
    public function restore($id)
    {
        $department = Department::onlyTrashed()->findOrFail($id);
        $department->restore();

        return redirect()->route('departments.trash')
            ->with('success', 'Department restored successfully.');
    }

    /**
     * Permanently delete a department.
     */
    public function forceDelete($id)
    {
        $department = Department::onlyTrashed()->findOrFail($id);
        $department->forceDelete();

        return redirect()->route('departments.trash')
            ->with('success', 'Department permanently deleted.');
    }

    /**
     * Export departments to PDF.
     */
    public function exportPdf(Request $request)
    {
        $query = Department::with('positions')->withCount(['employees', 'positions']);

        // Apply same filters as index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $departments = $query->latest()->get();

        $pdf = PDF::loadView('departments.pdf', compact('departments'));
        $filename = 'departments_' . date('Y-m-d_His') . '.pdf';
        
        return $pdf->download($filename);
    }
}
