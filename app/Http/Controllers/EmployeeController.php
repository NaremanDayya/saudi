<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Employee;
use App\Models\Task;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::query()->with(['company', 'tasks']);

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

        if ($request->has('sort_by')) {
            $sortBy = $request->sort_by;
            $sortOrder = $request->get('sort_order', 'asc');
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->latest();
        }

        $employees = $query->paginate(15);
        $companies = Company::all();

        return view('employees.index', compact('employees', 'companies'));
    }

    public function create()
    {
        $companies = Company::all();
        return view('employees.create', compact('companies'));
    }

    public function edit(Employee $employee)
    {
        $companies = Company::all();
        return view('employees.edit', compact('employee', 'companies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'employee_id' => 'required|string|unique:employees,employee_id',
            'company_id' => 'required|exists:companies,id',
        ]);

        $employee = Employee::create($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Employee created successfully!');
    }

    public function show(Employee $employee)
    {
        return response()->json($employee->load(['company', 'tasks', 'workTimes']));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'employee_id' => 'required|string|unique:employees,employee_id,' . $employee->id,
            'company_id' => 'required|exists:companies,id',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully!');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully!');
    }

    public function showAssignTasks(Employee $employee)
    {
        $tasks = Task::all();
        return view('employees.assign-tasks', compact('employee', 'tasks'));
    }

    public function assignTasks(Request $request, Employee $employee)
    {
        $employee->tasks()->detach();

        foreach ($request->input('tasks', []) as $taskId => $taskData) {
            if (isset($taskData['enabled'])) {
                $employee->tasks()->attach($taskId, [
                    'selected_choice' => $taskData['choice'] ?? null,
                ]);
            }
        }

        return redirect()->route('employees.index')
            ->with('success', 'Tasks assigned successfully!');
    }
}
