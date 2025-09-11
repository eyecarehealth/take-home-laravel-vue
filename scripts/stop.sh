#!/bin/bash

# Exam System Stop Script
# This script stops all containers in the correct order

set -e

echo "🛑 Stopping Exam System..."

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
BLUE='\033[0;34m'
NC='\033[0m'

print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

# Stop Frontend
print_status "Stopping Frontend..."
cd frontend
docker-compose down
cd ..

# Stop Backend
print_status "Stopping Backend..."
cd backend
docker-compose down
cd ..

# Stop shared services
print_status "Stopping shared services..."
docker-compose down

# Optional: Remove network (uncomment if you want to clean up completely)
# print_status "Removing network..."
# docker network rm exam-network 2>/dev/null || true

print_success "🎉 All services stopped successfully!"
echo ""
echo -e "${BLUE}To restart the system, run:${NC} ./scripts/setup.sh"