import React from 'react';
import { Link, useLocation } from 'react-router-dom';

function Sidebar() {
  const location = useLocation();

  const isActive = (path) => location.pathname === path ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100';

  return (
    <div className="w-64 bg-white shadow-sm border-r border-gray-200 flex flex-col">
      <div className="p-6 border-b border-gray-200">
        <h1 className="text-xl font-bold text-gray-800">Management</h1>
      </div>

      <nav className="flex-1 p-4 space-y-2">
        <Link
          to="/"
          className={`block px-4 py-2 rounded-lg transition ${isActive('/')}`}
        >
          Dashboard
        </Link>
        <Link
          to="/companies"
          className={`block px-4 py-2 rounded-lg transition ${isActive('/companies')}`}
        >
          Companies
        </Link>
        <Link
          to="/employees"
          className={`block px-4 py-2 rounded-lg transition ${isActive('/employees')}`}
        >
          Employees
        </Link>
        <Link
          to="/tasks"
          className={`block px-4 py-2 rounded-lg transition ${isActive('/tasks')}`}
        >
          Tasks
        </Link>
      </nav>

      <div className="p-4 border-t border-gray-200">
        <button className="w-full px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg">
          Logout
        </button>
      </div>
    </div>
  );
}

export default Sidebar;
