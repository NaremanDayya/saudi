<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Task;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $company1 = Company::create([
            'name' => 'Tech Solutions Inc.',
        ]);

        $company2 = Company::create([
            'name' => 'Global Retail Corp.',
        ]);

        $company3 = Company::create([
            'name' => 'Manufacturing Ltd.',
        ]);

        $employee1 = Employee::create([
            'name' => 'John Doe',
            'phone_number' => '+1234567890',
            'employee_id' => 'EMP001',
            'company_id' => $company1->id,
            'start_time' => '08:30:00',
            'end_time' => '15:45:00',
        ]);

        $employee2 = Employee::create([
            'name' => 'Jane Smith',
            'phone_number' => '+1234567891',
            'employee_id' => 'EMP002',
            'company_id' => $company1->id,
            'start_time' => '09:00:00',
            'end_time' => '16:00:00',
        ]);

        $employee3 = Employee::create([
            'name' => 'Mike Johnson',
            'phone_number' => '+1234567892',
            'employee_id' => 'EMP003',
            'company_id' => $company2->id,
            'start_time' => '08:00:00',
            'end_time' => '14:30:00',
        ]);

        $task1 = Task::create([
            'name' => 'Shelf Cleanliness',
            'choices' => ['Excellent', 'Good', 'Fair', 'Poor'],
        ]);

        $task2 = Task::create([
            'name' => 'Customer Service',
            'choices' => ['Outstanding', 'Good', 'Needs Improvement'],
        ]);

        $task3 = Task::create([
            'name' => 'Safety Compliance',
            'choices' => ['Compliant', 'Non-Compliant'],
        ]);

        $task4 = Task::create([
            'name' => 'Equipment Maintenance',
            'choices' => ['Completed', 'Pending', 'Not Required'],
        ]);

        $employee1->tasks()->attach($task1->id, ['selected_choice' => 'Good']);
        $employee1->tasks()->attach($task2->id, ['selected_choice' => 'Outstanding']);

        $employee2->tasks()->attach($task1->id, ['selected_choice' => 'Excellent']);
        $employee2->tasks()->attach($task3->id, ['selected_choice' => 'Compliant']);

        $employee3->tasks()->attach($task2->id, ['selected_choice' => 'Good']);
        $employee3->tasks()->attach($task4->id, ['selected_choice' => 'Completed']);
    }
}
