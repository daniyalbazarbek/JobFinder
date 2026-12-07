#!/usr/bin/env bash
# Обновление проекта на VPS: git pull -> composer -> migrate -> ассеты -> кеш -> рестарт.
#
# Использование:
#   ./deploy/update.sh            # pull + обычное обновление
#   ./deploy/update.sh --seed     # + повторный запуск сидеров (UsersSeeder + демо)
#   ./deploy/update.sh --import-hh # + импорт публичных вакансий hh.kz из RSS
#   ./deploy/update.sh --no-pull  # без git pull (код уже обновлён вручную)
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

RUN_SEED=false
RUN_IMPORT=false
PULL=true
for arg in "$@"; do
    case "$arg" in
        --seed)   RUN_SEED=true ;;
        --import-hh) RUN_IMPORT=true ;;
        --no-pull) PULL=false ;;
        -h|--help) grep '^#' "$0" | sed 's/^# \{0,1\}//'; exit 0 ;;
        *) err "Неизвестный аргумент: $arg (см. --help)"; exit 1 ;;
    esac
done

[ -d .git ] || { err "Не найден .git — скрипт рассчитан на git-репозиторий"; exit 1; }

BEFORE=$(git rev-parse HEAD)

# ─── 1. Обновление кода ────────────────────────────────────
if $PULL; then
    info "git pull --ff-only..."
    git pull --ff-only
    ok "Код обновлён: $(git log --oneline -1)"
else
    warn "git pull пропущен (--no-pull)"
fi

AFTER=$(git rev-parse HEAD)
CHANGED=$(git diff --name-only "$BEFORE" "$AFTER" || true)
DOCKER_CHANGED=false
NEED_ASSETS=false

if [ -n "$CHANGED" ]; then
    if echo "$CHANGED" | grep -qE '^(docker/|docker-compose\.prod\.yml)'; then
        DOCKER_CHANGED=true
    fi
    if echo "$CHANGED" | grep -qE '^(package\.json|package-lock\.json|resources/|vite\.config\.js|tailwind\.config\.js|postcss\.config\.js)'; then
        NEED_ASSETS=true
    fi
fi

if [ ! -d public/build ]; then
    NEED_ASSETS=true
fi

if [ "$BEFORE" = "$AFTER" ]; then
    info "Изменений в коде нет — базовые шаги выполняются на всякий случай"
fi

# ─── 2. Контейнеры ─────────────────────────────────────────
if $DOCKER_CHANGED; then
    info "Изменён Docker-конфиг — пересборка и запуск контейнеров..."
    "${DC[@]}" up -d --build
    ok "Контейнеры пересобраны"
else
    info "Синхронизация контейнеров..."
    "${DC[@]}" up -d
    ok "Контейнеры в актуальном состоянии"
fi

# ─── 3. Composer ───────────────────────────────────────────
info "Установка PHP-зависимостей..."
"${DC[@]}" exec -T --user "$(id -u):$(id -g)" -e COMPOSER_HOME=/tmp/composer app \
    composer install --no-interaction --prefer-dist --optimize-autoloader
ok "Composer-зависимости установлены"

"${EXEC_T[@]}" app mkdir -p storage/framework/cache storage/framework/sessions \
    storage/framework/views storage/logs storage/app bootstrap/cache
"${EXEC_T[@]}" app chmod -R a+rwX storage bootstrap/cache

# ─── 4. Миграции (+ опционально сидеры) ────────────────────
info "Применение миграций..."
"${EXEC_T[@]}" app php artisan migrate --force
ok "Миграции применены"

if $RUN_SEED; then
    info "Запуск сидеров (UsersSeeder + демо-данные)..."
    "${EXEC_T[@]}" app php artisan db:seed --force
    ok "Сидеры выполнены"
fi

if $RUN_IMPORT; then
    info "Импорт публичных вакансий hh.kz..."
    "${EXEC_T[@]}" app php artisan vacancies:import-hh-rss --limit=200 \
        || warn "HH RSS импорт пропущен (нет сети или источник недоступен)"
fi

# ─── 5. Ассеты ─────────────────────────────────────────────
if $NEED_ASSETS; then
    info "Обнаружены изменения фронтенда — сборка ассетов..."
    "${RUN[@]}" node npm ci
    "${RUN[@]}" node npm run build
    if [ ! -f public/build/manifest.json ]; then
        err "Vite-манифест не создан (public/build/manifest.json) — сборка ассетов не удалась"
        exit 1
    fi
    ok "Ассеты собраны"
else
    info "Фронтенд не менялся — сборка ассетов пропущена"
fi

# ─── 6. Кеш и рестарт ──────────────────────────────────────
info "Обновление кеша конфигурации/маршрутов/представлений..."
"${EXEC_T[@]}" app php artisan config:cache
"${EXEC_T[@]}" app php artisan route:cache || warn "route:cache пропущен"
"${EXEC_T[@]}" app php artisan view:cache || warn "view:cache пропущен"
# Artisan runs as root inside the container; PHP-FPM runs as www-data.
# Keep compiled config/routes/views writable for the web process.
"${EXEC_T[@]}" app chown -R www-data:www-data storage bootstrap/cache
"${EXEC_T[@]}" app chmod -R ug+rwX storage bootstrap/cache
ok "Кеш обновлён"

info "Перезапуск приложения..."
"${DC[@]}" restart app
ok "Приложение перезапущено"

# ─── 7. Проверка ───────────────────────────────────────────
info "HTTP-проверка..."
if "${EXEC_T[@]}" app curl --fail --silent --show-error http://nginx/ > /dev/null \
   && "${EXEC_T[@]}" app curl --fail --silent --show-error -H "Accept: application/json" http://nginx/api/vacancies > /dev/null; then
    ok "Приложение отвечает (вкл. API+БД)"
else
    err "HTTP-проверка не пройдена — смотрите логи: ${DC[*]} logs app"
    exit 1
fi

echo ""
echo -e "${GREEN}============================================${NC}"
echo -e "${GREEN}  Обновление завершено${NC}"
echo -e "${GREEN}============================================${NC}"
echo ""
echo -e "  Коммит:   $(git log --oneline -1)"
if [ -n "$CHANGED" ]; then
    echo -e "  Изменено: $(echo "$CHANGED" | wc -l | tr -d ' ') файл(ов)"
fi
echo ""
