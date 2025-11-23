<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = Department::all();
        
        $employees = [
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john.doe@example.com',
                'phone' => '555-0101',
                'hire_date' => '2020-01-15',
                'position' => 'HR Manager',
                'salary' => 75000.00,
                'department_id' => $departments->where('name', 'Human Resources')->first()?->id,
            ],
            [
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'email' => 'jane.smith@example.com',
                'phone' => '555-0102',
                'hire_date' => '2019-03-20',
                'position' => 'Senior Developer',
                'salary' => 95000.00,
                'department_id' => $departments->where('name', 'Information Technology')->first()?->id,
            ],
            [
                'first_name' => 'Michael',
                'last_name' => 'Johnson',
                'email' => 'michael.johnson@example.com',
                'phone' => '555-0103',
                'hire_date' => '2021-06-10',
                'position' => 'Sales Representative',
                'salary' => 55000.00,
                'department_id' => $departments->where('name', 'Sales & Marketing')->first()?->id,
            ],
            [
                'first_name' => 'Emily',
                'last_name' => 'Williams',
                'email' => 'emily.williams@example.com',
                'phone' => '555-0104',
                'hire_date' => '2020-09-05',
                'position' => 'Financial Analyst',
                'salary' => 68000.00,
                'department_id' => $departments->where('name', 'Finance & Accounting')->first()?->id,
            ],
            [
                'first_name' => 'David',
                'last_name' => 'Brown',
                'email' => 'david.brown@example.com',
                'phone' => '555-0105',
                'hire_date' => '2018-11-12',
                'position' => 'Operations Manager',
                'salary' => 82000.00,
                'department_id' => $departments->where('name', 'Operations')->first()?->id,
            ],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Davis',
                'email' => 'sarah.davis@example.com',
                'phone' => '555-0106',
                'hire_date' => '2022-02-28',
                'position' => 'Research Scientist',
                'salary' => 88000.00,
                'department_id' => $departments->where('name', 'Research & Development')->first()?->id,
            ],
            [
                'first_name' => 'Robert',
                'last_name' => 'Miller',
                'email' => 'robert.miller@example.com',
                'phone' => '555-0107',
                'hire_date' => '2021-08-15',
                'position' => 'IT Support Specialist',
                'salary' => 50000.00,
                'department_id' => $departments->where('name', 'Information Technology')->first()?->id,
            ],
            [
                'first_name' => 'Lisa',
                'last_name' => 'Wilson',
                'email' => 'lisa.wilson@example.com',
                'phone' => '555-0108',
                'hire_date' => '2019-05-22',
                'position' => 'Marketing Coordinator',
                'salary' => 58000.00,
                'department_id' => $departments->where('name', 'Sales & Marketing')->first()?->id,
            ],
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}
