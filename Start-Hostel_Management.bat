@echo off
:: Check for Administrator rights
net session >nul 2>&1
if %errorLevel% == 0 (
    echo Administrative permissions confirmed.
) else (
    echo Error: Please right-click this file and select "Run as Administrator".
    pause
    exit /b
)

title Hostel Management System Full Starter

:: 1. Start SQL Server Service
echo Starting SQL Server...
net start MSSQLSERVER

:: 2. Change to your project directory
cd /d D:\Akmal\BSCS\DBMS\Hostel-Management-System

:: 3. Start Laravel Backend
echo Starting Laravel Backend...
start cmd /k "php artisan serve"

:: 4. Start Frontend Assets
echo Starting Frontend Assets...
start cmd /k "npm run dev"

echo.
echo --------------------------------------------------
echo Sab kuch start ho raha hai!
echo Access the app at: http://127.0.0.1:8000
echo --------------------------------------------------
pause