#!/usr/bin/env bash
# Первичная установка проекта на VPS (запускать после git clone).
set -euo pipefail

RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
CYAN='\033[0;36m'
NC='\033[0m'

info() { echo -e "${CYAN}[INFO]${NC} $1"; }
ok()   { echo -e "${GREEN}[OK]${NC}   $1"; }
warn() { echo -e "${YELLOW}[WARN]${NC} $1"; }
err()  { echo -e "${RED}[ERR]${NC}  $1"; }

cd "$(dirname "$0")/.."
DC=(docker compose -f docker-compose.prod.yml)
EXEC_T=("${DC[@]}" exec -T)
RUN=("${DC[@]}" run --rm --no-deps)

# ─── 0. Проверка инструментов ──────────────────────────────
info "Проверка зависимостей..."
command -v docker >/dev/null 2>&1 || { err "docker не установлен (см. docs/DEPLOY.md, Этап 1)"; exit 1; }
docker compose version >/dev/null 2>&1 || { err "docker compose plugin не установлен"; exit 1; }
ok "docker и docker compose найдены"

if [ ! -d .git ]; then
    err "Скрипт запускается из клонированного репозитория (нет .git). Сначала выполните git clone."
    exit 1
fi

# ─── 1. .env ───────────────────────────────────────────────
if [ ! -f .env ]; then
    info "Создание .env из .env.production.example..."
    cp .env.production.example .env
    ok ".env создан"
else
    ok ".env уже существует"
fi

if grep -q "CHANGE_ME_DB_PASSWORD" .env; then
    NEW_PASS=$(openssl rand -hex 16 2>/dev/null || head -c 32 /dev/urandom | od -An -tx1 | tr -d ' \n')
    info "DB_PASSWORD содержит плейсхолдер — генерируем случайный пароль..."
    sed -i.bak "s|^DB_PASSWORD=.*|DB_PASSWORD=${NEW_PASS}|" .env && rm -f .env.bak
    ok "DB_PASSWORD сгенерирован"
fi

if grep -q "CHANGE_ME_ROOT_PASSWORD" .env; then
    NEW_ROOT=$(openssl rand -hex 16 2>/dev/null || head -c 32 /dev/urandom | od -An -tx1 | tr -d ' \n')
    info "DB_ROOT_PASSWORD содержит плейсхолдер — генерируем случайный пароль..."
    sed -i.bak "s|^DB_ROOT_PASSWORD=.*|DB_ROOT_PASSWORD=${NEW_ROOT}|" .env && rm -f .env.bak
    ok "DB_ROOT_PASSWORD сгенерирован"
fi

if grep -q "CHANGE_ME_VPS_IP" .env; then
    PUBLIC_IP=$(curl -4 -fsS --max-time 5 ifconfig.me 2>/dev/null || true)
    if [ -n "$PUBLIC_IP" ]; then
        info "APP_URL содержит плейсхолдер — определяем внешний IP: ${PUBLIC_IP}"
        sed -i.bak "s|^APP_URL=.*|APP_URL=http://${PUBLIC_IP}|" .env && rm -f .env.bak
        ok "APP_URL=http://${PUBLIC_IP}"
    else
        warn "APP_URL=http://CHANGE_ME_VPS_IP — не удалось определить IP автоматически, отредактируйте .env вручную"
    fi
fi

# 644, а не 600: PHP-FPM в контейнере работает от www-data и должен читать .env,
# иначе Laravel не увидит переменные и в вебе уйдёт на дефолтные значения (sqlite → 500).
chmod 644 .env

# ─── 2. Запуск контейнеров ─────────────────────────────────
info "Сборка и запуск контейнеров (docker-compose.prod.yml)..."
"${DC[@]}" up -d --build
ok "Контейнеры запущены"

# ─── 3. Ожидание MySQL ─────────────────────────────────────
info "Ожидание готовности MySQL..."
until "${EXEC_T[@]}" app php -r '$s=@fsockopen("mysql",3306,$errno,$errstr,5); if ($s) { fclose($s); exit(0); } exit(1);' 2>/dev/null; do
    sleep 1
done
ok "MySQL готов"

# ─── 4. Composer ───────────────────────────────────────────
# Без --no-dev: демо-данные создаются фабриками, которым нужен faker (require-dev),
# кроме того это позволяет гонять php artisan test прямо в контейнере.
info "Установка PHP-зависимостей..."
"${DC[@]}" exec -T --user "$(id -u):$(id -g)" -e COMPOSER_HOME=/tmp/composer app \
    composer install --no-interaction --prefer-dist --optimize-autoloader
ok "Composer-зависимости установлены"

# ─── 5. Права на запись ────────────────────────────────────
info "Настройка прав на storage и bootstrap/cache..."
"${EXEC_T[@]}" app mkdir -p storage/framework/cache storage/framework/sessions \
    storage/framework/views storage/logs storage/app bootstrap/cache
"${EXEC_T[@]}" app chmod -R a+rwX storage bootstrap/cache
ok "Права настроены"

# ─── 6. APP_KEY ────────────────────────────────────────────
APP_KEY=$(grep ^APP_KEY= .env | cut -d= -f2)
if [ -z "$APP_KEY" ]; then
    info "Генерация APP_KEY..."
    "${EXEC_T[@]}" app php artisan key:generate --force
    ok "APP_KEY сгенерирован"
else
    ok "APP_KEY уже задан"
fi

# ─── 7. Миграции + сидеры (UsersSeeder и демо-данные) ──────
info "Применение миграций..."
"${EXEC_T[@]}" app php artisan migrate --force
ok "Миграции применены"

info "Запуск сидеров (UsersSeeder + демо-данные)..."
"${EXEC_T[@]}" app php artisan db:seed --force
ok "Сидеры выполнены"

info "Импорт публичных вакансий hh.kz..."
"${EXEC_T[@]}" app php artisan vacancies:import-hh-rss --limit=200 \
    || warn "HH RSS импорт пропущен (нет сети или источник недоступен)"

# ─── 8. JWT ────────────────────────────────────────────────
if [ ! -f config/jwt.php ]; then
    info "Публикация JWT-конфига..."
    "${EXEC_T[@]}" app php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"
    ok "JWT-конфиг опубликован"
else
    ok "JWT-конфиг уже в репозитории"
fi

JWT_SECRET=$(grep ^JWT_SECRET= .env | cut -d= -f2 || true)
if [ -z "$JWT_SECRET" ]; then
    info "Генерация JWT_SECRET..."
    "${EXEC_T[@]}" app php artisan jwt:secret --force
    ok "JWT_SECRET сгенерирован"
else
    ok "JWT_SECRET уже задан"
fi

# ─── 9. Frontend ───────────────────────────────────────────
info "Установка NPM-зависимостей..."
"${RUN[@]}" node npm ci
ok "NPM-зависимости установлены"

info "Сборка ассетов (vite build)..."
"${RUN[@]}" node npm run build
if [ ! -f public/build/manifest.json ]; then
    err "Vite-манифест не создан (public/build/manifest.json) — сборка ассетов не удалась"
    exit 1
fi
ok "Ассеты собраны"

# ─── 10. Кеш и финальный рестарт ───────────────────────────
info "Кеширование конфигурации..."
"${EXEC_T[@]}" app php artisan config:cache
"${EXEC_T[@]}" app php artisan route:cache || warn "route:cache пропущен (динамические маршруты)"
"${EXEC_T[@]}" app php artisan view:cache || warn "view:cache пропущен"
# Artisan creates cache files as root; PHP-FPM needs to rewrite them as www-data.
"${EXEC_T[@]}" app chown -R www-data:www-data storage bootstrap/cache
"${EXEC_T[@]}" app chmod -R ug+rwX storage bootstrap/cache
ok "Кеш собран"

info "Перезапуск приложения..."
"${DC[@]}" restart app
ok "Приложение перезапущено"

# ─── 11. Проверки ──────────────────────────────────────────
info "Проверка доступности JWT-секрета..."
"${DC[@]}" exec -T --workdir /var/www app php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); exit(blank(config("jwt.secret")) ? 1 : 0);'
ok "JWT-секрет виден Laravel"

info "HTTP-проверка приложения..."
"${EXEC_T[@]}" app curl --fail --silent --show-error http://nginx/ > /dev/null
"${EXEC_T[@]}" app curl --fail --silent --show-error http://nginx/build/manifest.json > /dev/null
"${EXEC_T[@]}" app curl --fail --silent --show-error -H "Accept: application/json" http://nginx/api/vacancies > /dev/null
ok "HTTP-проверка пройдена (/, ассеты, API+БД)"

# ─── Итог ──────────────────────────────────────────────────
APP_URL_VALUE=$(grep ^APP_URL= .env | cut -d= -f2)
echo ""
echo -e "${GREEN}============================================${NC}"
echo -e "${GREEN}  Установка завершена!${NC}"
echo -e "${GREEN}============================================${NC}"
echo ""
echo -e "  ${GREEN}URL:${NC}          ${APP_URL_VALUE}"
echo -e "  ${GREEN}Контейнеры:${NC}"
"${DC[@]}" ps
echo ""
echo -e "  Обновление:      ${CYAN}git pull && ./deploy/update.sh${NC}"
echo -e "  Логи:            ${CYAN}docker compose -f docker-compose.prod.yml logs -f${NC}"
echo -e "  Документация:    ${CYAN}docs/DEPLOY.md${NC}"
echo ""
