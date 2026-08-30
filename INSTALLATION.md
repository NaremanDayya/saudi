# Installation Guide - Employee & Task Management System

## Prerequisites
- PHP 8.1 or higher
- Composer
- Node.js & npm
- MySQL database
- Laragon (or any web server)

## Step-by-Step Installation

### 1. Install Dependencies

```bash
# Navigate to project directory
cd D:\laragon\www\saudi

# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 2. Environment Configuration

```bash
# Copy environment file
copy .env.example .env

# Generate application key
php artisan key:generate
```

### 3. Configure Database

Open `.env` file and update database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=saudi_employee_management
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Create Database

In MySQL, create the database:

```sql
CREATE DATABASE saudi_employee_management;
```

Or use Laragon's HeidiSQL to create it.

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Create Storage Link

```bash
php artisan storage:link
```

### 7. Start Development Servers

Open **3 separate terminals**:

**Terminal 1 - Laravel Backend:**
```bash
php artisan serve
```

**Terminal 2 - Frontend (Vite):**
```bash
npm run dev
```

**Terminal 3 - Queue Worker (for automated work times):**
```bash
php artisan queue:work
```

### 8. Access Application

Open your browser and navigate to:
```
http://localhost:8000
```

## Features Overview

### 📊 Dashboard
- View statistics (total employees, companies, tasks)
- See recent employees
- Quick overview of system status

### 👥 Employees Module
- Add/Edit/Delete employees
- Assign employees to companies
- Assign tasks with choices to employees
- Filter by company
- Search by name, phone, or employee ID
- Export to Excel/PDF

### 🏢 Companies Module
- Add/Edit/Delete companies
- Upload company logos
- View employee count per company
- Search and sort
- Export to Excel/PDF

### ✅ Tasks Module
- Create tasks with custom choices
- Example: "Shelf Cleanliness" with choices ["Good", "Bad", "Excellent"]
- Assign tasks to employees
- Export to Excel/PDF

### ⏱️ Automated Work Times
- System automatically generates random work times daily
- Times range: 8:00 AM - 4:00 PM
- Runs via scheduled job (queue worker)

## Troubleshooting

### Issue: "Class not found" errors
**Solution:** Run `composer dump-autoload`

### Issue: Vite not loading
**Solution:** 
1. Delete `node_modules` folder
2. Run `npm install` again
3. Run `npm run dev`

### Issue: Database connection error
**Solution:** 
1. Check MySQL is running in Laragon
2. Verify database credentials in `.env`
3. Ensure database exists

### Issue: Storage/logs permission errors
**Solution:** 
```bash
# Windows (run as administrator)
icacls storage /grant Users:F /T
icacls bootstrap/cache /grant Users:F /T
```

### Issue: Queue jobs not running
**Solution:** Make sure queue worker is running:
```bash
php artisan queue:work
```

## Production Deployment

### 1. Optimize Application
```bash
composer install --optimize-autoloader --no-dev
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 2. Set Environment
Update `.env`:
```env
APP_ENV=production
APP_DEBUG=false
```

### 3. Setup Cron Job
Add to crontab for scheduled tasks:
```
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

### 4. Setup Supervisor (for queue worker)
Create supervisor config file:
```ini
[program:saudi-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path-to-project/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/path-to-project/storage/logs/worker.log
```

## Default Admin Access

The system is designed for a single admin user. No authentication is required in the current version. To add authentication, you can use Laravel Breeze or Sanctum.

## Support

For issues or questions, refer to:
- Laravel Documentation: https://laravel.com/docs
- React Documentation: https://react.dev
- TailwindCSS: https://tailwindcss.com

## License

MIT License
