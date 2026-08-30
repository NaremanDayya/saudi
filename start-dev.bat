@echo off
echo ========================================
echo Starting Development Servers
echo ========================================
echo.
echo This will open 2 terminal windows:
echo 1. Laravel Server (port 8000)
echo 2. Queue Worker
echo.
echo Press any key to continue...
pause > nul

start "Laravel Server" cmd /k "php artisan serve"
timeout /t 2 > nul

start "Queue Worker" cmd /k "php artisan queue:work"

echo.
echo All servers started!
echo Open http://localhost:8000 in your browser
echo.
