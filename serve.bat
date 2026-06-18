@echo off
setlocal
set "LARAGON_PHP=D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe"
if not exist "%LARAGON_PHP%" (
    echo [error] Laragon PHP 8.3 not found. Check D:\laragon\bin\php\
    exit /b 1
)
cd /d "%~dp0"
echo Starting Laravel with Laragon PHP 8.3...
"%LARAGON_PHP%" artisan serve %*
