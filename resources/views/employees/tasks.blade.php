@extends('layouts.app')

@section('title', 'Assign Tasks')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Assign Tasks to {{ $employee->name }}</h1>
    <p class="text-gray-600">Employee ID: {{ $employee->employee_id }}</p>
</div>

<div class="bg-white rounded-lg shadow p-6 max-w-4xl">
    <form action="{{ route('employees.assign-tasks', $employee) }}" method="POST">
        @csrf
        
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Select Tasks and Choices</h3>
            
            @if($allTasks->count() > 0)
                <div class="space-y-4" id="tasks-container">
                    @foreach($allTasks as $task)
                        @php
                            $assignedTask = $assignedTasks->firstWhere('id', $task->id);
                            $isAssigned = $assignedTask !== null;
                        @endphp
                        
                        <div class="border border-gray-200 rounded-lg p-4 task-item">
                            <div class="flex items-start space-x-4">
                                <input type="checkbox" 
                                       name="task_selected[{{ $task->id }}]" 
                                       id="task_{{ $task->id }}" 
                                       value="1"
                                       {{ $isAssigned ? 'checked' : '' }}
                                       class="mt-1 h-5 w-5 text-blue-600 rounded"
                                       onchange="toggleTaskChoices({{ $task->id }})">
                                
                                <div class="flex-1">
                                    <label for="task_{{ $task->id }}" class="text-base font-medium text-gray-800 cursor-pointer">
                                        {{ $task->name }}
                                    </label>
                                    
                                    <div id="choices_{{ $task->id }}" class="mt-3 {{ $isAssigned ? '' : 'hidden' }}">
                                        <p class="text-sm text-gray-600 mb-2">Select Choice:</p>
                                        <div class="flex flex-wrap gap-3">
                                            @foreach($task->choices as $choice)
                                                <label class="inline-flex items-center">
                                                    <input type="radio" 
                                                           name="tasks[{{ $task->id }}][selected_choice]" 
                                                           value="{{ $choice }}"
                                                           {{ $isAssigned && $assignedTask->pivot->selected_choice == $choice ? 'checked' : '' }}
                                                           class="h-4 w-4 text-blue-600">
                                                    <span class="ml-2 text-sm text-gray-700">{{ $choice }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                    
                                    <input type="hidden" name="tasks[{{ $task->id }}][task_id]" value="{{ $task->id }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No tasks available. <a href="{{ route('tasks.create') }}" class="text-blue-600 hover:underline">Create a task first</a></p>
            @endif
        </div>

        @if($allTasks->count() > 0)
            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                    <i class="fas fa-save mr-2"></i>Save Task Assignments
                </button>
                <a href="{{ route('employees.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg">
                    Cancel
                </a>
            </div>
        @endif
    </form>
</div>

<script>
function toggleTaskChoices(taskId) {
    const checkbox = document.getElementById('task_' + taskId);
    const choicesDiv = document.getElementById('choices_' + taskId);
    
    if (checkbox.checked) {
        choicesDiv.classList.remove('hidden');
    } else {
        choicesDiv.classList.add('hidden');
        const radios = choicesDiv.querySelectorAll('input[type="radio"]');
        radios.forEach(radio => radio.checked = false);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const checkboxes = document.querySelectorAll('input[name^="task_selected"]:checked');
        const tasksData = [];
        
        checkboxes.forEach(checkbox => {
            const taskId = checkbox.id.replace('task_', '');
            const selectedChoice = document.querySelector(`input[name="tasks[${taskId}][selected_choice]"]:checked`);
            
            tasksData.push({
                task_id: taskId,
                selected_choice: selectedChoice ? selectedChoice.value : null
            });
        });
        
        document.querySelectorAll('input[name^="tasks["]').forEach(input => input.remove());
        
        tasksData.forEach((task, index) => {
            const taskIdInput = document.createElement('input');
            taskIdInput.type = 'hidden';
            taskIdInput.name = `tasks[${index}][task_id]`;
            taskIdInput.value = task.task_id;
            form.appendChild(taskIdInput);
            
            if (task.selected_choice) {
                const choiceInput = document.createElement('input');
                choiceInput.type = 'hidden';
                choiceInput.name = `tasks[${index}][selected_choice]`;
                choiceInput.value = task.selected_choice;
                form.appendChild(choiceInput);
            }
        });
    });
});
</script>
@endsection
