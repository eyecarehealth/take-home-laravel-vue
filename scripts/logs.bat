@echo off
setlocal enabledelayedexpansion

:: Exam System Logs Viewer for Windows
:: This script helps view logs from different services

if "%1"=="" (
    goto show_help
)

set SERVICE=%1

if "%SERVICE%"=="backend" (
    echo [INFO] Showing Laravel Backend logs...
    cd backend
    docker-compose logs -f laravel-backend
    goto end
)

if "%SERVICE%"=="frontend" (
    echo [INFO] Showing Vue.js Frontend logs...
    cd frontend
    docker-compose logs -f vue-frontend
    goto end
)

if "%SERVICE%"=="mysql" (
    echo [INFO] Showing MySQL Database logs...
    docker-compose logs -f mysql
    goto end
)

if "%SERVICE%"=="all" (
    echo [INFO] Showing all services logs...
    echo Note: In Windows, logs will be shown sequentially
    echo Press Ctrl+C to stop viewing logs for each service
    
    echo.
    echo === MySQL Logs ===
    docker-compose logs mysql
    
    echo.
    echo === Backend Logs ===
    cd backend
    docker-compose logs laravel-backend
    cd ..
    
    echo.
    echo === Frontend Logs ===
    cd frontend
    docker-compose logs vue-frontend
    cd ..
    
    goto end
)

if "%SERVICE%"=="help" goto show_help
if "%SERVICE%"=="-h" goto show_help
if "%SERVICE%"=="--help" goto show_help

echo [ERROR] Unknown service: %SERVICE%
echo.
goto show_help

:show_help
echo Exam System Logs Viewer
echo.
echo Usage: %0 [SERVICE]
echo.
echo Services:
echo   backend    - Laravel Backend logs
echo   frontend   - Vue.js Frontend logs
echo   mysql      - MySQL Database logs
echo   all        - All services logs
echo.
echo Examples:
echo   %0 backend     # Show backend logs
echo   %0 frontend    # Show frontend logs
echo   %0 all         # Show all logs
echo.
goto end

:end
pause