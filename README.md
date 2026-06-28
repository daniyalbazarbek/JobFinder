## Установка

```bash
# Клонировать репозиторий
git clone git@gitlab.com:stazhirovka-2025/hh.git
cd hh
```

### Вариант 1: через скрипт

```bash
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

### Вариант 2: через Makefile

```bash
make setup
```

Команда `make setup` выполнит:

1. **Копирует `.env.example` → `.env`** (если `.env` ещё не существует)
2. **Собирает и запускает Docker-контейнеры** — `docker compose up -d --build`
3. **Ждёт готовности MySQL** — опрашивает порт 3306 до успешного ответа
4. **Устанавливает зависимости** — `composer install` (внутри контейнера)
5. **Запускает миграции** — `php artisan migrate --force` (внутри контейнера)
6. **Генерирует APP_KEY** — `php artisan key:generate` (если пусто)
7. **Выводит статус контейнеров** — `docker compose ps`

> После выполнения `./setup.sh` или `make setup` контейнеры запускаются автоматически, поэтому команду
`docker compose up -d` выполнять не требуется.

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

## Доступные команды (Makefile)

| Команда              | Описание                                        |
|----------------------|-------------------------------------------------|
| `make setup`         | Полная установка (env, build, up, migrate, key) |
| `make up`            | Запустить контейнеры                            |
| `make down`          | Остановить контейнеры                           |
| `make build`         | Собрать образы                                  |
| `make rebuild`       | Пересобрать и перезапустить контейнеры          |
| `make restart`       | Перезапустить контейнеры                        |
| `make ps`            | Показать статус контейнеров                     |
| `make logs`          | Логи в реальном времени (`Ctrl+C` для выхода)   |
| `make shell`         | Зайти в bash контейнера app                     |
| `make artisan`       | Список artisan-команд                           |
| `make migrate`       | Запустить миграции                              |
| `make migrate-fresh` | Миграции с сидерами (`migrate:fresh --seed`)    |
| `make tinker`        | Tinker (интерактивная консоль Laravel)          |
| `make test`          | Запуск тестов                                   |
| `make composer`      | Composer в контейнере                           |
| `make npm-install`   | `npm install` в контейнере                      |
| `make npm-build`     | Собрать frontend-ассеты (`npm run build`)       |
| `make key`           | Сгенерировать APP_KEY                           |
| `make db`            | MySQL CLI в контейнере                          |
| `make clean`         | Удалить контейнеры и volume MySQL               |

## Доступ

После запуска `./setup.sh` или `make setup` приложение доступно по адресу:

```
http://localhost:8000
```

Если порт в `docker-compose.yml` изменён, `setup.sh` автоматически покажет новый порт.
