<aside class="w-64 bg-white border-r border-gray-200 flex flex-col">
    <div class="p-6 border-b border-gray-200">
        <h1 class="text-xl font-bold text-gray-800">Employee & Task Management</h1>
    </div>
    
    <nav class="flex-1 p-4 space-y-2">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
            <span class="font-medium">Dashboard</span>
        </a>
        
        <a href="{{ route('companies.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('companies.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
            <i data-lucide="building-2" class="w-5 h-5"></i>
            <span class="font-medium">Companies</span>
        </a>
        
        <a href="{{ route('employees.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('employees.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
            <i data-lucide="users" class="w-5 h-5"></i>
            <span class="font-medium">Employees</span>
        </a>
        
        <a href="{{ route('tasks.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('tasks.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
            <i data-lucide="clipboard-list" class="w-5 h-5"></i>
            <span class="font-medium">Tasks</span>
        </a>
    </nav>
    
    <div class="p-4 border-t border-gray-200">
        <div class="text-sm text-gray-500 text-center">
            <p>Version 1.0.0</p>
            <p class="mt-1">© 2026</p>
        </div>
    </div>
</aside>
