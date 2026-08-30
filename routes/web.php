<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('companies', CompanyController::class);
    Route::get('companies/export/excel', [CompanyController::class, 'export'])->name('companies.export');
    Route::get('companies/export/pdf', [CompanyController::class, 'exportPdf'])->name('companies.export.pdf');

    Route::resource('employees', EmployeeController::class);
    Route::get('employees/{employee}/tasks', [EmployeeController::class, 'tasks'])->name('employees.tasks');
    Route::post('employees/{employee}/assign-tasks', [EmployeeController::class, 'assignTasks'])->name('employees.assign-tasks');

    Route::resource('tasks', TaskController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
