@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Edit Task</h1>
    <p class="text-gray-600">Update task information</p>
</div>

<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Task Name *</label>
            <input type="text" name="name" id="name" value="{{ old('name', $task->name) }}" 
                   placeholder="e.g., Shelf Cleanliness"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror" 
                   required>
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Task Choices *</label>
            <p class="text-sm text-gray-500 mb-3">Add choices for this task (e.g., Good, Bad, Excellent)</p>
            
            <div id="choices-container" class="space-y-2">
                @foreach(old('choices', $task->choices) as $choice)
                    <div class="flex items-center space-x-2 choice-item">
                        <input type="text" name="choices[]" value="{{ $choice }}"
                               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                               placeholder="Enter choice" required>
                        <button type="button" onclick="removeChoice(this)" class="text-red-600 hover:text-red-800 px-3 py-2">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endforeach
            </div>
            
            <button type="button" onclick="addChoice()" class="mt-3 text-blue-600 hover:text-blue-800 text-sm font-medium">
                <i class="fas fa-plus mr-1"></i>Add Another Choice
            </button>
            
            @error('choices')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex space-x-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                <i class="fas fa-save mr-2"></i>Update Task
            </button>
            <a href="{{ route('tasks.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
function addChoice() {
    const container = document.getElementById('choices-container');
    const choiceItem = document.createElement('div');
    choiceItem.className = 'flex items-center space-x-2 choice-item';
    choiceItem.innerHTML = `
        <input type="text" name="choices[]" 
               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
               placeholder="Enter choice" required>
        <button type="button" onclick="removeChoice(this)" class="text-red-600 hover:text-red-800 px-3 py-2">
            <i class="fas fa-times"></i>
        </button>
    `;
    container.appendChild(choiceItem);
}

function removeChoice(button) {
    const container = document.getElementById('choices-container');
    if (container.children.length > 1) {
        button.parentElement.remove();
    } else {
        alert('At least one choice is required!');
    }
}
</script>
@endsection
