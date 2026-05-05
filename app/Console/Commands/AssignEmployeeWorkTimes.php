<?php

namespace App\Console\Commands;

use App\Jobs\AssignWorkTimes;
use Illuminate\Console\Command;

class AssignEmployeeWorkTimes extends Command
{
    protected $signature = 'employees:assign-work-times';

    protected $description = 'Assign random work times to employees who do not have them';

    public function handle()
    {
        $this->info('Assigning work times to employees...');

        AssignWorkTimes::dispatch();

        $this->info('Work times assignment job dispatched successfully!');

        return 0;
    }
}
