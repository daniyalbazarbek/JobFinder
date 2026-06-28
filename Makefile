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
