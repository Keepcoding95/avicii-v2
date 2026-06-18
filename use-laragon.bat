@echo off
REM Open a CMD window with Laragon PHP 8.3 first in PATH (not XAMPP)
set "LARAGON_PHP_BIN=D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64"
if not exist "%LARAGON_PHP_BIN%\php.exe" (
    echo Laragon PHP 8.3 not found at %LARAGON_PHP_BIN%
    exit /b 1
)
set "PATH=%LARAGON_PHP_BIN%;%PATH:D:\XAMPP\php;=;%"
echo Using Laragon PHP:
"%LARAGON_PHP_BIN%\php.exe" -v
echo.
echo You can now run: php artisan serve
cmd /k "cd /d %~dp0"
