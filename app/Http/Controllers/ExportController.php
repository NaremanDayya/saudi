<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Employee;
use App\Models\Task;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EmployeesExport;
use App\Exports\CompaniesExport;
use App\Exports\TasksExport;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function exportEmployees(Request $request, $format)
    {
        $query = Employee::query()->with('company');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('employee_id', 'like', "%{$search}%");
            });
        }

        if ($request->has('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        $employees = $query->get();

        if ($format === 'excel') {
            return Excel::download(new EmployeesExport($employees), 'employees.xlsx');
        } elseif ($format === 'pdf') {
            $pdf = Pdf::loadView('exports.employees', ['employees' => $employees]);
            return $pdf->download('employees.pdf');
        }

        return response()->json(['error' => 'Invalid format'], 400);
    }

    public function exportCompanies(Request $request, $format)
    {
        $query = Company::query()->withCount('employees');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $companies = $query->get();

        if ($format === 'excel') {
            return Excel::download(new CompaniesExport($companies), 'companies.xlsx');
        } elseif ($format === 'pdf') {
            $pdf = Pdf::loadView('exports.companies', ['companies' => $companies]);
            return $pdf->download('companies.pdf');
        }

        return response()->json(['error' => 'Invalid format'], 400);
    }

    public function exportTasks(Request $request, $format)
    {
        $query = Task::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $tasks = $query->get();

        if ($format === 'excel') {
            return Excel::download(new TasksExport($tasks), 'tasks.xlsx');
        } elseif ($format === 'pdf') {
            $pdf = Pdf::loadView('exports.tasks', ['tasks' => $tasks]);
            return $pdf->download('tasks.pdf');
        }

        return response()->json(['error' => 'Invalid format'], 400);
    }
}
