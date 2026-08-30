<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Employee;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_companies' => Company::count(),
            'total_employees' => Employee::count(),
            'total_tasks' => Task::count(),
            'total_assignments' => DB::table('employee_tasks')->count(),
        ];

        $recent_employees = Employee::with(['company', 'tasks'])
            ->withCount('tasks')
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard', compact('stats', 'recent_employees'));
    }
}
