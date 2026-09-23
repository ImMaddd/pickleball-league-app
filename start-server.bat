@echo off
title Pickleball League Hub - Laravel Dev Server
echo ===================================================
echo Starting Pickleball League Hub on http://localhost:8000
echo Using PHP 8.3 (Laravel 11 required PHP >= 8.2)
echo ===================================================

cd /d "%~dp0"
"C:\Users\berda\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe" artisan serve --port=8000

pause
