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
check_cmd docker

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

if [ ! -d vendor ] || [ ! -d node_modules ]; then
    warn "Something went wrong — vendor or node_modules is missing."
    exit 1
fi

# ─── npm run build ────────────────────────────────────────
info "Building frontend assets..."
npm run build
ok "Frontend built"

# ─── sudo chmod -R 777 . ──────────────────────────────────
info "Setting permissions for Docker (chmod -R 777)..."
sudo chmod -R 777 .
ok "Permissions set"

# ─── docker compose up ─────────────────────────────────────
info "Starting Docker containers..."
docker compose up -d
ok "Docker containers started"

# ─── wait for MySQL ────────────────────────────────────────
info "Waiting for MySQL to be ready..."
until docker compose exec -T mysql mysqladmin ping -h localhost --silent 2>/dev/null; do
    sleep 1
done
ok "MySQL is ready"

# ─── php artisan migrate (inside container) ────────────────
info "Running database migrations..."
docker compose exec -T app php artisan migrate --force
ok "Migrations applied"

# ─── show status ───────────────────────────────────────────
info "Running containers:"
docker compose ps

# ─── extract nginx port from docker-compose.yml ───────────
NGINX_PORT=$(grep -A2 'nginx:' docker-compose.yml | grep -oP '"\K[0-9]+(?=:80)' | head -1)
if [ -z "$NGINX_PORT" ]; then
    NGINX_PORT=8000
fi

echo ""
echo -e "${GREEN}========================================${NC}"
echo -e "${GREEN}  Setup complete!${NC}"
echo -e "${GREEN}========================================${NC}"
echo ""
echo -e "  ${GREEN}App URL:${NC} http://localhost:${NGINX_PORT}"
echo ""
echo -e "  ${CYAN}npm run dev${NC}      — start Vite dev server"
echo -e "  ${CYAN}php artisan serve${NC} — start Laravel dev server"
echo ""
echo -e "  Or run everything together:"
echo -e "  ${CYAN}composer dev${NC}"
echo ""
