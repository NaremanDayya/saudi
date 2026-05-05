<?php

namespace App\Jobs;

use App\Models\Employee;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AssignWorkTimes implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
    }

    public function handle(): void
    {
        $employees = Employee::whereNull('start_time')
            ->orWhereNull('end_time')
            ->get();

        foreach ($employees as $employee) {
            $startHour = rand(8, 12);
            $startMinute = rand(0, 59);
            $startTime = sprintf('%02d:%02d:00', $startHour, $startMinute);

            $endHour = rand(13, 16);
            $endMinute = rand(0, 59);
            $endTime = sprintf('%02d:%02d:00', $endHour, $endMinute);

            $employee->update([
                'start_time' => $startTime,
                'end_time' => $endTime,
            ]);
        }
    }
}
