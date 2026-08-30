# Quick Start Guide

## 🚀 Get Started in 5 Minutes

### Option 1: Automated Setup (Recommended)

1. **Run setup script:**
   ```bash
   setup.bat
   ```

2. **Create database:**
   - Open HeidiSQL (in Laragon)
   - Create database: `saudi_employee_management`

3. **Run migrations:**
   ```bash
   php artisan migrate
   ```

4. **Start servers:**
   ```bash
   start-dev.bat
   ```

5. **Open browser:**
   ```
   http://localhost:8000
   ```

### Option 2: Manual Setup

```bash
# 1. Install dependencies
composer install
npm install

# 2. Setup environment
copy .env.example .env
php artisan key:generate

# 3. Configure database in .env
# DB_DATABASE=saudi_employee_management
# DB_USERNAME=root
# DB_PASSWORD=

# 4. Run migrations
php artisan migrate

# 5. Create storage link
php artisan storage:link

# 6. Start servers (3 terminals)
php artisan serve          # Terminal 1
npm run dev                # Terminal 2
php artisan queue:work     # Terminal 3
```

## 📝 First Steps After Installation

### 1. Add Your First Company
1. Navigate to **Companies** in sidebar
2. Click **Add Company**
3. Enter company name (e.g., "Acme Corp")
4. Upload logo (optional)
5. Click **Create**

### 2. Add Your First Employee
1. Navigate to **Employees**
2. Click **Add Employee**
3. Fill in details:
   - Name: John Doe
   - Phone: +966 50 123 4567
   - Employee ID: EMP001
   - Company: Select from dropdown
4. Click **Create**

### 3. Create Your First Task
1. Navigate to **Tasks**
2. Click **Add Task**
3. Enter task name: "Shelf Cleanliness"
4. Add choices:
   - Good
   - Bad
   - Excellent
5. Click **Create**

### 4. Assign Task to Employee
1. Go back to **Employees**
2. Click the clipboard icon next to an employee
3. Check the task you created
4. Select a choice (e.g., "Good")
5. Click **Assign Tasks**

### 5. Export Data
1. On any page (Employees/Companies/Tasks)
2. Use search/filter if needed
3. Click **Excel** or **PDF** button
4. File downloads automatically

## 🎯 Common Tasks

### Search for an Employee
```
1. Go to Employees page
2. Type in search box: name, phone, or ID
3. Results filter automatically
```

### Filter Employees by Company
```
1. Go to Employees page
2. Use "Filter by Company" dropdown
3. Select company
4. Table updates automatically
```

### Edit Company Logo
```
1. Go to Companies page
2. Click edit icon on company
3. Choose new logo file
4. Click Update
```

### Delete a Task
```
1. Go to Tasks page
2. Click trash icon on task
3. Confirm deletion
4. Task and all assignments removed
```

## ⚡ Keyboard Shortcuts (Future Enhancement)

Currently, the system uses mouse/touch interaction. Keyboard shortcuts can be added in future versions.

## 🔧 Troubleshooting Quick Fixes

### "Vite manifest not found"
```bash
npm run dev
```

### "Class not found"
```bash
composer dump-autoload
```

### "Storage link missing"
```bash
php artisan storage:link
```

### "Queue not processing"
```bash
php artisan queue:work
```

### Clear all caches
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## 📊 Sample Data (Optional)

Want to test with sample data? Create a seeder:

```bash
php artisan make:seeder SampleDataSeeder
```

Then add sample companies, employees, and tasks in the seeder file.

## 🎓 Learning Resources

- **Laravel Docs:** https://laravel.com/docs/10.x
- **React Docs:** https://react.dev
- **TailwindCSS:** https://tailwindcss.com/docs
- **Lucide Icons:** https://lucide.dev

## 💡 Tips

1. **Always run queue worker** for automated work times
2. **Use filters** before exporting for targeted reports
3. **Upload company logos** for professional appearance
4. **Unique employee IDs** prevent duplicates
5. **Backup database** regularly

## 🆘 Need Help?

Check these files:
- `README.md` - Project overview
- `INSTALLATION.md` - Detailed setup
- `FEATURES.md` - Complete feature list
- `TROUBLESHOOTING.md` - Common issues

## ✅ Checklist

- [ ] Dependencies installed
- [ ] Database created
- [ ] Migrations run
- [ ] Storage linked
- [ ] All 3 servers running
- [ ] Can access http://localhost:8000
- [ ] Added first company
- [ ] Added first employee
- [ ] Created first task
- [ ] Assigned task to employee
- [ ] Tested export feature

**Congratulations! You're ready to use the system! 🎉**
