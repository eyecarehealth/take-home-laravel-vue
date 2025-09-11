# Exam System Stop Script for Windows PowerShell
# This script stops all containers in the correct order

Write-Host "🛑 Stopping Exam System..." -ForegroundColor Red

# Function to print colored output
function Write-Info($message) {
    Write-Host "[INFO] $message" -ForegroundColor Blue
}

function Write-Success($message) {
    Write-Host "[SUCCESS] $message" -ForegroundColor Green
}

# Stop Frontend
Write-Info "Stopping Frontend..."
Set-Location frontend
docker-compose down
Set-Location ..

# Stop Backend
Write-Info "Stopping Backend..."
Set-Location backend
docker-compose down
Set-Location ..

# Stop shared services
Write-Info "Stopping shared services..."
docker-compose down

# Optional: Remove network (uncomment if you want to clean up completely)
# Write-Info "Removing network..."
# docker network rm exam-network 2>$null

Write-Success "🎉 All services stopped successfully!"
Write-Host ""
Write-Host "To restart the system, run: .\scripts\setup.ps1" -ForegroundColor Cyan
Write-Host ""

Read-Host "Press Enter to continue"