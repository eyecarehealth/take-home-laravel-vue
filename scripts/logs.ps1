# Exam System Logs Viewer for Windows PowerShell
# This script helps view logs from different services

param(
    [Parameter(Position=0)]
    [string]$Service
)

# Function to print colored output
function Write-Info($message) {
    Write-Host "[INFO] $message" -ForegroundColor Blue
}

function Write-Error($message) {
    Write-Host "[ERROR] $message" -ForegroundColor Red
}

function Show-Help {
    Write-Host "Exam System Logs Viewer" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Usage: .\logs.ps1 [SERVICE]" -ForegroundColor White
    Write-Host ""
    Write-Host "Services:" -ForegroundColor Yellow
    Write-Host "  backend    - Laravel Backend logs" -ForegroundColor Green
    Write-Host "  frontend   - Vue.js Frontend logs" -ForegroundColor Green
    Write-Host "  mysql      - MySQL Database logs" -ForegroundColor Green
    Write-Host "  all        - All services logs" -ForegroundColor Green
    Write-Host ""
    Write-Host "Examples:" -ForegroundColor Yellow
    Write-Host "  .\logs.ps1 backend     # Show backend logs" -ForegroundColor Gray
    Write-Host "  .\logs.ps1 frontend    # Show frontend logs" -ForegroundColor Gray
    Write-Host "  .\logs.ps1 all         # Show all logs" -ForegroundColor Gray
    Write-Host ""
}

if (-not $Service) {
    Show-Help
    Read-Host "Press Enter to continue"
    exit
}

switch ($Service.ToLower()) {
    "backend" {
        Write-Info "Showing Laravel Backend logs..."
        Set-Location backend
        docker-compose logs -f laravel-backend
        Set-Location ..
        break
    }
    "frontend" {
        Write-Info "Showing Vue.js Frontend logs..."
        Set-Location frontend
        docker-compose logs -f vue-frontend
        Set-Location ..
        break
    }
    "mysql" {
        Write-Info "Showing MySQL Database logs..."
        docker-compose logs -f mysql
        break
    }
    "all" {
        Write-Info "Showing all services logs..."
        Write-Host "Note: In PowerShell, logs will be shown sequentially" -ForegroundColor Yellow
        Write-Host "Press Ctrl+C to stop viewing logs for each service" -ForegroundColor Yellow
        
        Write-Host ""
        Write-Host "=== MySQL Logs ===" -ForegroundColor Cyan
        docker-compose logs mysql
        
        Write-Host ""
        Write-Host "=== Backend Logs ===" -ForegroundColor Cyan
        Set-Location backend
        docker-compose logs laravel-backend
        Set-Location ..
        
        Write-Host ""
        Write-Host "=== Frontend Logs ===" -ForegroundColor Cyan
        Set-Location frontend
        docker-compose logs vue-frontend
        Set-Location ..
        break
    }
    { $_ -in @("help", "-h", "--help") } {
        Show-Help
        break
    }
    default {
        Write-Error "Unknown service: $Service"
        Write-Host ""
        Show-Help
        break
    }
}

Read-Host "Press Enter to continue"