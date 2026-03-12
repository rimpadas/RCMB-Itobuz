#!/bin/zsh

# ========================================
# WordPress Dev DB sync Script 
# ========================================

set -e  # Exit on any error

# Source zsh configuration for Docker PATH
if [ -f "$HOME/.zshrc" ]; then
    source "$HOME/.zshrc"
fi

# ========================================
# CONFIGURATION - Edit these variables
# ========================================

# Local paths (Change these according to your local setup)

DEFAULT_LOCAL_PATH="/Volumes/shared-code/rcmb.in/rcmb"

# Local project path - can be passed as parameter or prompt user
if [ -z "$1" ]; then
    echo -e "${BLUE}Default local path: ${GREEN}$DEFAULT_LOCAL_PATH${NC}"
    echo -n "Do you want to use this path? (y/n): "
    read -r REPLY
    echo
    
    if [[ $REPLY =~ ^[Yy]$ ]]; then
        LOCAL_PROJECT_PATH="$DEFAULT_LOCAL_PATH"
    else
        echo -e "${BLUE}Please enter your local WordPress project path:${NC}"
        echo -n "Local Path: "
        read -r LOCAL_PROJECT_PATH
        
        # Trim whitespace
        LOCAL_PROJECT_PATH=$(echo "$LOCAL_PROJECT_PATH" | xargs)
        
        # Check if path was provided
        if [ -z "$LOCAL_PROJECT_PATH" ]; then
            print_error "No path provided. Using default path."
            LOCAL_PROJECT_PATH="$DEFAULT_LOCAL_PATH"
        fi
    fi
else
    LOCAL_PROJECT_PATH="$1"
fi




DOCKER_COMPOSE_PATH="$(dirname "$LOCAL_PROJECT_PATH")"
LOCAL_DEV_PROJECT_PATH="/Volumes/shared-code/rcmb.in/rcmb-dev"


# Remote configuration
# HOST_NAME="itobuz"
# HOST_IP="192.168.68.126"
PROJECT_NAME="rcmb"
PROJECT_DEV_USER="rcmb-dev"


# Docker container name (from docker-compose.yml)
DOCKER_CONTAINER="apache"

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# ========================================
# FUNCTIONS
# ========================================

print_step() {
    echo -e "${GREEN}==>${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}WARNING:${NC} $1"
}

print_error() {
    echo -e "${RED}ERROR:${NC} $1"
}


export_database() {
    print_step "Exporting local database..."
    
    cd "$DOCKER_COMPOSE_PATH"
    
    # Export database from Docker container
    docker compose exec -T $DOCKER_CONTAINER bash -c "cd /var/www/html/$PROJECT_NAME && wp db export db.sql --allow-root"
    cd "$LOCAL_PROJECT_PATH"
    
    if [ ! -f "$LOCAL_PROJECT_PATH/db.sql" ]; then
        print_error "Database export failed. db.sql not found."
        exit 1
    fi
    
    print_step "Database exported successfully ✓"
}

sync_database() {
    cd "$DOCKER_COMPOSE_PATH"

    print_step "Syncing database to dev user..."
    # rsync -av --progress "$LOCAL_PROJECT_PATH/db.sql" ./db.sql
    docker cp "$LOCAL_PROJECT_PATH/db.sql" \
    $(docker compose ps -q $DOCKER_CONTAINER):/var/www/html/$PROJECT_DEV_USER/db.sql
    
    print_step "Database synced successfully ✓"

}


import_and_update_database() {
    cd "$DOCKER_COMPOSE_PATH"

    print_step "Importing database inside Apache container..."

    docker compose exec -T apache bash -c "
        cd "/var/www/html/$PROJECT_DEV_USER"

        echo 'Importing database...'
        wp db import db.sql --allow-root

        echo 'Running search-replace...'

        wp search-replace 'http://192.168.68.126:8099/rcmb-rimpa' 'http://192.168.68.126:8099/rcmb-dev' --allow-root
        wp search-replace 'http://192.168.68.126:8099/rcmb-sujata' 'http://192.168.68.126:8099/rcmb-dev' --allow-root

        echo 'Database import and update completed!'
    "

    print_step "Database imported and URLs updated successfully ✓"

    echo $(pwd)
}

cleanup() {
    print_step "Cleaning up local files..."
    
    if [ -f "$LOCAL_PROJECT_PATH/db.sql" ]; then
        rm -f "$LOCAL_PROJECT_PATH/db.sql"
        print_step "Removed local db.sql ✓"
    fi
    if [ -f "$LOCAL_DEV_PROJECT_PATH/db.sql" ]; then
        rm -f "$LOCAL_DEV_PROJECT_PATH/db.sql"
        print_step "Removed local dev db.sql ✓"
    fi
}

main() {
    echo ""
    echo "=========================================="
    echo "WordPress Dev environment Database Sync Script"
    echo "=========================================="
    echo ""
    echo "Local Project root Path:  $LOCAL_PROJECT_PATH"
    echo "Docker Compose Path: $DOCKER_COMPOSE_PATH"
    echo ""
    
    echo -n "Continue with Dev db sync? (y/n): "
    read -r REPLY
    echo ""
    
    if [[ ! $REPLY =~ ^[Yy]$ ]]; then
        echo "DB Sync cancelled."
        exit 0
    fi
    
    echo ""
    
    # Run DB Sync steps
    export_database
    sync_database
    import_and_update_database
    cleanup

    echo ""
    echo -e "${GREEN}=========================================="
    echo "DB Sync completed successfully!"
    echo "==========================================${NC}"
    echo ""
    echo "Your site should now be live at: $REMOTE_URL"
    echo ""
}

# ========================================
# RUN MAIN FUNCTION
# ========================================

main "$@"