#!/bin/bash

# Exam System Logs Viewer
# This script helps view logs from different services

# Colors for output
BLUE='\033[0;34m'
GREEN='\033[0;32m'
NC='\033[0m'

print_help() {
    echo -e "${BLUE}Exam System Logs Viewer${NC}"
    echo ""
    echo "Usage: $0 [SERVICE]"
    echo ""
    echo "Services:"
    echo -e "  ${GREEN}backend${NC}    - Laravel Backend logs"
    echo -e "  ${GREEN}frontend${NC}   - Vue.js Frontend logs"  
    echo -e "  ${GREEN}mysql${NC}      - MySQL Database logs"
    echo -e "  ${GREEN}all${NC}        - All services logs"
    echo ""
    echo "Examples:"
    echo "  $0 backend     # Show backend logs"
    echo "  $0 frontend    # Show frontend logs"
    echo "  $0 all         # Show all logs"
    echo ""
}

if [ $# -eq 0 ]; then
    print_help
    exit 1
fi

SERVICE=$1

case $SERVICE in
    "backend")
        echo -e "${BLUE}[INFO]${NC} Showing Laravel Backend logs..."
        cd backend && docker-compose logs -f laravel-backend
        ;;
    "frontend")
        echo -e "${BLUE}[INFO]${NC} Showing Vue.js Frontend logs..."
        cd frontend && docker-compose logs -f vue-frontend
        ;;
    "mysql")
        echo -e "${BLUE}[INFO]${NC} Showing MySQL Database logs..."
        docker-compose logs -f mysql
        ;;
    "all")
        echo -e "${BLUE}[INFO]${NC} Showing all services logs..."
        # Run all logs in parallel
        (cd backend && docker-compose logs -f laravel-backend) &
        (cd frontend && docker-compose logs -f vue-frontend) &
        docker-compose logs -f mysql &
        docker-compose logs -f phpmyadmin &
        wait
        ;;
    "help"|"-h"|"--help")
        print_help
        ;;
    *)
        echo -e "${RED}[ERROR]${NC} Unknown service: $SERVICE"
        echo ""
        print_help
        exit 1
        ;;
esac