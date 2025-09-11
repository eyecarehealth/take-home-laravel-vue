@echo off
setlocal enabledelayedexpansion

:: Frontend Restart Script for Windows
:: This script restarts only the frontend with rebuild

echo 🔄 Restarting Frontend with Hot Reload improvements...

set "INFO=[INFO]"
set "SUCCESS=[SUCCESS]"
set "WARNING=[WARNING]"
set "ERROR=[ERROR]"

:: Stop frontend container
echo %INFO% Stopping frontend container...
cd frontend
docker-compose down

:: Rebuild and start frontend
echo %INFO% Rebuilding and starting Vue.js Frontend...
docker-compose up -d --build

cd ..

:: Wait for frontend to be ready
echo %INFO% Waiting for Vue.js Frontend to start...
ping 127.0.0.1 -n 6 >nul

:: Check Frontend health
curl -f http://localhost:8080 >nul 2>&1
if errorlevel 1 (
    echo %WARNING% ✗ Vue.js Frontend might still be starting...
    echo %INFO% You can check logs with: scripts\logs.bat vue-frontend
) else (
    echo %SUCCESS% ✓ Vue.js Frontend is healthy
)

echo.
echo %SUCCESS% 🎉 Frontend restart complete!
echo   • Frontend (Vue.js): http://localhost:8080
echo   • Hot reload should now work properly
echo.

pause