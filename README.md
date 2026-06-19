## Установка

```bash
# Клонировать репозиторий
git clone git@gitlab.com:stazhirovka-2025/hh.git
cd hh

# Запустить установку (всё ниже выполняется автоматически)
./setup.sh
```

Скрипт `setup.sh` автоматически:

1. **Проверяет инструменты** — PHP, Composer, Node.js, npm, Docker
2. **Копирует `.env.example` → `.env`** (если `.env` ещё не существует)
3. **Устанавливает зависимости** — `composer install` и `npm install`
4. **Генерирует APP_KEY** — `php artisan key:generate` (если пусто)
5. **Собирает frontend** — `npm run build`
6. **Выставляет права** — `sudo chmod -R 777 .`
7. **Запускает Docker-контейнеры** — `docker compose up -d` (app, nginx, mysql)
8. **Ждёт готовности MySQL** — опрашивает `mysqladmin ping` до успешного ответа
9. **Запускает миграции** — `docker compose exec -T app php artisan migrate --force` (внутри контейнера)
10. **Выводит статус контейнеров** — `docker compose ps`

> После выполнения setup.sh контейнеры запускаются автоматически, поэтому команду docker compose up -d выполнять не требуется.

## База данных (MySQL в Docker)

База данных MySQL 8.0 поднимается в Docker-контейнере. Настройки в `.env`:

```
DB_CONNECTION=mysql
DB_HOST=mysql          # имя Docker-сервиса
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=laravel
```

Порт `3306` проброшен на хост — можно подключаться внешними клиентами (DBeaver, DataGrip и т.д.).

## Доступные команды

| Команда | Описание |
|---------|----------|
| `docker compose ps` | Показать статус контейнеров |
| `docker compose up -d` | Запустить все контейнеры |
| `docker compose down` | Остановить все контейнеры |
| `docker compose exec app php artisan migrate` | Запустить миграции |
| `docker compose exec app php artisan serve` | Laravel dev server (внутри контейнера) |
| `npm run dev` | Vite dev server (на хосте) |
| `npm run build` | Собрать frontend-ассеты |
| `composer dev` | Запустить всё вместе |

## Доступ

После запуска `./setup.sh` приложение доступно по адресу, который скрипт выведет в конце. Порт берётся из `docker-compose.yml` (сервис `nginx`, формат `"порт:80"`). По умолчанию:

```
http://localhost:8000
```

Если порт в `docker-compose.yml` изменён, скрипт автоматически покажет новый порт.
