@extends('layouts.app')

@section('title', 'Add Task - Employee & Task Management')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('tasks.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
            <span>Back to Tasks</span>
        </a>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Add New Task</h2>
        
        <form action="{{ route('tasks.store') }}" method="POST" id="taskForm">
            @csrf
            
            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Task Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Choices *</label>
                    <div id="choicesContainer" class="space-y-2">
                        @if(old('choices'))
                            @foreach(old('choices') as $index => $choice)
                                <div class="flex gap-2 choice-item">
                                    <input type="text" name="choices[]" value="{{ $choice }}" required class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter choice">
                                    <button type="button" onclick="removeChoice(this)" class="px-3 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition-colors">
                                        <i data-lucide="x" class="w-5 h-5"></i>
                                    </button>
                                </div>
                            @endforeach
                        @else
                            <div class="flex gap-2 choice-item">
                                <input type="text" name="choices[]" required class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter choice">
                                <button type="button" onclick="removeChoice(this)" class="px-3 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition-colors">
                                    <i data-lucide="x" class="w-5 h-5"></i>
                                </button>
                            </div>
                        @endif
                    </div>
                    <button type="button" onclick="addChoice()" class="mt-2 inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>Add Choice</span>
                    </button>
                    @error('choices')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="mt-6 flex gap-4">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Create Task
                </button>
                <a href="{{ route('tasks.index') }}" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function addChoice() {
    const container = document.getElementById('choicesContainer');
    const div = document.createElement('div');
    div.className = 'flex gap-2 choice-item';
    div.innerHTML = `
        <input type="text" name="choices[]" required class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter choice">
        <button type="button" onclick="removeChoice(this)" class="px-3 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition-colors">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    `;
    container.appendChild(div);
    lucide.createIcons();
}

function removeChoice(button) {
    const container = document.getElementById('choicesContainer');
    if (container.children.length > 1) {
        button.closest('.choice-item').remove();
    } else {
        alert('At least one choice is required');
    }
}
</script>
@endpush
@endsection
