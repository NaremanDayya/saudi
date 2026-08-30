@echo off
echo ========================================
echo Employee & Task Management System Setup
echo ========================================
echo.

echo [1/7] Installing Composer dependencies...
call composer install
if %errorlevel% neq 0 (
    echo ERROR: Composer install failed!
    pause
    exit /b 1
)
echo.

echo [2/7] Installing NPM dependencies...
call npm install
if %errorlevel% neq 0 (
    echo ERROR: NPM install failed!
    pause
    exit /b 1
)
echo.

echo [3/7] Copying environment file...
if not exist .env (
    copy .env.example .env
    echo .env file created
) else (
    echo .env file already exists
)
echo.

echo [4/7] Generating application key...
call php artisan key:generate
echo.

echo [5/7] Creating storage directories...
if not exist "storage\app\public\logos" mkdir storage\app\public\logos
if not exist "storage\framework\cache" mkdir storage\framework\cache
if not exist "storage\framework\sessions" mkdir storage\framework\sessions
if not exist "storage\framework\views" mkdir storage\framework\views
if not exist "storage\logs" mkdir storage\logs
echo Storage directories created
echo.

echo [6/7] Creating storage link...
call php artisan storage:link
echo.

echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo NEXT STEPS:
echo.
echo 1. Update .env file with your database credentials
echo 2. Create database: saudi_employee_management
echo 3. Run migrations: php artisan migrate
echo 4. Start servers:
echo    - Terminal 1: php artisan serve
echo    - Terminal 2: npm run dev
echo    - Terminal 3: php artisan queue:work
echo.
echo Then open: http://localhost:8000
echo.
pause
