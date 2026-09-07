@echo off
setlocal

set "PROJECT_DIR=%~dp0"
for %%I in ("%PROJECT_DIR%..") do set "DOCS_DIR=%%~fI"

set "PHP_DIR=%DOCS_DIR%\php-8.5.7"
set "MARIADB_DIR=%DOCS_DIR%\mariadb-11.8.8"
set "MARIADB_DATA=%DOCS_DIR%\procmis-mariadb-data"

set "PHP_EXE=%PHP_DIR%\php.exe"
set "MYSQL_EXE=%MARIADB_DIR%\bin\mariadb.exe"
set "MYSQLD_EXE=%MARIADB_DIR%\bin\mariadbd.exe"

if not exist "%PHP_EXE%" (
  echo PHP was not found at "%PHP_EXE%".
  pause
  exit /b 1
)

if not exist "%MYSQLD_EXE%" (
  echo MariaDB was not found at "%MYSQLD_EXE%".
  pause
  exit /b 1
)

netstat -ano | findstr /R /C:":3306 .*LISTENING" >nul
if errorlevel 1 (
  echo Starting MariaDB on port 3306...
  start "PROCMIS MariaDB" /MIN "%MYSQLD_EXE%" --defaults-file="%MARIADB_DATA%\my.ini" --datadir="%MARIADB_DATA%" --port=3306 --console
)

echo Waiting for MariaDB...
for /L %%A in (1,1,20) do (
  "%MYSQL_EXE%" -h127.0.0.1 -P3306 -uroot -e "SELECT 1" >nul 2>nul
  if not errorlevel 1 goto db_ready
  timeout /t 1 /nobreak >nul
)

echo MariaDB did not become ready on port 3306.
pause
exit /b 1

:db_ready
echo Creating local procmis database...
"%MYSQL_EXE%" -h127.0.0.1 -P3306 -uroot -e "CREATE DATABASE IF NOT EXISTS procmis CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
if errorlevel 1 (
  echo Database creation failed.
  pause
  exit /b 1
)

echo Preparing procmis database...
"%MYSQL_EXE%" -h127.0.0.1 -P3306 -uroot procmis < "%PROJECT_DIR%database\schema.sql"
if errorlevel 1 (
  echo Database setup failed.
  pause
  exit /b 1
)

set "PHP_PORT=8000"
:find_php_port
netstat -ano | findstr /R /C:":%PHP_PORT% .*LISTENING" >nul
if not errorlevel 1 (
  set /a PHP_PORT+=1
  goto find_php_port
)

echo Starting PROCMIS at http://localhost:%PHP_PORT%/pages/index.php
start "PROCMIS PHP Server" "%PHP_EXE%" -S localhost:%PHP_PORT% -t "%PROJECT_DIR%"

echo.
echo Open http://localhost:%PHP_PORT%/pages/index.php
pause
