# JobFinder

JobFinder — платформа поиска работы на Laravel с кабинетами соискателя и работодателя, вакансиями, резюме, откликами, чатом по откликам, JWT-аутентификацией и REST API.

Подробное описание предметной области, архитектуры, маршрутов, API, модели данных и разработки находится в [руководстве по проекту](docs/PROJECT_GUIDE.md).

## Установка

```bash
# Клонировать репозиторий
git clone https://github.com/daniyalbazarbek/JobFinder.git
cd JobFinder
```

### Вариант 1: через скрипт

```bash
./setup.sh
```

Скрипт `setup.sh` автоматически:

1. **Проверяет инструменты** — Docker и Docker Compose
2. **Копирует `.env.example` → `.env`** (если `.env` ещё не существует)
3. **Собирает и запускает Docker-контейнеры** — app, nginx и mysql
4. **Ждёт готовности MySQL** — опрашивает порт 3306 до успешного ответа
5. **Устанавливает PHP-зависимости** — Composer запускается внутри контейнера
6. **Настраивает права** — только для `storage` и `bootstrap/cache`
7. **Генерирует APP_KEY** — `php artisan key:generate` (если пусто)
8. **Запускает миграции** — `php artisan migrate --force` внутри контейнера
9. **Настраивает JWT** — публикует `config/jwt.php` и генерирует `JWT_SECRET`, если он отсутствует
10. **Устанавливает Node-зависимости и собирает frontend** в отдельном контейнере
11. **Сбрасывает кэш конфигурации** и перезапускает контейнер приложения
12. **Проверяет JWT и HTTP-ответ приложения**
13. **Выводит статус контейнеров** — `docker compose ps`

### Вариант 2: через Makefile

```bash
make setup
```

Команда `make setup` выполнит:

1. **Копирует `.env.example` → `.env`** (если `.env` ещё не существует)
2. **Собирает и запускает Docker-контейнеры** — `docker compose up -d --build`
3. **Ждёт готовности MySQL** — опрашивает порт 3306 до успешного ответа
4. **Устанавливает PHP-зависимости** — `composer install` внутри контейнера
5. **Настраивает права** — только для `storage` и `bootstrap/cache`
6. **Генерирует APP_KEY** — `php artisan key:generate` (если пусто)
7. **Запускает миграции** — `php artisan migrate --force` (внутри контейнера)
8. **Настраивает JWT** — публикует конфигурацию и генерирует `JWT_SECRET`, если он отсутствует
9. **Устанавливает Node-зависимости и собирает frontend** — `npm ci` и `npm run build` в отдельном контейнере
10. **Сбрасывает кэш**, перезапускает контейнер приложения и проверяет JWT secret
11. **Проверяет HTTP-ответ приложения** и выводит статус контейнеров

> После выполнения `./setup.sh` или `make setup` контейнеры запускаются автоматически, поэтому команду
`docker compose up -d` выполнять не требуется.

## JWT

Команды `./setup.sh` и `make setup` автоматически:

1. Публикуют конфигурацию пакета в `config/jwt.php`, если файл ещё не существует.
2. Генерируют `JWT_SECRET` в `.env`, если значение отсутствует или пустое.
3. Очищают кэш конфигурации Laravel.
4. Перезапускают контейнер `app` и проверяют, что Laravel видит секрет.

Запускайте скрипт с точным именем файла:

```bash
./setup.sh
```

Если Laravel показывает `Tymon\JWTAuth\Exceptions\JWTException: Secret is not set`, выполните:

```bash
docker compose exec -T app php artisan jwt:secret --force
docker compose exec -T app php artisan config:clear
docker compose restart app
```

Затем убедитесь, что в `.env` появилась непустая строка `JWT_SECRET=...`, и обновите страницу. Старую страницу ошибки в браузере можно обновить через `Cmd+Shift+R` на macOS или `Ctrl+Shift+R` на Windows/Linux.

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
