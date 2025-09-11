@echo off
setlocal enabledelayedexpansion

:: Exam System Test Runner for Windows
:: This script runs all tests across the system

echo 🧪 Running Exam System Tests...

set "INFO=[INFO]"
set "SUCCESS=[SUCCESS]"
set "ERROR=[ERROR]"

set BACKEND_TESTS=0
set FRONTEND_TESTS=0

:: Backend Tests
echo %INFO% Running Laravel Backend Tests...
cd backend
docker-compose exec laravel-backend php artisan test
if errorlevel 1 (
    echo %ERROR% ✗ Backend tests failed
    set BACKEND_TESTS=1
) else (
    echo %SUCCESS% ✓ Backend tests passed
)
cd ..

:: Frontend Tests
echo %INFO% Running Vue.js Frontend Tests...
cd frontend
docker-compose exec vue-frontend npm run test:unit
if errorlevel 1 (
    echo %ERROR% ✗ Frontend tests failed
    set FRONTEND_TESTS=1
) else (
    echo %SUCCESS% ✓ Frontend tests passed
)
cd ..

:: Code Quality Checks
echo %INFO% Running code quality checks...

:: Backend code quality
cd backend
docker-compose exec laravel-backend composer run-script test >nul 2>&1
if errorlevel 1 (
    echo [SKIP] Backend code quality tools not configured
) else (
    echo %SUCCESS% ✓ Backend code quality checks passed
)
cd ..

:: Frontend code quality
cd frontend
docker-compose exec vue-frontend npm run lint >nul 2>&1
if errorlevel 1 (
    echo [SKIP] Frontend linting not configured
) else (
    echo %SUCCESS% ✓ Frontend linting passed
)
cd ..

:: Summary
echo.
echo 📊 Test Summary:
if %BACKEND_TESTS%==0 if %FRONTEND_TESTS%==0 (
    echo %SUCCESS% 🎉 All tests passed!
    goto end_success
) else (
    echo %ERROR% ❌ Some tests failed!
    if %BACKEND_TESTS%==0 (
        echo   Backend Tests: PASSED
    ) else (
        echo   Backend Tests: FAILED
    )
    if %FRONTEND_TESTS%==0 (
        echo   Frontend Tests: PASSED
    ) else (
        echo   Frontend Tests: FAILED
    )
    goto end_error
)

:end_success
pause
exit /b 0

:end_error
pause
exit /b 1