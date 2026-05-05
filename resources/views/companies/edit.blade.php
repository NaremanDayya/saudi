@extends('layouts.app')

@section('title', 'Edit Company')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Edit Company</h1>
    <p class="text-gray-600">Update company information</p>
</div>

<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <form action="{{ route('companies.update', $company) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Company Name *</label>
            <input type="text" name="name" id="name" value="{{ old('name', $company->name) }}" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror" 
                   required>
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">Company Logo</label>
            
            @if($company->logo)
                <div class="mb-4">
                    <p class="text-sm text-gray-600 mb-2">Current Logo:</p>
                    <img src="{{ Storage::url($company->logo) }}" alt="Current Logo" class="h-32 w-32 object-cover rounded-lg border">
                </div>
            @endif
            
            <input type="file" name="logo" id="logo" accept="image/*"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('logo') border-red-500 @enderror"
                   onchange="previewImage(event)">
            @error('logo')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
            <div id="logo-preview" class="mt-4 hidden">
                <p class="text-sm text-gray-600 mb-2">New Logo Preview:</p>
                <img id="preview-img" src="" alt="Logo Preview" class="h-32 w-32 object-cover rounded-lg border">
            </div>
        </div>

        <div class="flex space-x-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                <i class="fas fa-save mr-2"></i>Update Company
            </button>
            <a href="{{ route('companies.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
function previewImage(event) {
    const preview = document.getElementById('logo-preview');
    const img = document.getElementById('preview-img');
    const file = event.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endsection
