<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Employee;
use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_employees' => Employee::count(),
            'total_companies' => Company::count(),
            'total_tasks' => Task::count(),
            'recent_employees' => Employee::with('company')->latest()->take(5)->get(),
        ];

        return view('dashboard', compact('stats'));
    }
}
