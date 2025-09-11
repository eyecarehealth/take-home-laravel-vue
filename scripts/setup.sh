#!/bin/bash

# Exam System Setup Script
# This script sets up the entire containerized environment

set -e

echo "🏥 Setting up Exam System Environment..."

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if Docker is running
if ! docker info > /dev/null 2>&1; then
    print_error "Docker is not running. Please start Docker and try again."
    exit 1
fi

# Create external network
print_status "Creating exam-network..."
docker network create exam-network 2>/dev/null || print_warning "Network exam-network already exists"

# Setup shared services (Database)
print_status "Starting shared services (MySQL + PhpMyAdmin)..."
docker-compose up -d

# Wait for MySQL to be ready
print_status "Waiting for MySQL to be ready..."
until docker exec exam_system_mysql mysqladmin ping -h"localhost" --silent; do
    printf '.'
    sleep 2
done
print_success "MySQL is ready!"

# Setup Backend
print_status "Setting up Laravel Backend..."
cd backend

# Install PHP dependencies if not present
if [ ! -d "vendor" ]; then
    print_status "Installing Composer dependencies..."
    docker run --rm -v "$(pwd):/app" composer install --optimize-autoloader --no-dev
fi

# Build and start backend
print_status "Starting Laravel Backend..."
docker-compose up -d
cd ..

# Setup Frontend
print_status "Setting up Vue.js Frontend..."
cd frontend

# Install Node dependencies if not present
if [ ! -d "node_modules" ]; then
    print_status "Installing NPM dependencies..."
    docker run --rm -v "$(pwd):/app" -w /app node:18-alpine npm install
fi

# Build and start frontend
print_status "Starting Vue.js Frontend..."
docker-compose up -d
cd ..

# Health checks
print_status "Performing health checks..."

# Check MySQL
if docker exec exam_system_mysql mysqladmin ping -h"localhost" --silent; then
    print_success "✓ MySQL is healthy"
else
    print_error "✗ MySQL health check failed"
fi

# Check Backend (wait a bit for it to start)
sleep 10
if curl -f http://localhost:8000 >/dev/null 2>&1; then
    print_success "✓ Laravel Backend is healthy"
else
    print_warning "✗ Laravel Backend might still be starting..."
fi

# Check Frontend (wait a bit for it to start)
sleep 5
if curl -f http://localhost:8080 >/dev/null 2>&1; then
    print_success "✓ Vue.js Frontend is healthy"
else
    print_warning "✗ Vue.js Frontend might still be starting..."
fi

echo ""
print_success "🎉 Exam System setup complete!"
echo ""
echo -e "${BLUE}Access your applications:${NC}"
echo -e "  • Frontend (Vue.js):    ${GREEN}http://localhost:8080${NC}"
echo -e "  • Backend API (Laravel): ${GREEN}http://localhost:8000${NC}"
echo -e "  • Database Admin:        ${GREEN}http://localhost:8081${NC}"
echo ""
echo -e "${BLUE}Useful commands:${NC}"
echo -e "  • View logs:    docker-compose logs -f"
echo -e "  • Stop all:     ./scripts/stop.sh"
echo -e "  • Run tests:    ./scripts/test.sh"
echo ""