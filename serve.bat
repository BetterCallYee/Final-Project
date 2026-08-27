@echo off
REM ============================================================
REM  Parking App - Laravel dev server launcher
REM  Uses the portable PHP bundled in ..\php-win
REM  NOTE: Run from Windows (double-click or cmd). Requires MySQL
REM  running at 127.0.0.1:3306 with the parking_db imported.
REM ============================================================
setlocal
cd /d "%~dp0"

REM --- locate portable PHP (absolute, so it works from any cwd) ---
set "PHPBIN=C:\Users\rifz7\.openclaw\workspace\php-win\php.exe"

if not exist "%PHPBIN%" (
  echo [ERROR] PHP not found at %PHPBIN%
  echo Make sure the php-win folder is inside C:\Users\rifz7\.openclaw\workspace\
  pause
  exit /b 1
)

echo [1/3] PHP check...
"%PHPBIN%" -v
if errorlevel 1 (
  echo [ERROR] PHP failed to start. You likely need the Microsoft Visual C++
  echo Redistributable x64: https://aka.ms/vs/17/release/vc_redist.x64.exe
  pause
  exit /b 1
)

echo [2/3] Checking DB extensions...
"%PHPBIN%" -m | findstr /i "pdo_mysql mbstring openssl"
if errorlevel 1 (
  echo [ERROR] Required PHP extensions missing. Check php-win\php.ini
  pause
  exit /b 1
)

echo [3/3] Starting Laravel dev server...
echo.
echo Open:  http://127.0.0.1:8000
echo Press Ctrl+C to stop.
echo.
"%PHPBIN%" artisan serve --host=127.0.0.1 --port=8000

pause
