.PHONY: setup up down build rebuild restart ps logs shell artisan migrate \
        migrate-fresh seed import-hh tinker test composer npm-install npm-build key db clean \
        up-prod down-prod restart-prod ps-prod logs-prod shell-prod migrate-prod \
        seed-prod import-hh-prod db-prod

DOCKER = docker compose
EXEC   = docker compose exec
EXEC_T = docker compose exec -T
COMPOSER = docker compose exec -T --user "$$(id -u):$$(id -g)" -e COMPOSER_HOME=/tmp/composer app composer
NODE   = docker compose run --rm --user "$$(id -u):$$(id -g)" node

# ============================================
#  Production (docker-compose.prod.yml)
# ============================================
PROD     = docker compose -f docker-compose.prod.yml
PROD_EXEC = $(PROD) exec
PROD_T   = $(PROD) exec -T

up-prod:
	$(PROD) up -d

down-prod:
	$(PROD) down

restart-prod:
	$(PROD) restart

ps-prod:
	$(PROD) ps

logs-prod:
	$(PROD) logs -f

shell-prod:
	$(PROD_EXEC) app zsh

migrate-prod:
	$(PROD_T) app php artisan migrate --force

seed-prod:
	$(PROD_T) app php artisan db:seed --force

import-hh-prod:
	$(PROD_T) app php artisan vacancies:import-hh-rss --limit=200

db-prod:
	$(PROD) exec mysql sh -c 'mysql -u$$MYSQL_USER -p$$MYSQL_PASSWORD $$MYSQL_DATABASE'


# ============================================
#  Полная установка
# ============================================
setup:
	@if [ ! -f .env ]; then \
		cp .env.example .env; \
		echo "[INFO] .env created from .env.example"; \
	else \
		echo "[INFO] .env already exists"; \
	fi
	@$(DOCKER) up -d --build
	@echo "[INFO] Waiting for MySQL to be ready..."
	@until $(DOCKER) exec -T app php -r '$$s=@fsockopen("mysql",3306,$$errno,$$errstr,5); if ($$s) { fclose($$s); exit(0); } exit(1);' 2>/dev/null; do \
		sleep 1; \
	done
	@echo "[INFO] MySQL is ready"
	@echo "[INFO] Installing Composer dependencies..."
	@$(COMPOSER) install --no-interaction --prefer-dist
	@echo "[INFO] Composer dependencies installed"
	@$(DOCKER) exec -T app chmod -R a+rwX storage bootstrap/cache
	@APP_KEY=$$(grep ^APP_KEY= .env | cut -d= -f2); \
	if [ -z "$$APP_KEY" ]; then \
		$(EXEC_T) app php artisan key:generate --force; \
		echo "[INFO] APP_KEY generated"; \
	else \
		echo "[INFO] APP_KEY already set"; \
	fi
	@$(EXEC_T) app php artisan migrate --force
	@$(EXEC_T) app php artisan db:seed --force
	@if [ ! -f config/jwt.php ]; then \
		echo "[INFO] Publishing JWT config..."; \
		$(EXEC_T) app php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"; \
		echo "[INFO] JWT config published"; \
	else \
		echo "[INFO] JWT config already published"; \
	fi
	@JWT_SECRET=$$(grep ^JWT_SECRET= .env | cut -d= -f2 || true); \
	if [ -z "$$JWT_SECRET" ]; then \
		echo "[INFO] Generating JWT secret..."; \
		$(EXEC_T) app php artisan jwt:secret --force; \
		echo "[INFO] JWT secret generated"; \
	else \
		echo "[INFO] JWT secret already set"; \
	fi
	@echo "[INFO] Installing and building frontend dependencies..."
	@$(NODE) npm ci
	@$(NODE) npm run build
	@echo "[INFO] Frontend assets built"
	@echo "[INFO] Clearing config cache..."; \
	$(EXEC_T) app php artisan config:clear; \
	echo "[INFO] Config cache cleared"
	@echo "[INFO] Restarting application container..."
	@$(DOCKER) restart app
	@echo "[INFO] Verifying JWT secret..."
	@$(DOCKER) exec -T --workdir /var/www app php -r 'require "vendor/autoload.php"; $$app = require "bootstrap/app.php"; $$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); exit(blank(config("jwt.secret")) ? 1 : 0);'
	@echo "[INFO] JWT secret is available to Laravel"
	@$(DOCKER) exec -T app curl --fail --silent --show-error http://nginx/ > /dev/null
	@echo "[INFO] Application HTTP check passed"
	@$(DOCKER) ps
	@echo ""
	@echo "[OK] Setup complete! App URL: http://localhost:8000"

# ============================================
#  Управление контейнерами
# ============================================
up:
	$(DOCKER) up -d

down:
	$(DOCKER) down

build:
	$(DOCKER) build

rebuild:
	$(DOCKER) up -d --build --force-recreate

restart:
	$(DOCKER) restart

ps:
	$(DOCKER) ps

logs:
	$(DOCKER) logs -f

# ============================================
#  Внутри контейнера app
# ============================================
shell:
	$(EXEC) app zsh

artisan:
	$(EXEC) app php artisan

migrate:
	$(EXEC_T) app php artisan migrate --force

migrate-fresh:
	$(EXEC_T) app php artisan migrate:fresh --seed

seed:
	$(EXEC_T) app php artisan db:seed --class=UsersSeeder --force

import-hh:
	$(EXEC_T) app php artisan vacancies:import-hh-rss --limit=200

tinker:
	$(EXEC) app php artisan tinker

test:
	$(EXEC_T) app php artisan test

composer:
	$(COMPOSER)

npm-install:
	$(NODE) npm install

npm-build:
	$(NODE) npm run build

key:
	$(EXEC_T) app php artisan key:generate --force

# ============================================
#  MySQL
# ============================================
db:
	$(DOCKER) exec mysql mysql -ularavel -plaravel laravel

# ============================================
#  Очистка
# ============================================
clean:
	$(DOCKER) down -v
