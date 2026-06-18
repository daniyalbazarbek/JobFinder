#!/usr/bin/env bash
set -euo pipefail

RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
CYAN='\033[0;36m'
NC='\033[0m'

info()  { echo -e "${CYAN}[INFO]${NC} $1"; }
ok()    { echo -e "${GREEN}[OK]${NC}   $1"; }
warn()  { echo -e "${YELLOW}[WARN]${NC} $1"; }
err()   { echo -e "${RED}[ERR]${NC}  $1"; }

check_cmd() {
    if ! command -v "$1" &>/dev/null; then
        err "$1 is not installed. Please install it first."
        exit 1
    fi
    ok "$1 found"
}

info "Checking required tools..."
check_cmd php
check_cmd composer
check_cmd node
check_cmd npm

echo ""

if [ ! -f .env ]; then
    info "Creating .env from .env.example..."
    cp .env.example .env
    ok ".env created"
else
    ok ".env already exists"
fi

info "Installing Composer dependencies..."
composer install --no-interaction --prefer-dist
ok "Composer dependencies installed"

info "Installing NPM dependencies..."
npm install
ok "NPM dependencies installed"

APP_KEY=$(grep ^APP_KEY= .env | cut -d= -f2)
if [ -z "$APP_KEY" ]; then
    info "Generating application key..."
    php artisan key:generate --force
    ok "Application key generated"
else
    ok "Application key already set"
fi

if php -r "echo file_exists('database/database.sqlite') ? '1' : '0';" 2>/dev/null | grep -q 1; then
    ok "SQLite database already exists"
else
    info "Creating SQLite database..."
    touch database/database.sqlite
    ok "SQLite database created"
fi

if [ ! -d vendor ] || [ ! -d node_modules ]; then
    warn "Something went wrong — vendor or node_modules is missing."
    exit 1
fi

echo ""
echo -e "${GREEN}========================================${NC}"
echo -e "${GREEN}  Setup complete!${NC}"
echo -e "${GREEN}========================================${NC}"
echo ""
# ─── npm run build ────────────────────────────────────────
info "Building frontend assets..."
npm run build
ok "Frontend built"

# ─── php artisan migrate ──────────────────────────────────
info "Running database migrations..."
php artisan migrate --force
ok "Migrations applied"

# ─── sudo chmod -R 777 . ──────────────────────────────────
info "Setting permissions for Docker (chmod -R 777)..."
sudo chmod -R 777 .
ok "Permissions set"

echo -e "  ${CYAN}npm run build${NC}    — build frontend assets"
echo -e "  ${CYAN}npm run dev${NC}      — start Vite dev server"
echo -e "  ${CYAN}php artisan serve${NC} — start Laravel dev server"
echo -e "  ${CYAN}php artisan migrate${NC} — run database migrations"
echo ""
echo -e "  Or run everything together:"
echo -e "  ${CYAN}composer dev${NC}"
echo ""
