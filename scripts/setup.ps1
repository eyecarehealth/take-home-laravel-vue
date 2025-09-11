# Exam System Setup Script for Windows PowerShell
# This script sets up the entire containerized environment

Write-Host "🏥 Setting up Exam System Environment..." -ForegroundColor Cyan

# Function to print colored output
function Write-Info($message) {
    Write-Host "[INFO] $message" -ForegroundColor Blue
}

function Write-Success($message) {
    Write-Host "[SUCCESS] $message" -ForegroundColor Green
}

function Write-Warning($message) {
    Write-Host "[WARNING] $message" -ForegroundColor Yellow
}

function Write-Error($message) {
    Write-Host "[ERROR] $message" -ForegroundColor Red
}

# Check if Docker is running
Write-Info "Checking if Docker is running..."
try {
    docker info | Out-Null
    Write-Success "Docker is running"
} catch {
    Write-Error "Docker is not running. Please start Docker Desktop and try again."
    Read-Host "Press Enter to exit"
    exit 1
}

# Create external network
Write-Info "Creating exam-network..."
try {
    docker network create exam-network 2>$null | Out-Null
    Write-Success "Network created successfully"
} catch {
    Write-Warning "Network exam-network already exists"
}

# Setup shared services (Database)
Write-Info "Starting shared services (MySQL + PhpMyAdmin)..."
docker-compose up -d

# Wait for MySQL to be ready
Write-Info "Waiting for MySQL to be ready..."
do {
    Write-Host "." -NoNewline
    Start-Sleep -Seconds 2
    $mysqlReady = docker exec exam_system_mysql mysqladmin ping -h"localhost" --silent 2>$null
} while ($LASTEXITCODE -ne 0)

Write-Host ""
Write-Success "MySQL is ready!"

# Setup Backend
Write-Info "Setting up Laravel Backend..."
Set-Location backend

# Install PHP dependencies if not present
if (!(Test-Path "vendor")) {
    Write-Info "Installing Composer dependencies..."
    docker run --rm -v "${PWD}:/app" composer install --optimize-autoloader --no-dev
}

# Build and start backend
Write-Info "Starting Laravel Backend..."
docker-compose up -d
Set-Location ..

# Setup Frontend
Write-Info "Setting up Vue.js Frontend..."
Set-Location frontend

# Install Node dependencies if not present
if (!(Test-Path "node_modules")) {
    Write-Info "Installing NPM dependencies..."
    docker run --rm -v "${PWD}:/app" -w /app node:18-alpine npm install
}

# Build and start frontend
Write-Info "Starting Vue.js Frontend..."
docker-compose up -d
Set-Location ..

# Health checks
Write-Info "Performing health checks..."

# Check MySQL
try {
    docker exec exam_system_mysql mysqladmin ping -h"localhost" --silent | Out-Null
    Write-Success "✓ MySQL is healthy"
} catch {
    Write-Error "✗ MySQL health check failed"
}

# Check Backend (wait a bit for it to start)
Write-Info "Waiting for Laravel Backend to start..."
Start-Sleep -Seconds 10
try {
    $response = Invoke-WebRequest -Uri "http://localhost:8000" -UseBasicParsing -TimeoutSec 5
    Write-Success "✓ Laravel Backend is healthy"
} catch {
    Write-Warning "✗ Laravel Backend might still be starting..."
}

# Check Frontend (wait a bit for it to start)
Write-Info "Waiting for Vue.js Frontend to start..."
Start-Sleep -Seconds 5
try {
    $response = Invoke-WebRequest -Uri "http://localhost:8080" -UseBasicParsing -TimeoutSec 5
    Write-Success "✓ Vue.js Frontend is healthy"
} catch {
    Write-Warning "✗ Vue.js Frontend might still be starting..."
}

Write-Host ""
Write-Success "🎉 Exam System setup complete!"
Write-Host ""
Write-Host "Access your applications:" -ForegroundColor Cyan
Write-Host "  • Frontend (Vue.js):    http://localhost:8080" -ForegroundColor Green
Write-Host "  • Backend API (Laravel): http://localhost:8000" -ForegroundColor Green
Write-Host "  • Database Admin:        http://localhost:8081" -ForegroundColor Green
Write-Host ""
Write-Host "Useful commands:" -ForegroundColor Cyan
Write-Host "  • View logs:    scripts\logs.ps1 [service]" -ForegroundColor Yellow
Write-Host "  • Stop all:     scripts\stop.ps1" -ForegroundColor Yellow
Write-Host "  • Run tests:    scripts\test.ps1" -ForegroundColor Yellow
Write-Host ""

Read-Host "Press Enter to continue"