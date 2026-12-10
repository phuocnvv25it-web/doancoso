@echo off
title DaNang PC - Dev Server
color 0A

echo ===================================================
echo     DANANG PC - LOCAL DEVELOPMENT ENVIRONMENT
echo ===================================================
echo.

:: 1. Check if MySQL is listening on port 3306
netstat -ano | findstr :3306 >nul
if %errorlevel% neq 0 (
    echo [*] MySQL is not running. Starting MySQL server from XAMPP...
    if exist "C:\xampp\mysql\bin\mysqld.exe" (
        start "" /B "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini" --standalone
        timeout /t 3 >nul
        echo [OK] MySQL server started successfully.
    ) else (
        echo [!] Khong tim thay C:\xampp\mysql\bin\mysqld.exe. Hay mo XAMPP Control Panel va bam Start MySQL.
    )
) else (
    echo [OK] MySQL server is already running on port 3306.
)

echo.
echo [*] Starting PHP built-in web server on http://localhost:8080 ...
echo [*] Website Document Root: %~dp0public
echo [*] Nhan Ctrl + C de dung server.
echo.

:: Open default browser to the store
start http://localhost:8080

:: Run PHP built-in server
if exist "C:\xampp\php\php.exe" (
    "C:\xampp\php\php.exe" -S 127.0.0.1:8080 -t "%~dp0public" "%~dp0public\index.php"
) else (
    php -S 127.0.0.1:8080 -t "%~dp0public" "%~dp0public\index.php"
)

pause
