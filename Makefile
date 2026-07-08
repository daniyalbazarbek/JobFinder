.PHONY: setup up down build rebuild restart ps logs shell artisan migrate \
        migrate-fresh tinker test composer npm-install npm-build key db clean

DOCKER = docker compose
EXEC   = docker compose exec app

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
	@if [ ! -d vendor ]; then \
		echo "[INFO] Installing Composer dependencies..."; \
		composer install --no-interaction --prefer-dist; \
		echo "[INFO] Composer dependencies installed"; \
	else \
		echo "[INFO] vendor/ already exists, skipping composer install"; \
	fi
	@$(EXEC) php artisan migrate --force
	@APP_KEY=$$(grep ^APP_KEY= .env | cut -d= -f2); \
	if [ -z "$$APP_KEY" ]; then \
		$(EXEC) php artisan key:generate --force; \
		echo "[INFO] APP_KEY generated"; \
	else \
		echo "[INFO] APP_KEY already set"; \
	fi
	@if [ ! -f config/jwt.php ]; then \
		echo "[INFO] Publishing JWT config..."; \
		$(EXEC) php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"; \
		echo "[INFO] JWT config published"; \
	else \
		echo "[INFO] JWT config already published"; \
	fi
	@JWT_SECRET=$$(grep ^JWT_SECRET= .env | cut -d= -f2 || true); \
	if [ -z "$$JWT_SECRET" ]; then \
		echo "[INFO] Generating JWT secret..."; \
		$(EXEC) php artisan jwt:secret --force; \
		echo "[INFO] JWT secret generated"; \
	else \
		echo "[INFO] JWT secret already set"; \
	fi
	@echo "[INFO] Clearing config cache..."; \
	$(EXEC) php artisan config:clear; \
	echo "[INFO] Config cache cleared"
	@echo "[INFO] Restarting application container..."
	@$(DOCKER) restart app
	@echo "[INFO] Verifying JWT secret..."
	@$(DOCKER) exec -T --workdir /var/www app php -r 'require "vendor/autoload.php"; $$app = require "bootstrap/app.php"; $$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); exit(blank(config("jwt.secret")) ? 1 : 0);'
	@echo "[INFO] JWT secret is available to Laravel"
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
	$(EXEC) bash

artisan:
	$(EXEC) php artisan

migrate:
	$(EXEC) php artisan migrate --force

migrate-fresh:
	$(EXEC) php artisan migrate:fresh --seed

tinker:
	$(EXEC) php artisan tinker

test:
	$(EXEC) php artisan test

composer:
	$(EXEC) composer

npm-install:
	$(EXEC) npm install

npm-build:
	$(EXEC) npm run build

key:
	$(EXEC) php artisan key:generate --force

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
