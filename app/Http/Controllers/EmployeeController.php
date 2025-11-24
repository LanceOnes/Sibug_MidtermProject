<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::with(['department', 'positionRelation'])->latest()->get();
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
            'hire_date' => 'required|date',
            'position_id' => 'nullable|exists:positions,id',
            'position' => 'nullable|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'department_id' => 'nullable|exists:departments,id',
        ]);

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
            'hire_date' => 'required|date',
            'position_id' => 'nullable|exists:positions,id',
            'position' => 'nullable|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'department_id' => 'nullable|exists:departments,id',
        ]);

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
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Employee deleted successfully.');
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
