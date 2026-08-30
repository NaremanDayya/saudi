@extends('layouts.app')

@section('title', 'Assign Tasks - Employee & Task Management')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('employees.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
            <span>Back to Employees</span>
        </a>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Assign Tasks</h2>
            <p class="text-gray-600 mt-1">Employee: <strong>{{ $employee->name }}</strong> ({{ $employee->employee_id }})</p>
        </div>
        
        <form action="{{ route('employees.assign-tasks.store', $employee) }}" method="POST">
            @csrf
            
            <div class="space-y-4">
                @forelse($tasks as $task)
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-start gap-3">
                        <input type="checkbox" name="tasks[{{ $task->id }}][enabled]" id="task_{{ $task->id }}" value="1" 
                            {{ $employee->tasks->contains($task->id) ? 'checked' : '' }}
                            class="mt-1 h-5 w-5 text-blue-600 rounded focus:ring-2 focus:ring-blue-500">
                        <div class="flex-1">
                            <label for="task_{{ $task->id }}" class="block text-sm font-medium text-gray-900 cursor-pointer">
                                {{ $task->name }}
                            </label>
                            
                            @if($task->choices && count($task->choices) > 0)
                            <div class="mt-2">
                                <label class="block text-sm text-gray-600 mb-1">Select Choice:</label>
                                <select name="tasks[{{ $task->id }}][choice]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">-- Select --</option>
                                    @foreach($task->choices as $choice)
                                        @php
                                            $assignedTask = $employee->tasks->firstWhere('id', $task->id);
                                            $selectedChoice = $assignedTask ? $assignedTask->pivot->selected_choice : null;
                                        @endphp
                                        <option value="{{ $choice }}" {{ $selectedChoice === $choice ? 'selected' : '' }}>
                                            {{ $choice }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-gray-500">
                    <i data-lucide="inbox" class="w-12 h-12 mx-auto mb-2 text-gray-400"></i>
                    <p>No tasks available. Please create tasks first.</p>
                </div>
                @endforelse
            </div>
            
            @if($tasks->count() > 0)
            <div class="mt-6 flex gap-4">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Assign Tasks
                </button>
                <a href="{{ route('employees.index') }}" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                    Cancel
                </a>
            </div>
            @endif
        </form>
    </div>
    
    @if($employee->tasks->count() > 0)
    <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Current Task Assignments</h3>
        <div class="space-y-2">
            @foreach($employee->tasks as $assignedTask)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div>
                    <p class="font-medium text-gray-900">{{ $assignedTask->name }}</p>
                    @if($assignedTask->pivot->selected_choice)
                        <p class="text-sm text-gray-600">Choice: {{ $assignedTask->pivot->selected_choice }}</p>
                    @endif
                </div>
                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                    Assigned
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
