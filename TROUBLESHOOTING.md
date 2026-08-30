# 🔧 Troubleshooting Guide

## Common Issues and Solutions

---

## 🗄️ Database Issues

### Issue: "could not find driver" Error

**Symptoms:**
```
PDOException: could not find driver
```

**Solutions:**

1. **Enable MySQL Extension in PHP**
   - Open `php.ini` file
   - Find line: `;extension=pdo_mysql`
   - Remove the semicolon: `extension=pdo_mysql`
   - Restart Apache/Laragon

2. **Use MySQL Instead of SQLite**
   - Open `.env` file
   - Change:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=newalaa
     DB_USERNAME=root
     DB_PASSWORD=
     ```

3. **Verify MySQL is Running**
   - In Laragon, check if MySQL is started
   - Click "Start All" if needed

---

### Issue: Database Connection Refused

**Symptoms:**
```
SQLSTATE[HY000] [2002] Connection refused
```

**Solutions:**

1. **Check MySQL Service**
   - Ensure MySQL is running in Laragon
   - Click "Start All" button

2. **Verify Database Exists**
   ```bash
   mysql -u root -p
   SHOW DATABASES;
   ```
   - If `newalaa` is not listed, create it:
     ```sql
     CREATE DATABASE newalaa;
     ```

3. **Check .env Credentials**
   - Verify DB_USERNAME and DB_PASSWORD
   - Default Laragon: username=`root`, password=empty

---

### Issue: Migration Failed

**Symptoms:**
```
SQLSTATE[42S01]: Base table or view already exists
```

**Solutions:**

1. **Fresh Migration**
   ```bash
   php artisan migrate:fresh
   ```
   ⚠️ Warning: This drops all tables

2. **Rollback and Migrate**
   ```bash
   php artisan migrate:rollback
   php artisan migrate
   ```

---

## 📁 File Upload Issues

### Issue: Logo Upload Not Working

**Symptoms:**
- Files not saving
- Broken image links

**Solutions:**

1. **Create Storage Link**
   ```bash
   php artisan storage:link
   ```

2. **Check Permissions**
   - Ensure `storage/app/public` is writable
   - On Windows, right-click folder → Properties → Security

3. **Verify Upload Directory**
   - Check `storage/app/public/logos` exists
   - Create manually if needed

4. **Check File Size Limit**
   - Edit `php.ini`:
     ```ini
     upload_max_filesize = 10M
     post_max_size = 10M
     ```
   - Restart Apache

---

## 🎨 Frontend Issues

### Issue: DataTables Not Loading

**Symptoms:**
- Tables show raw data
- No search/filter functionality

**Solutions:**

1. **Check Internet Connection**
   - DataTables loads from CDN
   - Ensure internet access

2. **Check Browser Console**
   - Press F12 → Console tab
   - Look for JavaScript errors

3. **Clear Browser Cache**
   - Press Ctrl + Shift + Delete
   - Clear cached images and files

4. **Verify jQuery Loads First**
   - Check `layouts/app.blade.php`
   - jQuery must load before DataTables

---

### Issue: Styles Not Applying

**Symptoms:**
- Page looks unstyled
- No colors or layout

**Solutions:**

1. **Check TailwindCSS CDN**
   - Verify internet connection
   - Check `layouts/app.blade.php` has:
     ```html
     <script src="https://cdn.tailwindcss.com"></script>
     ```

2. **Clear Browser Cache**
   - Hard refresh: Ctrl + F5

---

## 🔐 Permission Issues

### Issue: 500 Internal Server Error

**Symptoms:**
- White screen
- "Whoops, something went wrong"

**Solutions:**

1. **Check Storage Permissions**
   ```bash
   # On Linux/Mac
   chmod -R 775 storage
   chmod -R 775 bootstrap/cache
   ```

2. **Check Error Logs**
   - Look in `storage/logs/laravel.log`
   - Shows detailed error information

3. **Enable Debug Mode**
   - In `.env`:
     ```env
     APP_DEBUG=true
     ```
   - ⚠️ Disable in production!

---

## 📦 Package Issues

### Issue: Class Not Found

**Symptoms:**
```
Class 'Yajra\DataTables\Facades\DataTables' not found
```

**Solutions:**

1. **Install Dependencies**
   ```bash
   composer install
   ```

2. **Update Composer**
   ```bash
   composer update
   ```

3. **Clear Cache**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   php artisan route:clear
   ```

---

### Issue: Excel Export Not Working

**Symptoms:**
- Export button does nothing
- Download fails

**Solutions:**

1. **Verify Package Installation**
   ```bash
   composer require maatwebsite/excel
   ```

2. **Publish Config**
   ```bash
   php artisan vendor:publish --provider="Maatwebsite\Excel\ExcelServiceProvider"
   ```

3. **Check Export Class**
   - Verify `app/Exports/CompaniesExport.php` exists

---

## 🎯 Route Issues

### Issue: 404 Not Found

**Symptoms:**
- Page not found error
- Routes don't work

**Solutions:**

1. **Clear Route Cache**
   ```bash
   php artisan route:clear
   php artisan route:cache
   ```

2. **Check Route List**
   ```bash
   php artisan route:list
   ```

3. **Verify .htaccess**
   - Ensure `public/.htaccess` exists
   - Check mod_rewrite is enabled

---

## 🔄 Background Job Issues

### Issue: Work Times Not Assigned

**Symptoms:**
- Employees have no start/end times
- Job doesn't run

**Solutions:**

1. **Run Job Manually**
   ```bash
   php artisan employees:assign-work-times
   ```

2. **Check Job Queue**
   ```bash
   php artisan queue:work
   ```

3. **Verify Command Exists**
   ```bash
   php artisan list
   ```
   - Should show `employees:assign-work-times`

---

## 🌐 Server Issues

### Issue: Server Won't Start

**Symptoms:**
```
Address already in use
```

**Solutions:**

1. **Use Different Port**
   ```bash
   php artisan serve --port=8001
   ```

2. **Kill Existing Process**
   - On Windows:
     ```bash
     netstat -ano | findstr :8000
     taskkill /PID [PID_NUMBER] /F
     ```

3. **Use Laragon's Apache**
   - Access via: `http://newalaa.test`

---

## 📊 Data Issues

### Issue: No Data Showing

**Symptoms:**
- Empty tables
- No records

**Solutions:**

1. **Add Demo Data**
   ```bash
   php artisan db:seed --class=DemoDataSeeder
   ```

2. **Check Database Connection**
   - Verify `.env` settings
   - Test with: `php artisan tinker`
     ```php
     DB::connection()->getPdo();
     ```

3. **Manually Add Data**
   - Use the "Add" buttons in the UI

---

## 🔍 Debugging Tips

### Enable Detailed Errors

1. **Update .env**
   ```env
   APP_DEBUG=true
   APP_ENV=local
   LOG_LEVEL=debug
   ```

2. **Check Logs**
   - Location: `storage/logs/laravel.log`
   - Shows detailed error traces

### Browser Developer Tools

1. **Open Console** (F12)
   - Check for JavaScript errors
   - View network requests

2. **Network Tab**
   - See AJAX requests
   - Check response data

### Database Queries

1. **Enable Query Log**
   ```php
   DB::enableQueryLog();
   // Your code
   dd(DB::getQueryLog());
   ```

---

## 🆘 Still Having Issues?

### Checklist

- [ ] PHP version 8.1 or higher?
- [ ] Composer installed?
- [ ] MySQL running?
- [ ] Database created?
- [ ] .env file configured?
- [ ] Migrations run?
- [ ] Storage link created?
- [ ] Internet connection active?
- [ ] Browser cache cleared?

### Get Help

1. **Check Laravel Logs**
   - `storage/logs/laravel.log`

2. **Verify Installation**
   ```bash
   php artisan about
   ```

3. **Test Database**
   ```bash
   php artisan tinker
   >>> App\Models\Company::count()
   ```

4. **Review Documentation**
   - README_SETUP.md
   - QUICKSTART.md
   - Laravel Docs: https://laravel.com/docs

---

## 🔄 Fresh Start

If all else fails, start fresh:

```bash
# 1. Drop database
mysql -u root -p
DROP DATABASE newalaa;
CREATE DATABASE newalaa;
exit;

# 2. Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# 3. Reinstall dependencies
composer install

# 4. Run migrations
php artisan migrate

# 5. Add demo data
php artisan db:seed --class=DemoDataSeeder

# 6. Create storage link
php artisan storage:link

# 7. Start server
php artisan serve
```

---

**Remember:** Most issues are related to database configuration or missing dependencies. Always check `.env` file first!
