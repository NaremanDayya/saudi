<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Task;

class TestEmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::firstOrCreate(
            ['name' => 'Test Company Ltd.'],
            ['logo' => null]
        );

        $task1 = Task::firstOrCreate(
            ['name' => 'Daily Report'],
            ['choices' => ['Completed', 'Pending', 'Not Started']]
        );

        $task2 = Task::firstOrCreate(
            ['name' => 'Quality Check'],
            ['choices' => ['Excellent', 'Good', 'Fair', 'Poor']]
        );

        $task3 = Task::firstOrCreate(
            ['name' => 'Safety Inspection'],
            ['choices' => ['Pass', 'Fail']]
        );

        $employee = Employee::create([
            'name' => 'أحمد محمد',
            'employee_id' => 'EMP-TEST-001',
            'phone_number' => '+966501234567',
            'company_id' => $company->id,
            'date_of_birth' => '1990-05-15',
            'national_id' => '1234567890',
            'phone' => '+966501234567',
            'iban' => 'SA0380000000608010167519',
            'gender' => 'male',
            'education_level' => 'university',
            'start_date' => '2024-01-01',
            'salary' => 5000.00,
            'start_time' => '08:00:00',
            'end_time' => '16:00:00',
        ]);

        $employee->tasks()->attach($task1->id, ['selected_choice' => 'Completed']);
        $employee->tasks()->attach($task2->id, ['selected_choice' => 'Good']);

        $employee2 = Employee::create([
            'name' => 'فاطمة علي',
            'employee_id' => 'EMP-TEST-002',
            'phone_number' => '+966507654321',
            'company_id' => $company->id,
            'date_of_birth' => '1992-08-20',
            'national_id' => '0987654321',
            'phone' => '+966507654321',
            'iban' => 'SA0380000000608010167520',
            'gender' => 'female',
            'education_level' => 'high_school',
            'start_date' => '2024-02-01',
            'salary' => 4500.00,
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
        ]);

        $employee2->tasks()->attach($task2->id, ['selected_choice' => 'Excellent']);
        $employee2->tasks()->attach($task3->id, ['selected_choice' => 'Pass']);

        $company->tasks()->sync([$task1->id, $task2->id, $task3->id]);
    }
}
