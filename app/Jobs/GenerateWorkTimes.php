<?php

namespace App\Jobs;

use App\Models\Employee;
use App\Models\WorkTime;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateWorkTimes implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
    }

    public function handle(): void
    {
        $today = Carbon::today();
        
        $employees = Employee::all();

        foreach ($employees as $employee) {
            $existingWorkTime = WorkTime::where('employee_id', $employee->id)
                ->where('work_date', $today)
                ->first();

            if (!$existingWorkTime) {
                $startHour = rand(8, 12);
                $startMinute = rand(0, 59);
                $startTime = Carbon::createFromTime($startHour, $startMinute);

                $endHour = rand($startHour + 4, 16);
                $endMinute = rand(0, 59);
                $endTime = Carbon::createFromTime($endHour, $endMinute);

                WorkTime::create([
                    'employee_id' => $employee->id,
                    'work_date' => $today,
                    'start_time' => $startTime->format('H:i:s'),
                    'end_time' => $endTime->format('H:i:s'),
                ]);
            }
        }
    }
}
