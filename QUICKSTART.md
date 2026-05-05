# 🚀 Quick Start Guide

## Step 1: Configure Database

1. Open `.env` file in the root directory
2. Update these lines:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=newalaa
DB_USERNAME=root
DB_PASSWORD=
```

## Step 2: Create Database

### Option A: Using Laragon HeidiSQL
1. Open Laragon
2. Click "Database" button
3. In HeidiSQL, right-click on the left panel
4. Select "Create new" → "Database"
5. Name it: `newalaa`
6. Click OK

### Option B: Using Command Line
```bash
mysql -u root -p
CREATE DATABASE newalaa;
exit;
```

## Step 3: Run Migrations

Open terminal in project directory and run:

```bash
php artisan migrate
```

## Step 4: (Optional) Add Demo Data

To add sample companies, employees, and tasks:

```bash
php artisan db:seed --class=DemoDataSeeder
```

## Step 5: Start the Server

```bash
php artisan serve
```

## Step 6: Access the Application

Open your browser and visit:
```
http://localhost:8000
```

## 🎉 You're Ready!

You should now see the dashboard with:
- Sidebar navigation (Dashboard, Employees, Companies, Tasks)
- Statistics cards
- Modern, responsive design

## 📝 Next Steps

1. **Add a Company**: Click "Companies" → "Add Company"
2. **Add an Employee**: Click "Employees" → "Add Employee"
3. **Create Tasks**: Click "Tasks" → "Add Task"
4. **Assign Tasks**: Go to Employees → Click "Tasks" on any employee

## ⚙️ Background Job (Optional)

To automatically assign work times to employees daily:

```bash
php artisan schedule:work
```

Or run manually:
```bash
php artisan employees:assign-work-times
```

## 🔍 Features to Explore

- **Search & Filter**: Use the search box in any table
- **Export Data**: Click Excel, PDF, or Print buttons
- **Task Assignment**: Assign multiple tasks with choices to employees
- **Responsive Design**: Try on mobile/tablet
- **Logo Upload**: Add company logos with preview

---

**Need Help?** Check `README_SETUP.md` for detailed documentation.
