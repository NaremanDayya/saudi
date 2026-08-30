<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('companies', CompanyController::class);
Route::resource('employees', EmployeeController::class);
Route::resource('tasks', TaskController::class);

Route::get('employees/{employee}/assign-tasks', [EmployeeController::class, 'showAssignTasks'])->name('employees.assign-tasks');
Route::post('employees/{employee}/assign-tasks', [EmployeeController::class, 'assignTasks'])->name('employees.assign-tasks.store');
