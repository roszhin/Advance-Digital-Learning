@echo off
setlocal
echo ===================================================
echo   Advanced Digital Learning Effectiveness Analytics
echo ===================================================
echo.
echo Checking Apache...

:: Check if Apache is running
tasklist /FI "IMAGENAME eq httpd.exe" 2>NUL | find /I /N "httpd.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo Apache is already running.
) else (
    echo Starting Apache...
    start "" /B /D "C:\xampp\apache\bin" "httpd.exe"
    :: Wait a few seconds to let it initialize
    timeout /t 3 /nobreak > NUL
    tasklist /FI "IMAGENAME eq httpd.exe" 2>NUL | find /I /N "httpd.exe">NUL
    if "%ERRORLEVEL%" NEQ "0" (
        echo [ERROR] Apache could not be started. Please check XAMPP or port 80/443.
        pause
        exit /b 1
    )
)

echo.
echo Checking MySQL...

:: Check if MySQL is running
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo MySQL is already running.
) else (
    echo Starting MySQL...
    start "" /B /D "C:\xampp\mysql\bin" "mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini" --standalone
    :: Wait a few seconds to let it initialize
    timeout /t 3 /nobreak > NUL
    tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
    if "%ERRORLEVEL%" NEQ "0" (
        echo [ERROR] MySQL could not be started. Please check XAMPP or the MySQL port.
        pause
        exit /b 1
    )
)

echo.
echo Opening project...
start "" "http://localhost/Advanced-Digital-Learning/"
echo Done.
exit
