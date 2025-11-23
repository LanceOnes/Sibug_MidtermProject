<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Human Resources',
                'description' => 'Manages recruitment, employee relations, and organizational development.',
            ],
            [
                'name' => 'Information Technology',
                'description' => 'Handles all technology infrastructure, software development, and technical support.',
            ],
            [
                'name' => 'Sales & Marketing',
                'description' => 'Responsible for sales operations, marketing campaigns, and customer acquisition.',
            ],
            [
                'name' => 'Finance & Accounting',
                'description' => 'Manages financial planning, budgeting, accounting, and financial reporting.',
            ],
            [
                'name' => 'Operations',
                'description' => 'Oversees day-to-day business operations and process improvement.',
            ],
            [
                'name' => 'Research & Development',
                'description' => 'Focuses on innovation, product development, and research initiatives.',
            ],
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}
