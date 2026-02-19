#!/bin/zsh

# ================================================================
# Local to Staging Deployment Script for WordPress
# ================================================================
# This script automates the deployment process from local to staging
# Usage: ./deploy-to-staging.sh [local_project_path]
# ================================================================

set -e  # Exit on error

# Source zsh configuration for Docker PATH
if [ -f "$HOME/.zshrc" ]; then
    source "$HOME/.zshrc"
fi


# Color codes for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# ================================================================
# CONFIGURATION
# ================================================================

# Default local project path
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

LOCAL_PARENT_DIR="$(dirname "$LOCAL_PROJECT_PATH")"

# Remote configuration
REMOTE_HOST="itobuz-hostinger-premium-1"
REMOTE_USER="u654643334"
REMOTE_DOMAIN="rcmb.wordpress-studio.io"
REMOTE_PATH="/home/${REMOTE_USER}/domains/${REMOTE_DOMAIN}/public_html"

# Docker configuration
DOCKER_CONTAINER="apache"
DOCKER_PROJECT_PATH="/var/www/html/rcmb"

# URLs to search and replace
LOCAL_URLS=(
    "http://localhost:8099"
    "http://192.168.68.126:8099/rcmb-kunal"
    "http://192.168.68.126:8099/rcmb-rimpa"
    "http://192.168.68.126:8099/rcmb-sujata"
    "http://192.168.68.126:8099/rcmb"
    "http://rcmb-local:8099/rcmb-kunal"
    "http://rcmb-local:8099"
)
STAGING_URL="https://${REMOTE_DOMAIN}"

# ================================================================
# HELPER FUNCTIONS
# ================================================================

print_header() {
    echo -e "\n${BLUE}========================================${NC}"
    echo -e "${BLUE}$1${NC}"
    echo -e "${BLUE}========================================${NC}\n"
}

print_success() {
    echo -e "${GREEN}✓ $1${NC}"
}

print_error() {
    echo -e "${RED}✗ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠ $1${NC}"
}

print_info() {
    echo -e "${BLUE}ℹ $1${NC}"
}

# Check if a command exists
command_exists() {
    command -v "$1" >/dev/null 2>&1
}

# Confirm action with user
confirm() {
    echo -n "$1 (y/n): "
    read -r REPLY
    echo
    [[ $REPLY =~ ^[Yy]$ ]]
}

# ================================================================
# VALIDATION
# ================================================================

validate_environment() {
    print_header "Validating Environment"
    
    # Check if local project path exists
    if [ ! -d "$LOCAL_PROJECT_PATH" ]; then
        print_error "Local project path does not exist: $LOCAL_PROJECT_PATH"
        exit 1
    fi
    print_success "Local project path exists: $LOCAL_PROJECT_PATH"
    
    # Check if rsync is installed
    if ! command_exists rsync; then
        print_error "rsync is not installed. Please install it first."
        exit 1
    fi
    print_success "rsync is installed"
    
    # Check if docker is running
    if ! docker info >/dev/null 2>&1; then
        print_error "Docker is not running. Please start Docker first."
        exit 1
    fi
    print_success "Docker is running"
    
    # Check SSH connection
    if ! ssh -q -o BatchMode=yes -o ConnectTimeout=5 "$REMOTE_HOST" exit; then
        print_error "Cannot connect to remote host: $REMOTE_HOST"
        print_info "Please ensure SSH key is set up correctly"
        exit 1
    fi
    print_success "SSH connection to $REMOTE_HOST is working"
}

# ================================================================
# DEPLOYMENT STEPS
# ================================================================

sync_wp_content() {
    print_header "Syncing wp-content to Staging"
    
    print_info "Syncing from: $LOCAL_PROJECT_PATH/wp-content"
    print_info "Syncing to: $REMOTE_HOST:$REMOTE_PATH/"
    
    rsync -avzh --progress \
        --exclude '/wp-content/updraft/' \
        --exclude 'wp-content/plugins/updraftplus/' \
        --exclude 'wp-content/themes/rcmb/node_modules/' \
        --exclude 'w3tc-config/' \
        --exclude 'upgrade/' \
        --exclude '*.log' \
        "$LOCAL_PROJECT_PATH/wp-content" \
        "$REMOTE_HOST:$REMOTE_PATH/"
    
    print_success "wp-content synced successfully"
}

export_local_database() {
    print_header "Exporting Local Database"
    
    print_info "Exporting database from Docker container..."
    
    cd "$LOCAL_PARENT_DIR"
    docker compose exec -T "$DOCKER_CONTAINER" bash -c \
        "cd $DOCKER_PROJECT_PATH && wp db export db.sql --allow-root"
    
    print_success "Database exported to db.sql"
}

sync_database() {
    print_header "Syncing Database to Staging"
    
    print_info "Syncing database file..."
    
    rsync -avzh --progress \
        "$LOCAL_PROJECT_PATH/db.sql" \
        "$REMOTE_HOST:$REMOTE_PATH/"
    
    print_success "Database file synced successfully"
}

import_and_replace_urls() {
    print_header "Importing Database and Replacing URLs on Staging"
    
    print_info "Connecting to remote server..."
    
    # Build the search-replace commands
    REPLACE_COMMANDS=""
    for url in "${LOCAL_URLS[@]}"; do
        REPLACE_COMMANDS+="wp search-replace '$url' '$STAGING_URL' --skip-columns=guid;"$'\n'"    "
    done
    
    # Execute remote commands
    ssh "$REMOTE_HOST" bash << EOF
        cd "$REMOTE_PATH"
        
        echo "Importing database..."
        wp db import db.sql
        
        echo "Cleaning up database file..."
        rm -rf db.sql
        
        echo "Replacing URLs..."
        $REPLACE_COMMANDS
        
        echo "Database import and URL replacement completed!"
EOF
    
    print_success "Database imported and URLs replaced successfully"
}

cleanup_local() {
    print_header "Cleaning Up Local Files"
    
    if [ -f "$LOCAL_PROJECT_PATH/db.sql" ]; then
        rm -f "$LOCAL_PROJECT_PATH/db.sql"
        print_success "Local db.sql file removed"
    else
        print_info "No local db.sql file to clean up"
    fi
}

# ================================================================
# MAIN DEPLOYMENT FLOW
# ================================================================

main() {
    clear
    echo -e "${GREEN}"
    echo "╔════════════════════════════════════════════════════════════╗"
    echo "║                                                            ║"
    echo "║     Local to Staging Deployment Script                    ║"
    echo "║     WordPress Deployment Automation                        ║"
    echo "║                                                            ║"
    echo "╚════════════════════════════════════════════════════════════╝"
    echo -e "${NC}"
    
    print_info "Local Path: $LOCAL_PROJECT_PATH"
    print_info "Remote Host: $REMOTE_HOST"
    print_info "Remote Path: $REMOTE_PATH"
    print_info "Staging URL: $STAGING_URL"
    
    echo ""
    print_warning "This will deploy your local WordPress site to staging."
    print_warning "This will OVERWRITE the staging wp-content and database!"
    
    if ! confirm "Do you want to continue?"; then
        print_info "Deployment cancelled"
        exit 0
    fi
    
    # Start deployment
    START_TIME=$(date +%s)
    
    validate_environment
    sync_wp_content
    export_local_database
    sync_database
    import_and_replace_urls
    cleanup_local
    
    # Calculate deployment time
    END_TIME=$(date +%s)
    DURATION=$((END_TIME - START_TIME))
    
    print_header "Deployment Complete! 🎉"
    print_success "Total deployment time: ${DURATION}s"
    print_info "Your staging site is available at: $STAGING_URL"
    
    echo -e "\n${GREEN}Thank you for using the deployment script!${NC}\n"
}

# ================================================================
# SCRIPT ENTRY POINT
# ================================================================

# Display help if requested
if [[ "$1" == "-h" ]] || [[ "$1" == "--help" ]]; then
    echo "Usage: $0 [local_project_path]"
    echo ""
    echo "Arguments:"
    echo "  local_project_path    Path to your local WordPress project (optional)"
    echo "                        Default: /Volumes/data/shared-projects/rcmb.in/rcmb"
    echo "                        If not provided, you will be prompted"
    echo ""
    echo "Examples:"
    echo "  $0                                      # Prompts for path or uses default"
    echo "  $0 /path/to/your/wordpress/project    # Uses specified custom path"
    echo ""
    exit 0
fi

# Run main deployment
main

curl -X POST "https://api.cloudflare.com/client/v4/zones/714c4ae5991acdf9d8c4a501b64f6056/purge_cache" -H "Authorization: Bearer $CLOUDFLARE_API_TOKEN" -H "Content-Type: application/json" --data '{"purge_everything":true}'