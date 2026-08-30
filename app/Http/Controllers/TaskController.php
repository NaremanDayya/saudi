<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $tasks = Task::withCount('employees')->get();
            
            return DataTables::of($tasks)
                ->addColumn('choices_display', function ($task) {
                    return implode(', ', $task->choices);
                })
                ->addColumn('action', function ($task) {
                    return '
                        <div class="flex space-x-2">
                            <a href="' . route('tasks.edit', $task->id) . '" class="text-blue-600 hover:text-blue-900">Edit</a>
                            <form action="' . route('tasks.destroy', $task->id) . '" method="POST" class="inline" onsubmit="return confirm(\'Are you sure?\')">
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

        return view('tasks.index');
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'choices' => 'required|array|min:1',
            'choices.*' => 'required|string',
        ]);

        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'choices' => 'required|array|min:1',
            'choices.*' => 'required|string',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }
}
