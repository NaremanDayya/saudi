# Troubleshooting Guide

## 🔧 Common Issues & Solutions

### Installation Issues

#### Issue: "composer: command not found"
**Cause:** Composer not installed or not in PATH

**Solution:**
1. Download Composer from https://getcomposer.org
2. Install globally
3. Restart terminal
4. Verify: `composer --version`

---

#### Issue: "npm: command not found"
**Cause:** Node.js not installed

**Solution:**
1. Download Node.js from https://nodejs.org
2. Install LTS version
3. Restart terminal
4. Verify: `npm --version`

---

#### Issue: "Class 'PDO' not found"
**Cause:** PHP PDO extension not enabled

**Solution:**
1. Open `php.ini` (in Laragon: Menu → PHP → php.ini)
2. Find line: `;extension=pdo_mysql`
3. Remove semicolon: `extension=pdo_mysql`
4. Restart Laragon
5. Verify: `php -m | findstr pdo`

---

### Database Issues

#### Issue: "SQLSTATE[HY000] [1045] Access denied"
**Cause:** Wrong database credentials

**Solution:**
1. Open `.env` file
2. Verify credentials:
   ```env
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=saudi_employee_management
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Test MySQL connection in HeidiSQL
4. Clear config cache: `php artisan config:clear`

---

#### Issue: "SQLSTATE[HY000] [1049] Unknown database"
**Cause:** Database doesn't exist

**Solution:**
1. Open HeidiSQL (in Laragon)
2. Right-click → Create new → Database
3. Name: `saudi_employee_management`
4. Charset: `utf8mb4_unicode_ci`
5. Click OK
6. Run: `php artisan migrate`

---

#### Issue: "Migration table not found"
**Cause:** Migrations not run

**Solution:**
```bash
php artisan migrate
```

If error persists:
```bash
php artisan migrate:fresh
```
**Warning:** This will delete all data!

---

### Frontend Issues

#### Issue: "Vite manifest not found"
**Cause:** Vite dev server not running

**Solution:**
```bash
npm run dev
```

Keep this terminal open while developing.

---

#### Issue: "Module not found" errors
**Cause:** Dependencies not installed

**Solution:**
```bash
# Delete node_modules
rmdir /s /q node_modules

# Delete package-lock.json
del package-lock.json

# Reinstall
npm install

# Start dev server
npm run dev
```

---

#### Issue: "React is not defined"
**Cause:** Missing React import

**Solution:**
Add to top of component file:
```javascript
import React from 'react';
```

---

#### Issue: Blank white screen
**Cause:** JavaScript error

**Solution:**
1. Open browser console (F12)
2. Check for errors
3. Common fixes:
   - Clear browser cache (Ctrl+Shift+Delete)
   - Hard reload (Ctrl+F5)
   - Check `npm run dev` is running
   - Verify API is running: http://localhost:8000/api/stats

---

### Backend Issues

#### Issue: "Class not found"
**Cause:** Autoload not updated

**Solution:**
```bash
composer dump-autoload
```

---

#### Issue: "Route not found"
**Cause:** Route cache outdated

**Solution:**
```bash
php artisan route:clear
php artisan route:cache
```

Or during development:
```bash
php artisan route:clear
```
(Don't cache routes in development)

---

#### Issue: "Storage link missing"
**Cause:** Symbolic link not created

**Solution:**
```bash
php artisan storage:link
```

Verify: Check if `public/storage` exists

---

#### Issue: "Permission denied" on storage
**Cause:** Incorrect folder permissions

**Solution (Windows):**
```bash
# Run as Administrator
icacls storage /grant Users:F /T
icacls bootstrap\cache /grant Users:F /T
```

**Solution (Linux/Mac):**
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

---

### File Upload Issues

#### Issue: "The logo must be an image"
**Cause:** Invalid file type

**Solution:**
- Only upload: JPG, PNG, GIF, SVG
- Check file extension
- Verify file is not corrupted

---

#### Issue: "The logo may not be greater than 2048 kilobytes"
**Cause:** File too large

**Solution:**
1. Resize image before upload
2. Use image compression tool
3. Or increase limit in `CompanyController.php`:
   ```php
   'logo' => 'nullable|image|max:5120', // 5MB
   ```

---

#### Issue: Uploaded logo not displaying
**Cause:** Storage link missing or wrong path

**Solution:**
1. Run: `php artisan storage:link`
2. Verify path in code: `/storage/logos/filename.jpg`
3. Check file exists in: `storage/app/public/logos/`
4. Clear browser cache

---

### Queue Issues

#### Issue: Work times not generating
**Cause:** Queue worker not running

**Solution:**
```bash
# Start queue worker
php artisan queue:work

# Keep this terminal open
```

For production, use Supervisor (see INSTALLATION.md)

---

#### Issue: "Queue connection not found"
**Cause:** Queue config missing

**Solution:**
1. Check `.env`:
   ```env
   QUEUE_CONNECTION=database
   ```
2. Clear config:
   ```bash
   php artisan config:clear
   ```
3. Verify jobs table exists:
   ```bash
   php artisan migrate
   ```

---

#### Issue: Jobs stuck in queue
**Cause:** Failed jobs or worker stopped

**Solution:**
```bash
# Check failed jobs
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all

# Restart worker
php artisan queue:restart
php artisan queue:work
```

---

### Export Issues

#### Issue: "Class 'Maatwebsite\Excel\Excel' not found"
**Cause:** Package not installed

**Solution:**
```bash
composer require maatwebsite/excel
```

---

#### Issue: "Class 'Barryvdh\DomPDF\PDF' not found"
**Cause:** Package not installed

**Solution:**
```bash
composer require barryvdh/laravel-dompdf
```

---

#### Issue: Excel export downloads empty file
**Cause:** No data or query error

**Solution:**
1. Check if data exists in database
2. Check browser console for errors
3. Check Laravel logs: `storage/logs/laravel.log`
4. Test API endpoint directly: `/api/export/employees/excel`

---

#### Issue: PDF export shows errors
**Cause:** DomPDF rendering issue

**Solution:**
1. Check blade template syntax
2. Simplify HTML (remove complex CSS)
3. Check logs: `storage/logs/laravel.log`
4. Increase memory limit in `php.ini`:
   ```ini
   memory_limit = 256M
   ```

---

### API Issues

#### Issue: "CORS policy" error
**Cause:** CORS not configured

**Solution:**
Already configured in `config/cors.php`, but if issues persist:
1. Clear config cache:
   ```bash
   php artisan config:clear
   ```
2. Restart Laravel server
3. Hard refresh browser (Ctrl+F5)

---

#### Issue: "419 Page Expired"
**Cause:** CSRF token mismatch

**Solution:**
For API routes (already configured):
- API routes in `routes/api.php` are CSRF-exempt
- If using web routes, add CSRF token

---

#### Issue: "500 Internal Server Error"
**Cause:** Various backend errors

**Solution:**
1. Enable debug mode in `.env`:
   ```env
   APP_DEBUG=true
   ```
2. Check error details in response
3. Check logs: `storage/logs/laravel.log`
4. Common causes:
   - Missing database connection
   - Syntax error in code
   - Missing dependencies

---

### Performance Issues

#### Issue: Slow page loads
**Cause:** Not optimized for production

**Solution:**
```bash
# Production optimization
composer install --optimize-autoloader --no-dev
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

#### Issue: Slow database queries
**Cause:** N+1 query problem

**Solution:**
Already handled with eager loading, but verify:
```php
// In controllers, use:
Employee::with('company', 'tasks')->get();
```

---

#### Issue: Large export files slow
**Cause:** Too much data

**Solution:**
1. Use pagination for large datasets
2. Add date range filters
3. Limit export to current view/filter
4. Use queue for large exports (future enhancement)

---

### Development Issues

#### Issue: Changes not reflecting
**Cause:** Cache not cleared

**Solution:**
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Frontend
npm run dev
# Hard refresh browser (Ctrl+F5)
```

---

#### Issue: Hot reload not working
**Cause:** Vite HMR issue

**Solution:**
1. Stop `npm run dev`
2. Delete `node_modules/.vite`
3. Restart: `npm run dev`
4. If persists, full page refresh

---

### Browser Issues

#### Issue: Styles not loading
**Cause:** TailwindCSS not compiled

**Solution:**
1. Ensure `npm run dev` is running
2. Check `tailwind.config.js` content paths
3. Verify `@tailwind` directives in `app.css`
4. Clear browser cache

---

#### Issue: Icons not showing
**Cause:** Lucide React not imported

**Solution:**
```javascript
import { IconName } from 'lucide-react';
```

Verify package installed:
```bash
npm install lucide-react
```

---

## 🔍 Debugging Tools

### Laravel Debugging

**Enable Debug Mode:**
```env
APP_DEBUG=true
```

**Check Logs:**
```bash
# View latest logs
Get-Content storage\logs\laravel.log -Tail 50

# Monitor logs in real-time
Get-Content storage\logs\laravel.log -Wait
```

**Tinker (Laravel REPL):**
```bash
php artisan tinker

# Test queries
>>> App\Models\Employee::count()
>>> App\Models\Company::with('employees')->first()
```

---

### Frontend Debugging

**Browser Console:**
- Press F12
- Check Console tab for errors
- Check Network tab for API calls

**React DevTools:**
1. Install React DevTools extension
2. Inspect component tree
3. Check props and state

---

### Database Debugging

**Check Connection:**
```bash
php artisan tinker
>>> DB::connection()->getPdo()
```

**Run Raw Query:**
```bash
php artisan tinker
>>> DB::select('SELECT * FROM employees LIMIT 5')
```

**Check Migrations:**
```bash
php artisan migrate:status
```

---

## 📞 Getting Help

### Before Asking for Help

1. **Check error message carefully**
2. **Search error in documentation**
3. **Check logs:** `storage/logs/laravel.log`
4. **Try clearing caches**
5. **Verify all services running**

### Information to Provide

When reporting issues, include:
- Error message (full text)
- Steps to reproduce
- Browser/PHP version
- Relevant log entries
- What you've already tried

### Useful Commands for Diagnostics

```bash
# System info
php -v
composer --version
npm --version

# Laravel info
php artisan --version
php artisan route:list
php artisan config:show database

# Check environment
php artisan env
php artisan about
```

---

## 🛡️ Prevention Tips

### Best Practices

1. **Always backup before major changes**
2. **Test in development first**
3. **Keep dependencies updated**
4. **Monitor logs regularly**
5. **Use version control (Git)**

### Regular Maintenance

```bash
# Weekly
composer update
npm update

# Clear old logs
del storage\logs\laravel-*.log

# Optimize database
php artisan optimize
```

---

## ✅ Health Check Checklist

Run this checklist if experiencing issues:

- [ ] Laragon is running
- [ ] MySQL service is running
- [ ] `php artisan serve` is running
- [ ] `npm run dev` is running
- [ ] `php artisan queue:work` is running
- [ ] Database exists and is accessible
- [ ] `.env` file exists and is configured
- [ ] `storage` folder has write permissions
- [ ] `vendor` folder exists (run `composer install`)
- [ ] `node_modules` folder exists (run `npm install`)
- [ ] Can access http://localhost:8000
- [ ] Can access http://localhost:8000/api/stats
- [ ] Browser console shows no errors

---

**Still having issues?** Check the documentation files or review the code comments for additional guidance.
