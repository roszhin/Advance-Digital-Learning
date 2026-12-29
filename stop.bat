@echo off
setlocal
echo ===================================================
echo   Stopping Advanced Digital Learning Analytics
echo ===================================================
echo.

echo Stopping Apache...
taskkill /F /IM httpd.exe > NUL 2>&1

echo Stopping MySQL...
:: Attempt graceful shutdown first
"C:\xampp\mysql\bin\mysqladmin.exe" -u root shutdown > NUL 2>&1
:: Force kill if it's still lingering
taskkill /F /IM mysqld.exe > NUL 2>&1

echo.
echo Services stopped successfully.
timeout /t 2 /nobreak > NUL
exit
