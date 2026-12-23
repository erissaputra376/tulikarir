@echo off
cd /d "%~dp0"
set PHP=php
where php >nul 2>nul || set PHP=C:\xampp\php\php.exe
"%PHP%" -v
"%PHP%" artisan view:clear
echo Buka http://127.0.0.1:8000  (tekan Ctrl+C untuk berhenti)
"%PHP%" artisan serve
pause
