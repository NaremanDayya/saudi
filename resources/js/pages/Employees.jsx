import React, { useEffect, useState } from 'react';
import { Plus, Edit2, Trash2, ClipboardList } from 'lucide-react';
import DataTable from '../components/DataTable';
import { 
  getEmployees, 
  createEmployee, 
  updateEmployee, 
  deleteEmployee, 
  getCompanies,
  getTasks,
  assignTasks,
  exportData 
} from '../utils/api';

const Employees = () => {
  const [employees, setEmployees] = useState([]);
  const [filteredEmployees, setFilteredEmployees] = useState([]);
  const [companies, setCompanies] = useState([]);
  const [tasks, setTasks] = useState([]);
  const [loading, setLoading] = useState(true);
  const [showModal, setShowModal] = useState(false);
  const [showTaskModal, setShowTaskModal] = useState(false);
  const [editingEmployee, setEditingEmployee] = useState(null);
  const [assigningEmployee, setAssigningEmployee] = useState(null);
  const [formData, setFormData] = useState({
    name: '',
    phone_number: '',
    employee_id: '',
    company_id: '',
  });
  const [selectedTasks, setSelectedTasks] = useState([]);
  const [searchTerm, setSearchTerm] = useState('');
  const [filterCompany, setFilterCompany] = useState('');

  useEffect(() => {
    fetchData();
  }, []);

  const fetchData = async () => {
    try {
      const [employeesRes, companiesRes, tasksRes] = await Promise.all([
        getEmployees(),
        getCompanies(),
        getTasks(),
      ]);
      setEmployees(employeesRes.data);
      setFilteredEmployees(employeesRes.data);
      setCompanies(companiesRes.data);
      setTasks(tasksRes.data);
    } catch (error) {
      console.error('Error fetching data:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleSearch = (term) => {
    setSearchTerm(term);
    filterEmployees(term, filterCompany);
  };

  const handleCompanyFilter = (companyId) => {
    setFilterCompany(companyId);
    filterEmployees(searchTerm, companyId);
  };

  const filterEmployees = (search, company) => {
    let filtered = employees;

    if (search) {
      filtered = filtered.filter(emp =>
        emp.name.toLowerCase().includes(search.toLowerCase()) ||
        emp.phone_number.includes(search) ||
        emp.employee_id.toLowerCase().includes(search.toLowerCase())
      );
    }

    if (company) {
      filtered = filtered.filter(emp => emp.company_id === parseInt(company));
    }

    setFilteredEmployees(filtered);
  };

  const handleSort = (key, direction) => {
    const sorted = [...filteredEmployees].sort((a, b) => {
      let aVal = a[key];
      let bVal = b[key];

      if (key === 'company') {
        aVal = a.company?.name || '';
        bVal = b.company?.name || '';
      }

      if (direction === 'asc') {
        return aVal > bVal ? 1 : -1;
      }
      return aVal < bVal ? 1 : -1;
    });
    setFilteredEmployees(sorted);
  };

  const handleExport = (format) => {
    exportData('employees', format, { 
      search: searchTerm,
      company_id: filterCompany 
    });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      if (editingEmployee) {
        await updateEmployee(editingEmployee.id, formData);
      } else {
        await createEmployee(formData);
      }
      setShowModal(false);
      setFormData({ name: '', phone_number: '', employee_id: '', company_id: '' });
      setEditingEmployee(null);
      fetchData();
    } catch (error) {
      console.error('Error saving employee:', error);
      alert(error.response?.data?.message || 'Error saving employee');
    }
  };

  const handleEdit = (employee) => {
    setEditingEmployee(employee);
    setFormData({
      name: employee.name,
      phone_number: employee.phone_number,
      employee_id: employee.employee_id,
      company_id: employee.company_id,
    });
    setShowModal(true);
  };

  const handleDelete = async (id) => {
    if (window.confirm('Are you sure you want to delete this employee?')) {
      try {
        await deleteEmployee(id);
        fetchData();
      } catch (error) {
        console.error('Error deleting employee:', error);
        alert('Error deleting employee');
      }
    }
  };

  const handleAssignTasks = (employee) => {
    setAssigningEmployee(employee);
    const employeeTasks = employee.tasks.map(task => ({
      task_id: task.id,
      selected_choice: task.pivot?.selected_choice || '',
    }));
    setSelectedTasks(employeeTasks);
    setShowTaskModal(true);
  };

  const handleTaskToggle = (taskId) => {
    const exists = selectedTasks.find(t => t.task_id === taskId);
    if (exists) {
      setSelectedTasks(selectedTasks.filter(t => t.task_id !== taskId));
    } else {
      setSelectedTasks([...selectedTasks, { task_id: taskId, selected_choice: '' }]);
    }
  };

  const handleChoiceChange = (taskId, choice) => {
    setSelectedTasks(selectedTasks.map(t =>
      t.task_id === taskId ? { ...t, selected_choice: choice } : t
    ));
  };

  const handleSubmitTasks = async (e) => {
    e.preventDefault();
    try {
      await assignTasks(assigningEmployee.id, { tasks: selectedTasks });
      setShowTaskModal(false);
      setAssigningEmployee(null);
      setSelectedTasks([]);
      fetchData();
    } catch (error) {
      console.error('Error assigning tasks:', error);
      alert('Error assigning tasks');
    }
  };

  const columns = [
    { key: 'id', label: 'ID', sortable: true },
    { key: 'name', label: 'Name', sortable: true },
    { key: 'phone_number', label: 'Phone', sortable: true },
    { key: 'employee_id', label: 'Employee ID', sortable: true },
    {
      key: 'company',
      label: 'Company',
      sortable: true,
      render: (row) => row.company?.name || 'N/A',
    },
    {
      key: 'tasks',
      label: 'Tasks',
      render: (row) => (
        <span className="px-2 py-1 bg-purple-100 text-purple-700 rounded text-xs font-medium">
          {row.tasks?.length || 0} assigned
        </span>
      ),
    },
    {
      key: 'actions',
      label: 'Actions',
      render: (row) => (
        <div className="flex gap-2">
          <button
            onClick={() => handleAssignTasks(row)}
            className="p-2 text-purple-600 hover:bg-purple-50 rounded-lg transition-colors"
            title="Assign Tasks"
          >
            <ClipboardList size={18} />
          </button>
          <button
            onClick={() => handleEdit(row)}
            className="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
          >
            <Edit2 size={18} />
          </button>
          <button
            onClick={() => handleDelete(row.id)}
            className="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
          >
            <Trash2 size={18} />
          </button>
        </div>
      ),
    },
  ];

  if (loading) {
    return (
      <div className="flex items-center justify-center h-64">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
      </div>
    );
  }

  return (
    <div className="space-y-6">
      <div className="flex justify-between items-center">
        <div>
          <h1 className="text-3xl font-bold text-gray-900">Employees</h1>
          <p className="text-gray-600 mt-1">Manage employee records</p>
        </div>
        <button
          onClick={() => {
            setEditingEmployee(null);
            setFormData({ name: '', phone_number: '', employee_id: '', company_id: '' });
            setShowModal(true);
          }}
          className="flex items-center gap-2 btn-primary"
        >
          <Plus size={20} />
          Add Employee
        </button>
      </div>

      <div className="bg-white rounded-lg shadow-sm p-4">
        <label className="block text-sm font-medium text-gray-700 mb-2">
          Filter by Company
        </label>
        <select
          value={filterCompany}
          onChange={(e) => handleCompanyFilter(e.target.value)}
          className="input-field max-w-xs"
        >
          <option value="">All Companies</option>
          {companies.map(company => (
            <option key={company.id} value={company.id}>
              {company.name}
            </option>
          ))}
        </select>
      </div>

      <DataTable
        columns={columns}
        data={filteredEmployees}
        onSearch={handleSearch}
        onSort={handleSort}
        onExport={handleExport}
        searchPlaceholder="Search employees..."
        exportType="employees"
      />

      {showModal && (
        <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
          <div className="bg-white rounded-lg max-w-md w-full p-6">
            <h2 className="text-2xl font-bold mb-4">
              {editingEmployee ? 'Edit Employee' : 'Add Employee'}
            </h2>
            <form onSubmit={handleSubmit} className="space-y-4">
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input
                  type="text"
                  value={formData.name}
                  onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                  className="input-field"
                  required
                />
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                <input
                  type="text"
                  value={formData.phone_number}
                  onChange={(e) => setFormData({ ...formData, phone_number: e.target.value })}
                  className="input-field"
                  required
                />
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Employee ID</label>
                <input
                  type="text"
                  value={formData.employee_id}
                  onChange={(e) => setFormData({ ...formData, employee_id: e.target.value })}
                  className="input-field"
                  required
                />
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Company</label>
                <select
                  value={formData.company_id}
                  onChange={(e) => setFormData({ ...formData, company_id: e.target.value })}
                  className="input-field"
                  required
                >
                  <option value="">Select Company</option>
                  {companies.map(company => (
                    <option key={company.id} value={company.id}>
                      {company.name}
                    </option>
                  ))}
                </select>
              </div>
              <div className="flex gap-3 pt-4">
                <button type="submit" className="btn-primary flex-1">
                  {editingEmployee ? 'Update' : 'Create'}
                </button>
                <button
                  type="button"
                  onClick={() => setShowModal(false)}
                  className="btn-secondary flex-1"
                >
                  Cancel
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {showTaskModal && (
        <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
          <div className="bg-white rounded-lg max-w-2xl w-full p-6 max-h-[90vh] overflow-y-auto">
            <h2 className="text-2xl font-bold mb-4">
              Assign Tasks to {assigningEmployee?.name}
            </h2>
            <form onSubmit={handleSubmitTasks} className="space-y-4">
              {tasks.map(task => {
                const isSelected = selectedTasks.find(t => t.task_id === task.id);
                return (
                  <div key={task.id} className="border border-gray-200 rounded-lg p-4">
                    <div className="flex items-start gap-3">
                      <input
                        type="checkbox"
                        checked={!!isSelected}
                        onChange={() => handleTaskToggle(task.id)}
                        className="mt-1"
                      />
                      <div className="flex-1">
                        <h3 className="font-medium text-gray-900">{task.name}</h3>
                        {isSelected && (
                          <div className="mt-2 space-y-2">
                            <label className="block text-sm text-gray-600">Select Choice:</label>
                            <div className="flex flex-wrap gap-2">
                              {task.choices.map((choice, index) => (
                                <label key={index} className="flex items-center gap-2">
                                  <input
                                    type="radio"
                                    name={`task-${task.id}`}
                                    value={choice}
                                    checked={isSelected.selected_choice === choice}
                                    onChange={(e) => handleChoiceChange(task.id, e.target.value)}
                                  />
                                  <span className="text-sm">{choice}</span>
                                </label>
                              ))}
                            </div>
                          </div>
                        )}
                      </div>
                    </div>
                  </div>
                );
              })}
              <div className="flex gap-3 pt-4">
                <button type="submit" className="btn-primary flex-1">
                  Assign Tasks
                </button>
                <button
                  type="button"
                  onClick={() => setShowTaskModal(false)}
                  className="btn-secondary flex-1"
                >
                  Cancel
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

export default Employees;
