@echo off
echo ========================================
echo Employee & Task Management System Setup
echo ========================================
echo.

echo Step 1: Installing Composer Dependencies...
call composer install
echo.

echo Step 2: Creating Storage Link...
call php artisan storage:link
echo.

echo Step 3: Publishing Vendor Assets...
call php artisan vendor:publish --provider="Yajra\DataTables\DataTablesServiceProvider" --force
call php artisan vendor:publish --provider="Maatwebsite\Excel\ExcelServiceProvider" --tag=config --force
call php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider" --force
echo.

echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo IMPORTANT: Before running migrations:
echo 1. Update your .env file with database credentials
echo 2. Create the 'newalaa' database in MySQL
echo 3. Run: php artisan migrate
echo 4. (Optional) Run: php artisan db:seed --class=DemoDataSeeder
echo 5. Start server: php artisan serve
echo.
echo See QUICKSTART.md for detailed instructions
echo ========================================
pause
