<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ExportController;

Route::apiResource('companies', CompanyController::class);
Route::apiResource('employees', EmployeeController::class);
Route::apiResource('tasks', TaskController::class);

Route::post('employees/{employee}/assign-tasks', [EmployeeController::class, 'assignTasks']);

Route::get('export/employees/{format}', [ExportController::class, 'exportEmployees']);
Route::get('export/companies/{format}', [ExportController::class, 'exportCompanies']);
Route::get('export/tasks/{format}', [ExportController::class, 'exportTasks']);

Route::get('/stats', function () {
    return response()->json([
        'total_employees' => \App\Models\Employee::count(),
        'total_companies' => \App\Models\Company::count(),
        'total_tasks' => \App\Models\Task::count(),
        'recent_employees' => \App\Models\Employee::latest()->take(5)->with('company')->get(),
    ]);
});
