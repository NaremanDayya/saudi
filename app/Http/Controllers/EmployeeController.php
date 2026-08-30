<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Company;
use App\Models\Task;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $employees = Employee::with('company')->get();
            
            return DataTables::of($employees)
                ->addColumn('company_name', function ($employee) {
                    return $employee->company->name ?? 'N/A';
                })
                ->addColumn('work_hours', function ($employee) {
                    if ($employee->start_time && $employee->end_time) {
                        return $employee->start_time . ' - ' . $employee->end_time;
                    }
                    return 'Not Set';
                })
                ->addColumn('action', function ($employee) {
                    return '
                        <div class="flex space-x-2">
                            <a href="' . route('employees.edit', $employee->id) . '" class="text-blue-600 hover:text-blue-900">Edit</a>
                            <a href="' . route('employees.tasks', $employee->id) . '" class="text-green-600 hover:text-green-900">Tasks</a>
                            <form action="' . route('employees.destroy', $employee->id) . '" method="POST" class="inline" onsubmit="return confirm(\'Are you sure?\')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </div>
                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('employees.index');
    }

    public function create()
    {
        $companies = Company::all();
        return view('employees.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'employee_id' => 'required|string|unique:employees,employee_id',
            'company_id' => 'required|exists:companies,id',
            'date_of_birth' => 'required|date',
            'contract_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'national_id' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
            'iban' => 'required|string|max:50',
            'gender' => 'required|in:male,female',
            'education_level' => 'required|in:high_school,university',
            'start_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
        ]);

        if ($request->hasFile('contract_image')) {
            $path = $request->file('contract_image')->store('contracts', 'public');
            $validated['contract_image'] = $path;
        }

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    public function edit(Employee $employee)
    {
        $companies = Company::all();
        return view('employees.edit', compact('employee', 'companies'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'employee_id' => 'required|string|unique:employees,employee_id,' . $employee->id,
            'company_id' => 'required|exists:companies,id',
            'date_of_birth' => 'required|date',
            'contract_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'national_id' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
            'iban' => 'required|string|max:50',
            'gender' => 'required|in:male,female',
            'education_level' => 'required|in:high_school,university',
            'start_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
        ]);

        if ($request->hasFile('contract_image')) {
            if ($employee->contract_image) {
                \Storage::disk('public')->delete($employee->contract_image);
            }
            $path = $request->file('contract_image')->store('contracts', 'public');
            $validated['contract_image'] = $path;
        }

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }

    public function tasks(Employee $employee)
    {
        $allTasks = Task::all();
        $assignedTasks = $employee->tasks;
        
        return view('employees.tasks', compact('employee', 'allTasks', 'assignedTasks'));
    }

    public function assignTasks(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'tasks' => 'required|array',
            'tasks.*.task_id' => 'required|exists:tasks,id',
            'tasks.*.selected_choice' => 'nullable|string',
        ]);

        $employee->tasks()->detach();

        foreach ($validated['tasks'] as $taskData) {
            $employee->tasks()->attach($taskData['task_id'], [
                'selected_choice' => $taskData['selected_choice'] ?? null,
            ]);
        }

        return redirect()->route('employees.index')->with('success', 'Tasks assigned successfully.');
    }
}
