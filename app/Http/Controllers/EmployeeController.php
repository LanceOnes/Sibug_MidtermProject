<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Employee::with(['department', 'positionRelation']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }

        // Filter by department
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $employees = $query->latest()->get();
        $departments = Department::orderBy('name')->get();
        $totalEmployees = Employee::count();
        $totalDepartments = Department::count();
        
        return view('employees.index', compact('employees', 'departments', 'totalEmployees', 'totalDepartments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('employees')->where(fn ($query) => $query->where('first_name', $request->first_name)),
            ],
            'email' => 'required|email|unique:employees,email|max:255',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'hire_date' => 'required|date',
            'position_id' => 'nullable|exists:positions,id',
            'position' => 'nullable|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        // Handle file upload
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('employee-photos', 'public');
        }

        // If position_id is provided, get the position name
        if ($validated['position_id']) {
            $position = Position::find($validated['position_id']);
            $validated['position'] = $position->name;
        }

        Employee::create($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Employee created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('employees')
                    ->where(fn ($query) => $query->where('first_name', $request->first_name))
                    ->ignore($employee->id),
            ],
            'email' => ['required', 'email', 'max:255', Rule::unique('employees')->ignore($employee->id)],
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'hire_date' => 'required|date',
            'position_id' => 'nullable|exists:positions,id',
            'position' => 'nullable|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        // Handle file upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($employee->photo) {
                Storage::disk('public')->delete($employee->photo);
            }
            $validated['photo'] = $request->file('photo')->store('employee-photos', 'public');
        }

        // If position_id is provided, get the position name
        if ($validated['position_id']) {
            $position = Position::find($validated['position_id']);
            $validated['position'] = $position->name;
        }

        $employee->update($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy(Employee $employee)
    {
        $employee->delete(); // Soft delete

        return redirect()->route('dashboard')
            ->with('success', 'Employee moved to trash successfully.');
    }

    /**
     * Display trashed employees.
     */
    public function trash(Request $request)
    {
        $query = Employee::onlyTrashed()->with(['department', 'positionRelation']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }

        // Filter by department
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $employees = $query->latest('deleted_at')->get();
        $departments = Department::orderBy('name')->get();
        
        return view('employees.trash', compact('employees', 'departments'));
    }

    /**
     * Restore a trashed employee.
     */
    public function restore($id)
    {
        $employee = Employee::onlyTrashed()->findOrFail($id);
        $employee->restore();

        return redirect()->route('employees.trash')
            ->with('success', 'Employee restored successfully.');
    }

    /**
     * Permanently delete an employee.
     */
    public function forceDelete($id)
    {
        $employee = Employee::onlyTrashed()->findOrFail($id);
        
        // Delete photo if exists
        if ($employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }
        
        $employee->forceDelete();

        return redirect()->route('employees.trash')
            ->with('success', 'Employee permanently deleted.');
    }

    /**
     * Export employees to PDF.
     */
    public function exportPdf(Request $request)
    {
        $query = Employee::with(['department', 'positionRelation']);

        // Apply same filters as index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $employees = $query->latest()->get();
        $department = $request->filled('department_id') ? Department::find($request->department_id) : null;

        $pdf = PDF::loadView('employees.pdf', compact('employees', 'department'));
        $filename = 'employees_' . date('Y-m-d_His') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Get positions by department ID.
     */
    public function getPositionsByDepartment($departmentId)
    {
        $positions = Position::where('department_id', $departmentId)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($positions);
    }
}
