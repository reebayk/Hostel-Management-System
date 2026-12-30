@echo off
:: Check for Administrator rights (Service stop karne ke liye zaroori hai)
net session >nul 2>&1
if %errorLevel% == 0 (
    echo Administrative permissions confirmed.
) else (
    echo Error: Please right-click this file and select "Run as Administrator".
    pause
    exit /b
)

title Hostel Management System Stopper

echo --------------------------------------------------
echo Stopping Hostel Management System...
echo --------------------------------------------------

:: 1. Stop Laravel and Node (Vite) processes
echo Stopping PHP and Node processes...
taskkill /F /IM php.exe /T >nul 2>&1
taskkill /F /IM node.exe /T >nul 2>&1

:: 2. Stop SQL Server Service
echo Stopping SQL Server Service...
net stop MSSQLSERVER

echo.
echo --------------------------------------------------
echo Sab kuch successfully stop ho gaya hai!
echo --------------------------------------------------
pause