@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Edit Employee</h1>
    <p class="text-gray-600">Update employee information</p>
</div>

<div class="bg-white rounded-lg shadow p-6 max-w-4xl">
    <form action="{{ route('employees.update', $employee) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">اسم الموظف (Employee Name) *</label>
                <input type="text" name="name" id="name" value="{{ old('name', $employee->name) }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror" 
                       required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="employee_id" class="block text-sm font-medium text-gray-700 mb-2">Employee ID *</label>
                <input type="text" name="employee_id" id="employee_id" value="{{ old('employee_id', $employee->employee_id) }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('employee_id') border-red-500 @enderror" 
                       required>
                @error('employee_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-2">تاريخ ميلاده (Date of Birth) *</label>
                <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth', $employee->date_of_birth) }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('date_of_birth') border-red-500 @enderror" 
                       required>
                @error('date_of_birth')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="national_id" class="block text-sm font-medium text-gray-700 mb-2">رقم هويته الوطنية (National ID) *</label>
                <input type="text" name="national_id" id="national_id" value="{{ old('national_id', $employee->national_id) }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('national_id') border-red-500 @enderror" 
                       required>
                @error('national_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number', $employee->phone_number) }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('phone_number') border-red-500 @enderror" 
                       required>
                @error('phone_number')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">رقم جواله (Phone Number) *</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $employee->phone) }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('phone') border-red-500 @enderror" 
                       required>
                @error('phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="iban" class="block text-sm font-medium text-gray-700 mb-2">رقم آيبانه البنكي (IBAN) *</label>
                <input type="text" name="iban" id="iban" value="{{ old('iban', $employee->iban) }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('iban') border-red-500 @enderror" 
                       required>
                @error('iban')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">الجنس (Gender) *</label>
                <select name="gender" id="gender" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('gender') border-red-500 @enderror" 
                        required>
                    <option value="">اختر الجنس (Select Gender)</option>
                    <option value="male" {{ old('gender', $employee->gender) == 'male' ? 'selected' : '' }}>ذكر (Male)</option>
                    <option value="female" {{ old('gender', $employee->gender) == 'female' ? 'selected' : '' }}>أنثى (Female)</option>
                </select>
                @error('gender')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="education_level" class="block text-sm font-medium text-gray-700 mb-2">نوع الشهادة العلمية (Education Level) *</label>
                <select name="education_level" id="education_level" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('education_level') border-red-500 @enderror" 
                        required>
                    <option value="">اختر الشهادة (Select Education)</option>
                    <option value="high_school" {{ old('education_level', $employee->education_level) == 'high_school' ? 'selected' : '' }}>ثانوي (High School)</option>
                    <option value="university" {{ old('education_level', $employee->education_level) == 'university' ? 'selected' : '' }}>جامعي (University)</option>
                </select>
                @error('education_level')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">تاريخ بدء العمل (Start Date) *</label>
                <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $employee->start_date) }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('start_date') border-red-500 @enderror" 
                       required>
                @error('start_date')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="salary" class="block text-sm font-medium text-gray-700 mb-2">الراتب الشهري (Monthly Salary) *</label>
                <input type="number" name="salary" id="salary" value="{{ old('salary', $employee->salary) }}" step="0.01" min="0"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('salary') border-red-500 @enderror" 
                       required>
                @error('salary')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="company_id" class="block text-sm font-medium text-gray-700 mb-2">Company *</label>
                <select name="company_id" id="company_id" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('company_id') border-red-500 @enderror" 
                        required>
                    <option value="">Select a company</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" {{ old('company_id', $employee->company_id) == $company->id ? 'selected' : '' }}>
                            {{ $company->name }}
                        </option>
                    @endforeach
                </select>
                @error('company_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-6">
            <label for="contract_image" class="block text-sm font-medium text-gray-700 mb-2">صورة العقد الوظيفي (Employment Contract Image)</label>
            @if($employee->contract_image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $employee->contract_image) }}" alt="Contract Image" class="max-w-xs rounded border">
                    <p class="text-sm text-gray-600 mt-1">Current contract image</p>
                </div>
            @endif
            <input type="file" name="contract_image" id="contract_image" accept="image/*"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('contract_image') border-red-500 @enderror">
            <p class="text-sm text-gray-500 mt-1">Leave empty to keep current image</p>
            @error('contract_image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex space-x-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                <i class="fas fa-save mr-2"></i>Update Employee
            </button>
            <a href="{{ route('employees.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
