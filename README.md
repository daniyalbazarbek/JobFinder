## Установка

```bash
# Клонировать репозиторий
git clone <repo-url>
cd <project-dir>

# Запустить установку (composer install, npm install, .env, key:generate)
./setup.sh

# Запустить через Docker
docker compose up -d

# Запустить dev-сервер
php artisan serve
npm run dev
```

Скрипт `setup.sh` автоматически:
- Проверяет наличие PHP, Composer, Node.js и npm
- Копирует `.env.example` в `.env`, если его нет
- Устанавливает PHP-зависимости (`composer install`)
- Устанавливает JS-зависимости (`npm install`)
- Генерирует ключ приложения, если не задан
- Создаёт SQLite базу данных, если её нет

После установки доступные команды:

| Команда | Описание |
|---------|----------|
| `php artisan serve` | Запустить Laravel dev server |
| `npm run dev` | Запустить Vite dev server |
| `npm run build` | Собрать frontend-ассеты |
| `php artisan migrate` | Запустить миграции БД |
| `composer dev` | Запустить всё вместе (сервер + queue + Vite) |
