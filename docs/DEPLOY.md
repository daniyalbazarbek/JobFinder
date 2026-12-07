# Деплой на VPS (Ubuntu)

Пошаговый выпуск приложения на боевой сервер. Деплой выполняется **git pull на сервере** + Docker-стек из `docker-compose.prod.yml` (HTTP по IP, без TLS — см. Этап 8).

Файлы деплоя:

| Файл | Назначение |
|---|---|
| `docker-compose.prod.yml` | боевой стек: nginx (порт 80), PHP-FPM, MySQL **без публичного порта**, worker очередей, scheduler, node (сборка ассетов) |
| `.env.production.example` | шаблон боевого окружения |
| `deploy/setup.sh` | первичная установка (после клона) |
| `deploy/update.sh` | обновление (после `git pull`) |
| `docker/nginx/prod.conf` | nginx-конфиг для прода |

Dev-окружение (`docker-compose.yml`, порт 8000) не затрагивается.

---

## Этап 0. Подготовка сервера

Нужен Ubuntu 22.04/24.04, root-доступ (или sudo), исходящий доступ в интернет.

```bash
apt update && apt upgrade -y

# UFW: открываем только SSH и HTTP
apt install -y ufw
ufw allow 22/tcp
ufw allow 80/tcp
ufw enable

# Swap (для VPS с 1 ГБ RAM и меньше — иначе сборка может упасть по памяти)
free -h | grep -q Swap || \
  { fallocate -l 2G /swapfile && chmod 600 /swapfile && mkswap /swapfile && swapon /swapfile && echo '/swapfile none swap sw 0 0' >> /etc/fstab; }
```

Проверка: `ufw status`, `free -h`.

---

## Этап 1. Установка Docker

```bash
apt install -y ca-certificates curl git
install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
chmod a+r /etc/apt/keyrings/docker.asc

echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] \
  https://download.docker.com/linux/ubuntu $(. /etc/os-release && echo $VERSION_CODENAME) stable" \
  > /etc/apt/sources.list.d/docker.list

apt update
apt install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin

# чтобы не требовать sudo для docker
usermod -aG docker $USER
```

Проверка (после `exit` и повторного входа, либо `newgrp docker`):

```bash
docker --version && docker compose version
```

---

## Этап 2. Клонирование проекта

Доступ к приватному репозиторию настраивается вручную (SSH-ключ в GitLab → Deploy Key, либо токен):

```bash
cd /opt
git clone git@gitlab.com:stazhirovka-2025/hh.git
cd hh
```

Проверка: `git log --oneline -1`.

---

## Этап 3. Боевое окружение (.env)

```bash
cp .env.production.example .env
nano .env        # или vim
chmod 644 .env   # обязательно: PHP-FPM работает от www-data и должен уметь читать .env
```

> ⚠️ **Не ставьте `chmod 600` на `.env`.** Веб-процесс (`www-data`) в контейнере не сможет его прочитать: Laravel не увидит переменные окружения и в вебе уйдёт на дефолты из `config/*.php` (например, `DB_CONNECTION` → sqlite → **500 на всех страницах**), при этом `php artisan ...` от root будет работать — и вы увидите «противоречивую» картину. Симптом в логе: `Database file at path [/var/www/database/database.sqlite] does not exist`.

Обязательно проверьте:

- `APP_URL=http://<IP_ВАШЕГО_VPS>` — наружу всегда по HTTP (сейчас), внутренние ссылки/письма строятся от него;
- `APP_DEBUG=false` — **никогда не `true` на публичном сервере** (иначе в ответах видно код и переменные);
- `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_ROOT_PASSWORD` — замените плейсхолдеры.

> `DB_ROOT_PASSWORD` используется только `docker-compose.prod.yml` для инициализации MySQL. Порт 3306 наружу не публикуется, доступ к БД есть только из контейнеров.

Остальные ключи (`APP_KEY`, `JWT_SECRET`) генерируются автоматически на Этапе 4.

---

## Этап 4. Первичный запуск

```bash
./deploy/setup.sh
```

Что делает скрипт (можно воспроизвести вручную):

1. проверяет наличие Docker и `.git` (запускать **из каталога репозитория**);
2. создаёт `.env` из `.env.production.example`, если его нет; автоматически подставляет случайные `DB_PASSWORD`/`DB_ROOT_PASSWORD` и внешний IP в `APP_URL`, если там плейсхолдеры; ставит `chmod 644` (читаем для `www-data`);
3. `docker compose -f docker-compose.prod.yml up -d --build` — сборка PHP-образа и запуск контейнеров;
4. ждёт готовности MySQL ( healthcheck контейнера `mysql` );
5. `composer install --optimize-autoloader` внутри контейнера (с dev-зависимостями: фабрикам сидеров нужен `faker`, а `php artisan test` тоже остаётся доступен);
6. создаёт/правит права на `storage` и `bootstrap/cache`;
7. `php artisan key:generate` — генерация `APP_KEY`;
8. `php artisan migrate --force` — схема БД;
9. `php artisan db:seed --force` — **UsersSeeder + демо-данные** (пользователи, компании, вакансии, резюме, отклики из фабрик `DatabaseSeeder`);
10. `php artisan vacancies:import-hh-rss --limit=200` — импорт публичных вакансий hh.kz (не критичен: при отсутствии сети шаг пропускается с предупреждением);
11. `php artisan jwt:secret --force` — генерация `JWT_SECRET` (`config/jwt.php` уже в репозитории, публикация не нужна);
12. `npm ci && npm run build` в контейнере `node` — сборка Vite-ассетов в `public/build` (скрипт **падает, если не появился `public/build/manifest.json`**);
13. `config:cache`, `route:cache`, `view:cache` — кеширование;
14. рестарт контейнера `app` и проверки: JWT-секрет виден Laravel + HTTP-запросы `http://nginx/`, `http://nginx/build/manifest.json` и `http://nginx/api/vacancies` (последний дополнительно проверяет, что БД доступна из веб-процесса).

Ожидаемый финал:

```
[OK]  Установка завершена!
      URL:          http://<IP_VPS>
```

---

## Этап 5. Проверка

```bash
curl -I http://<IP_VPS>/                        # HTTP 200/302, не 500
docker compose -f docker-compose.prod.yml ps     # все контейнеры Up (healthy у mysql)
docker compose -f docker-compose.prod.yml logs -f app nginx
```

Проверка в браузере: открыть `http://<IP_VPS>/`, залогиниться тестовым пользователем из сидера, посмотреть вакансии/резюме, переключить язык.

Полезные команды (Makefile):

```bash
make ps-prod        # состояние контейнеров
make logs-prod      # логи в реальном времени
make db-prod        # консоль MySQL
make shell-prod     # shell в контейнере app
```

---

## Этап 6. Обновления

```bash
cd /opt/hh
git pull --ff-only
./deploy/update.sh              # обычное обновление
./deploy/update.sh --seed       # + повторный запуск сидеров (перезаписывает демо-данные!)
./deploy/update.sh --import-hh  # + импорт публичных вакансий hh.kz
./deploy/update.sh --no-pull    # код обновлён вручную, скрипт только собирает/мигрирует
```

`update.sh` последовательно: `git pull` → `up -d [--build]` (пересборка только если менялись `docker/`/`docker-compose.prod.yml`) → `composer install` → `migrate --force` → сборка ассетов (только если менялись `package*.json`, `resources/`, `vite/tailwind/postcss.config.js`) → `config/route/view:cache` → рестарт `app` → HTTP-проверка.

> ⚠️ `--seed` запускает `db:seed` с фабриками: на живой базе это создаст новых пользователей/вакансии и может перезаписать данные. На боевом сервере используйте осознанно.

---

## Этап 7. Эксплуатация

### Логи

```bash
docker compose -f docker-compose.prod.yml logs -f --tail=200 app
docker compose -f docker-compose.prod.yml logs -f --tail=200 nginx mysql
ls -l storage/logs/      # Laravel-логи
```

### Бэкап базы (cron)

```bash
mkdir -p /var/backups/hh
cat > /usr/local/bin/hh-backup.sh <<'EOF'
#!/usr/bin/env bash
set -euo pipefail
cd /opt/hh
TS=$(date +%F_%H%M)
docker compose -f docker-compose.prod.yml exec -T mysql \
  sh -c 'mysqldump -u$MYSQL_USER -p$MYSQL_PASSWORD $MYSQL_DATABASE' \
  | gzip > /var/backups/hh/db_${TS}.sql.gz
find /var/backups/hh -name 'db_*.sql.gz' -mtime +7 -delete
EOF
chmod +x /usr/local/bin/hh-backup.sh

# ежедневно в 03:00
(crontab -l 2>/dev/null | grep -v hh-backup; echo '0 3 * * * /usr/local/bin/hh-backup.sh') | crontab -
```

Восстановление:

```bash
gunzip -c /var/backups/hh/db_YYYY-MM-DD_HHMM.sql.gz | \
  docker compose -f docker-compose.prod.yml exec -T mysql \
  sh -c 'mysql -u$MYSQL_USER -p$MYSQL_PASSWORD $MYSQL_DATABASE'
```

### Откат на прошлый релиз

```bash
git log --oneline -10
git checkout <коммит>          # или: git reset --hard <коммит>
./deploy/update.sh --no-pull   # пересобрать/применить миграции
```

Миграции «назад» откатываются только если в коммите есть down-миграции: `php artisan migrate:rollback`. Иначе восстанавливайте БД из бэкапа.

---

## Этап 8. Переход на HTTPS (позже, по желанию)

Сейчас приложение работает по **HTTP** — это нормально для приватного демо по IP, но:

- JWT-cookie `jwt_token` ставится в `AuthController::authenticatedResponse()` с флагом `$request->isSecure()` (`app/Http/Controllers/Web/AuthController.php:70`). При HTTP он всегда `false`, то есть cookie **без** флага `Secure`: браузер отдаёт её и по незащищённому каналу, её может перехватить тот, кто контролирует сеть клиента.
- Как только появится HTTPS, `isSecure()` вернёт `true` **автоматически** — переписывать код не нужно. Достаточно один раз перелогиниться, чтобы выдалась новая cookie с `Secure`.

Как включить (домен → Let's Encrypt):

1. Домен указывает A-записью на IP сервера.
2. На хосте: `apt install -y certbot`; `certbot certonly --standalone -d example.com` (остановите nginx на 80 время выпуска, либо используйте webroot).
3. В `docker-compose.prod.yml` пробросьте сертификаты в nginx-контейнер и откройте 443:

```yaml
  nginx:
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - .:/var/www
      - ./docker/nginx/prod.conf:/etc/nginx/conf.d/default.conf:ro
      - /etc/letsencrypt:/etc/letsencrypt:ro
```

4. Добавьте `server { listen 443 ssl; ... }` в `docker/nginx/prod.conf` (копия текущего server-блока + ssl-директивы) и внутри него:

```nginx
fastcgi_param HTTPS on;
```

   Эта строка заставляет Laravel считать запрос защищённым (иначе `isSecure()` останется `false`, т.к. nginx по FastCGI не пробрасывает схему по умолчанию).
5. Редирект 80 → 443: `return 301 https://$host$request_uri;`.
6. В `.env`: `APP_URL=https://example.com`, затем `./deploy/update.sh --no-pull` (пересоздаст кеш).
7. Если позже появится внешний прокси (Cloudflare/балансировщик) перед nginx — добавьте в `bootstrap/app.php`:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->trustProxies(at: '*');   // или конкретный IP прокси
    // ...остальное
})
```

   чтобы Laravel доверял заголовку `X-Forwarded-Proto` и `isSecure()` снова работал правильно.

---

## Частые проблемы

| Симптом | Причина / решение |
|---|---|
| `error while loading shared libraries` / OOM при сборке | мало RAM — добавьте swap (Этап 0) или увеличьте VPS |
| `port is already allocated` | занят 80-й порт (`ss -lntp \| grep :80`), освободите или поменяйте маппинг |
| Белая страница / 500 | `docker compose -f docker-compose.prod.yml logs app` и `tail -n 100 storage/logs/laravel.log`; обычно права на `storage` или пустой `APP_KEY` |
| **500 в вебе, но `artisan` от root работает**; в логе `Database file at path [/var/www/database/database.sqlite] does not exist` | `.env` не читается веб-процессом (`chmod 600 root:root`, а FPM работает от `www-data`) → Laravel не видит переменных и берёт дефолты из конфига. Лечение: `chmod 644 .env`, затем `php artisan config:cache` и рестарт `app` |
| `Class "Faker\Factory" not found` при `db:seed` | сидеры/фабрики требуют dev-зависимости: `docker compose -f docker-compose.prod.yml exec -T --user $(id -u):$(id -g) -e COMPOSER_HOME=/tmp/composer app composer install --no-interaction` (без `--no-dev`) |
| Ошибка не попадает в `storage/logs/laravel.log` | права на лог: `... exec -T app chmod -R a+rwX storage bootstrap/cache` (файл, созданный от root с `644`, не пишется из `www-data`) |
| Ассеты 404 (`/build/assets/...`) | не собраны: `docker compose -f docker-compose.prod.yml run --rm --no-deps node npm ci && ... node npm run build` |
| `No application encryption key` | пуст `APP_KEY`: `docker compose -f docker-compose.prod.yml exec -T app php artisan key:generate --force` |
| `JWT secret is not configured` | пуст `JWT_SECRET`: `... exec -T app php artisan jwt:secret --force` |
| Ошибки 413 при загрузке | увеличьте `client_max_body_size` в `docker/nginx/prod.conf` |
| После `git pull` старый код | `./deploy/update.sh` не запущен, либо контейнеры не перезапущены |
| Миграция упала | `... exec -T app php artisan migrate:status`; восстановите БД из бэкапа при необходимости |
| `route:cache`: `Another route has already been assigned name [...]` | в `routes/*.php` два маршрута с одинаковым `->name()` — переименуйте один (все API-маршруты имеют префикс `api.`) |
| Тесты на сервере | ⚠️ **Не запускайте `php artisan test` на боевом сервере.** С кешированным конфигом (`config:cache`) тесты видят боевую БД и `session=database` вместо `array` из `phpunit.xml` — часть тестов падает ложно (`assertDatabaseCount` видит боевые строки, возможны 419). Данные тесты не стирают (проверено: записи попадают в транзакции и откатываются), но результат недостоверен. Гоняйте тесты локально (`php artisan test`) или в CI |

---

## Краткая шпаргалка

```bash
# первый запуск
cd /opt/hh && cp .env.production.example .env && nano .env && ./deploy/setup.sh

# обновление
cd /opt/hh && git pull && ./deploy/update.sh

# статус / логи
make ps-prod && make logs-prod

# бэкап
/usr/local/bin/hh-backup.sh

# после обновления можно импортировать публичные вакансии hh.kz
make import-hh-prod
```
