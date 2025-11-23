<?php

namespace Database\Seeders;

use App\Models\Position;
use App\Models\Department;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = Department::all();

        $positionsByDepartment = [
            'Human Resources' => [
                'HR Manager',
                'HR Coordinator',
                'HR Specialist',
                'Recruitment Officer',
                'Training & Development Specialist',
                'HR Analyst',
            ],
            'Information Technology' => [
                'IT Manager',
                'Software Developer',
                'System Administrator',
                'Network Engineer',
                'IT Support Specialist',
                'Database Administrator',
                'IT Analyst',
            ],
            'Sales & Marketing' => [
                'Sales Manager',
                'Sales Representative',
                'Marketing Manager',
                'Marketing Coordinator',
                'Digital Marketing Specialist',
                'Sales Analyst',
                'Account Executive',
            ],
            'Finance & Accounting' => [
                'Finance Manager',
                'Accountant',
                'Financial Analyst',
                'Accounts Payable Specialist',
                'Accounts Receivable Specialist',
                'Budget Analyst',
                'Auditor',
            ],
            'Operations' => [
                'Operations Manager',
                'Operations Coordinator',
                'Operations Specialist',
                'Operations Analyst',
                'Supply Chain Manager',
                'Logistics Coordinator',
                'Quality Assurance Specialist',
            ],
            'Research & Development' => [
                'R&D Manager',
                'Research Scientist',
                'Product Developer',
                'R&D Engineer',
                'Research Analyst',
                'Innovation Specialist',
            ],
        ];

        foreach ($departments as $department) {
            $positions = $positionsByDepartment[$department->name] ?? [];
            
            foreach ($positions as $positionName) {
                Position::create([
                    'name' => $positionName,
                    'department_id' => $department->id,
                ]);
            }
        }
    }
}
