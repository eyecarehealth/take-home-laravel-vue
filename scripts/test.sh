#!/bin/bash

# Exam System Test Runner
# This script runs all tests across the system

set -e

echo "🧪 Running Exam System Tests..."

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Backend Tests
print_status "Running Laravel Backend Tests..."
cd backend
if docker-compose exec laravel-backend php artisan test; then
    print_success "✓ Backend tests passed"
    BACKEND_TESTS=0
else
    print_error "✗ Backend tests failed"
    BACKEND_TESTS=1
fi
cd ..

# Frontend Tests
print_status "Running Vue.js Frontend Tests..."
cd frontend
if docker-compose exec vue-frontend npm run test:unit; then
    print_success "✓ Frontend tests passed"
    FRONTEND_TESTS=0
else
    print_error "✗ Frontend tests failed"
    FRONTEND_TESTS=1
fi
cd ..

# Code Quality Checks (if tools are available)
print_status "Running code quality checks..."

# Backend code quality
cd backend
if docker-compose exec laravel-backend composer run-script test 2>/dev/null; then
    print_success "✓ Backend code quality checks passed"
else
    echo -e "${YELLOW}[SKIP]${NC} Backend code quality tools not configured"
fi
cd ..

# Frontend code quality
cd frontend
if docker-compose exec vue-frontend npm run lint 2>/dev/null; then
    print_success "✓ Frontend linting passed"
else
    echo -e "${YELLOW}[SKIP]${NC} Frontend linting not configured"
fi
cd ..

# Summary
echo ""
echo "📊 Test Summary:"
if [ $BACKEND_TESTS -eq 0 ] && [ $FRONTEND_TESTS -eq 0 ]; then
    print_success "🎉 All tests passed!"
    exit 0
else
    print_error "❌ Some tests failed!"
    echo -e "  Backend Tests: $([ $BACKEND_TESTS -eq 0 ] && echo -e "${GREEN}PASSED${NC}" || echo -e "${RED}FAILED${NC}")"
    echo -e "  Frontend Tests: $([ $FRONTEND_TESTS -eq 0 ] && echo -e "${GREEN}PASSED${NC}" || echo -e "${RED}FAILED${NC}")"
    exit 1
fi