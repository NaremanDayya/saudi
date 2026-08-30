# Employee & Task Management System - Setup Guide

## 🚀 Quick Start

This is a complete Laravel-based Employee & Task Management System with modern UI and comprehensive features.

## 📋 Prerequisites

- PHP 8.1 or higher
- MySQL Database
- Composer
- Laragon (recommended) or any PHP development environment

## 🔧 Installation Steps

### 1. Database Configuration

Update your `.env` file with MySQL configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=newalaa
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Create Database

Create a new MySQL database named `newalaa`:

```sql
CREATE DATABASE newalaa;
```

Or use Laragon's HeidiSQL to create the database.

### 3. Run Migrations

```bash
php artisan migrate
```

This will create all necessary tables:
- companies
- employees
- tasks
- employee_task (pivot table)

### 4. Start the Development Server

```bash
php artisan serve
```

Visit: http://localhost:8000

## 📚 Features

### ✅ Implemented Features

1. **Dashboard**
   - Overview statistics (Total Employees, Companies, Tasks)
   - Recent employees list
   - Clean, modern UI with sidebar navigation

2. **Companies Module**
   - Add/Edit/Delete companies
   - Upload company logos with preview
   - DataTables with search, sort, filter
   - Export to Excel, PDF, Print

3. **Employees Module**
   - Add/Edit/Delete employees
   - Fields: Name, Employee ID, Phone, Company
   - Automatic work time assignment (8 AM - 4 PM range)
   - Task assignment system
   - DataTables with search, sort, filter
   - Export to Excel, PDF, Print

4. **Tasks Module**
   - Add/Edit/Delete tasks
   - Dynamic choices (e.g., Good, Bad, Excellent)
   - Assign tasks to employees
   - Select choices for each assigned task
   - DataTables with search, sort, filter
   - Export to Excel, PDF, Print

5. **Task Assignment**
   - Assign multiple tasks to employees
   - Select specific choices for each task
   - Visual checkbox/radio interface
   - Real-time choice selection

6. **Work Time Management**
   - Automatic random work time assignment
   - Time range: 08:00 AM to 04:00 PM
   - Background job processing
   - Daily scheduled task

## 🎨 UI/UX Features

- **Responsive Design**: Works on desktop, tablet, and mobile
- **Modern Sidebar Navigation**: Easy access to all modules
- **TailwindCSS Styling**: Clean, professional appearance
- **Font Awesome Icons**: Visual clarity
- **DataTables Integration**: Advanced table features
- **Form Validation**: Client and server-side validation
- **Success/Error Messages**: User feedback
- **Image Upload Preview**: Real-time logo preview

## 🔄 Background Jobs

### Assign Work Times

Run manually:
```bash
php artisan employees:assign-work-times
```

Scheduled to run daily automatically. To enable scheduling:
```bash
php artisan schedule:work
```

Or add to cron (Linux/Mac):
```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

## 📊 Database Structure

### Companies Table
- id
- name
- logo (nullable)
- timestamps

### Employees Table
- id
- name
- phone_number
- employee_id (unique)
- company_id (foreign key)
- start_time (nullable)
- end_time (nullable)
- timestamps

### Tasks Table
- id
- name
- choices (JSON array)
- timestamps

### Employee_Task Pivot Table
- id
- employee_id (foreign key)
- task_id (foreign key)
- selected_choice (nullable)
- timestamps

## 🛠️ Technology Stack

- **Backend**: Laravel 11
- **Frontend**: Blade Templates, TailwindCSS
- **JavaScript**: jQuery, DataTables
- **Database**: MySQL
- **Export**: Maatwebsite Excel, DomPDF
- **Icons**: Font Awesome 6

## 📱 Routes

- `/` - Dashboard
- `/companies` - Companies list
- `/companies/create` - Add company
- `/companies/{id}/edit` - Edit company
- `/employees` - Employees list
- `/employees/create` - Add employee
- `/employees/{id}/edit` - Edit employee
- `/employees/{id}/tasks` - Assign tasks to employee
- `/tasks` - Tasks list
- `/tasks/create` - Add task
- `/tasks/{id}/edit` - Edit task

## 🎯 Usage Guide

### Adding a Company
1. Navigate to Companies
2. Click "Add Company"
3. Enter company name
4. Upload logo (optional)
5. Click "Save Company"

### Adding an Employee
1. Navigate to Employees
2. Click "Add Employee"
3. Fill in: Name, Employee ID, Phone, Company
4. Click "Save Employee"
5. Work times will be assigned automatically

### Creating a Task
1. Navigate to Tasks
2. Click "Add Task"
3. Enter task name (e.g., "Shelf Cleanliness")
4. Add choices (e.g., "Good", "Bad", "Excellent")
5. Click "Save Task"

### Assigning Tasks to Employee
1. Navigate to Employees
2. Click "Tasks" on any employee
3. Check tasks to assign
4. Select choice for each task
5. Click "Save Task Assignments"

## 🔐 Security Notes

- All forms include CSRF protection
- File uploads are validated (type, size)
- Database relationships use foreign key constraints
- Input validation on both client and server side

## 📈 Scalability

The system is designed to be scalable:
- Easy to add new fields to models
- Modular controller structure
- Reusable Blade components
- Clean database relationships
- Job queue support for background tasks

## 🐛 Troubleshooting

### Database Connection Error
- Check `.env` file configuration
- Ensure MySQL is running
- Verify database exists

### File Upload Issues
- Check `storage/app/public` permissions
- Ensure storage link exists: `php artisan storage:link`

### DataTables Not Loading
- Clear browser cache
- Check JavaScript console for errors
- Ensure jQuery loads before DataTables

## 📞 Support

For issues or questions, check:
- Laravel Documentation: https://laravel.com/docs
- DataTables Documentation: https://datatables.net/
- TailwindCSS Documentation: https://tailwindcss.com/

---

**Built with ❤️ using Laravel & Modern Web Technologies**
