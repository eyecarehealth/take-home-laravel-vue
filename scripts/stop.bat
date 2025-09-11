@echo off
setlocal enabledelayedexpansion

:: Exam System Stop Script for Windows
:: This script stops all containers in the correct order

echo 🛑 Stopping Exam System...

set "INFO=[INFO]"
set "SUCCESS=[SUCCESS]"

:: Stop Frontend
echo %INFO% Stopping Frontend...
cd frontend
docker-compose down
cd ..

:: Stop Backend
echo %INFO% Stopping Backend...
cd backend
docker-compose down
cd ..

:: Stop shared services
echo %INFO% Stopping shared services...
docker-compose down

:: Optional: Remove network (uncomment if you want to clean up completely)
:: echo %INFO% Removing network...
:: docker network rm exam-network >nul 2>&1

echo %SUCCESS% 🎉 All services stopped successfully!
echo.
echo To restart the system, run: scripts\setup.bat
echo.

pause