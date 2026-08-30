@extends('layouts.app')

@section('title', 'Edit Company - Employee & Task Management')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('companies.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
            <span>Back to Companies</span>
        </a>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Company</h2>
        
        <form action="{{ route('companies.update', $company) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Company Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $company->name) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">Company Logo</label>
                    @if($company->logo)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }}" class="h-20 w-20 rounded object-cover">
                            <p class="text-sm text-gray-500 mt-1">Current logo</p>
                        </div>
                    @endif
                    <input type="file" id="logo" name="logo" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('logo') border-red-500 @enderror">
                    <p class="mt-1 text-sm text-gray-500">Max size: 2MB. Formats: JPG, PNG, GIF</p>
                    @error('logo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="mt-6 flex gap-4">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Update Company
                </button>
                <a href="{{ route('companies.index') }}" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
