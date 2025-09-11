@echo off
setlocal enabledelayedexpansion

:: Exam System Setup Script for Windows
:: This script sets up the entire containerized environment

echo 🏥 Setting up Exam System Environment...

:: Colors are limited in Windows CMD, using simple output
set "INFO=[INFO]"
set "SUCCESS=[SUCCESS]"
set "WARNING=[WARNING]"
set "ERROR=[ERROR]"

:: Check if Docker is running
echo %INFO% Checking if Docker is running...
docker info >nul 2>&1
if errorlevel 1 (
    echo %ERROR% Docker is not running. Please start Docker Desktop and try again.
    pause
    exit /b 1
)

:: Create external network
echo %INFO% Creating exam-network...
docker network create exam-network >nul 2>&1
if errorlevel 1 (
    echo %WARNING% Network exam-network already exists
) else (
    echo %SUCCESS% Network created successfully
)

:: Setup shared services (Database)
echo %INFO% Starting shared services (MySQL + PhpMyAdmin)...
docker-compose up -d

:: Wait for MySQL to be ready
echo %INFO% Waiting for MySQL to be ready...
:wait_mysql
docker exec exam_system_mysql mysqladmin ping -h"localhost" --silent >nul 2>&1
if errorlevel 1 (
    echo .
    ping 127.0.0.1 -n 3 >nul
    goto wait_mysql
)
echo %SUCCESS% MySQL is ready!

:: Setup Backend
echo %INFO% Setting up Laravel Backend...
cd backend

:: Install PHP dependencies if not present
if not exist "vendor" (
    echo %INFO% Installing Composer dependencies...
    docker run --rm -v "%cd%:/app" composer install --optimize-autoloader --no-dev
)

:: Build and start backend
echo %INFO% Starting Laravel Backend...
docker-compose up -d
cd ..

:: Setup Frontend
echo %INFO% Setting up Vue.js Frontend...
cd frontend

:: Install Node dependencies if not present
if not exist "node_modules" (
    echo %INFO% Installing NPM dependencies...
    docker run --rm -v "%cd%:/app" -w /app node:18-alpine npm install --legacy-peer-deps
)

:: Build and start frontend
echo %INFO% Starting Vue.js Frontend...
docker-compose up -d
cd ..

:: Health checks
echo %INFO% Performing health checks...

:: Check MySQL
docker exec exam_system_mysql mysqladmin ping -h"localhost" --silent >nul 2>&1
if errorlevel 1 (
    echo %ERROR% ✗ MySQL health check failed
) else (
    echo %SUCCESS% ✓ MySQL is healthy
)

:: Check Backend (wait a bit for it to start)
echo %INFO% Waiting for Laravel Backend to start...
ping 127.0.0.1 -n 11 >nul
curl -f http://localhost:8000 >nul 2>&1
if errorlevel 1 (
    echo %WARNING% ✗ Laravel Backend might still be starting...
) else (
    echo %SUCCESS% ✓ Laravel Backend is healthy
)

:: Check Frontend (wait a bit for it to start)
echo %INFO% Waiting for Vue.js Frontend to start...
ping 127.0.0.1 -n 6 >nul
curl -f http://localhost:8080 >nul 2>&1
if errorlevel 1 (
    echo %WARNING% ✗ Vue.js Frontend might still be starting...
) else (
    echo %SUCCESS% ✓ Vue.js Frontend is healthy
)

echo.
echo %SUCCESS% 🎉 Exam System setup complete!
echo.
echo Access your applications:
echo   • Frontend (Vue.js):    http://localhost:8080
echo   • Backend API (Laravel): http://localhost:8000
echo   • Database Admin:        http://localhost:8081
echo.
echo Useful commands:
echo   • View logs:    scripts\logs.bat [service]
echo   • Stop all:     scripts\stop.bat
echo   • Run tests:    scripts\test.bat
echo.

pause