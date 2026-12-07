# JobFinder: руководство по проекту

## Оглавление

1. [О проекте](#о-проекте)
2. [Пользователи и возможности](#пользователи-и-возможности)
3. [Бизнес-сценарии и правила](#бизнес-сценарии-и-правила)
4. [Технологический стек](#технологический-стек)
5. [Архитектура](#архитектура)
6. [Структура репозитория](#структура-репозитория)
7. [Модель данных](#модель-данных)
8. [Web-интерфейс](#web-интерфейс)
9. [REST API](#rest-api)
10. [Аутентификация и авторизация](#аутентификация-и-авторизация)
11. [Локализация](#локализация)
12. [Установка и запуск](#установка-и-запуск)
13. [Переменные окружения](#переменные-окружения)
14. [Docker-инфраструктура](#docker-инфраструктура)
15. [Миграции и демонстрационные данные](#миграции-и-демонстрационные-данные)
16. [Frontend](#frontend)
17. [Тестирование и качество кода](#тестирование-и-качество-кода)
18. [Известные ограничения](#известные-ограничения)
19. [Как расширять проект](#как-расширять-проект)
20. [Справочник команд](#справочник-команд)

## О проекте

**JobFinder** — учебная платформа поиска работы, похожая на упрощенную версию hh.kz. Проект объединяет серверный Blade-интерфейс и JSON API над одной предметной областью и общими сервисами.

Платформа решает две основные задачи:

- соискатель создает резюме, ищет вакансии и отправляет отклики;
- работодатель представляет компанию, публикует вакансии и обрабатывает отклики.

Без регистрации посетитель может просматривать главную страницу, список компаний и каталог активных вакансий. После входа пользователь попадает в кабинет, соответствующий его роли.

### Основные возможности

- регистрация и вход с JWT-аутентификацией;
- отдельные роли работодателя и соискателя;
- компании и вакансии работодателей;
- поиск вакансий по тексту и местоположению;
- резюме соискателя с динамическими опытом работы и образованием;
- избранные вакансии и персональные рекомендации с процентом совпадения;
- стажировки и обычные вакансии в едином каталоге;
- академический профиль студента и матчинг по нему;
- каталог студентов и приглашения от head hunter;
- импорт публичных вакансий hh.kz из RSS (read-only, со ссылкой на оригинал);
- отклики с сопроводительным письмом;
- чат соискателя и работодателя по каждому отклику;
- уведомления о смене статуса отклика и новых сообщениях в кабинете и по email;
- подтверждение email;
- обработка откликов работодателем;
- архивирование вакансий и защита от удаления вакансий с откликами;
- публичные страницы компаний;
- Web UI на Blade и REST API;
- интерфейс и API на русском, казахском и английском языках;
- Docker-окружение для локальной разработки;
- тесты на PHPUnit с изолированной SQLite-базой.

## Пользователи и возможности

Роли определены enum `app/Enums/UserRole.php`.

| Пользователь | Роль | Возможности |
|---|---|---|
| Посетитель | Нет | Смотреть активные вакансии, компании и публичные страницы, искать вакансии, зарегистрироваться или войти |
| Соискатель | `applicant` | Создать и редактировать свое резюме, откликаться на активные вакансии, смотреть свои отклики |
| Работодатель | `employer` | Управлять своей компанией и вакансиями, смотреть резюме и отклики, менять статусы откликов |

Доступ ограничивается тремя независимыми механизмами:

1. `auth:api` проверяет JWT.
2. Middleware `role:employer` или `role:applicant` проверяет роль.
3. Policies проверяют владение конкретной компанией, вакансией, резюме или откликом.

## Бизнес-сценарии и правила

### Регистрация соискателя

1. Пользователь выбирает роль `applicant`.
2. Система создает пользователя и хеширует пароль.
3. JWT выдается сразу после регистрации.
4. В Web-версии токен сохраняется в HttpOnly-cookie.
5. Пользователь перенаправляется в кабинет соискателя.

### Регистрация работодателя

1. Пользователь выбирает роль `employer`.
2. Web-форма требует название компании.
3. Пользователь и компания создаются в одной транзакции.
4. После выдачи JWT пользователь попадает в кабинет работодателя.

API-регистрация принимает только поля пользователя. Поэтому работодатель, зарегистрированный через API, создает компанию отдельным запросом `POST /api/companies`.

### Работа с резюме

- База данных разрешает только одно резюме на пользователя: на `resumes.user_id` установлен уникальный индекс.
- `user_id` назначается сервером и берется из текущего пользователя.
- Web-форма принимает навыки строкой через запятую; сервис удаляет пробелы, пустые и повторяющиеся значения.
- Для нового резюме сервер устанавливает `experience_years = 0`, `currency = KZT` и `is_active = true`, если применим соответствующий Web-сценарий.
- Заполненность рассчитывается по описанию, телефону, городу, опыту, образованию, навыкам и ожидаемой зарплате.
- К резюме можно прикрепить один PDF-файл: он сохраняется на диске из `FILESYSTEM_DISK` (по умолчанию приватный `local`), путь кладётся в `file_path`, исходное имя — в `file_name`. Оба поля не входят в `$fillable`: их записывает только `ResumeService`.
- Новая загрузка заменяет предыдущий файл, старый удаляется с диска; флажок `remove_file` удаляет файл без загрузки нового; удаление резюме тоже удаляет файл (событие `deleting` в модели).
- Скачивание идёт только через контроллер (`resumes.file.download` / `api.resumes.file.download`): сначала `auth:api`, затем `role:applicant,employer`, затем политика `ResumePolicy::downloadFile`, которая пускает владельца и любого работодателя. Публичная ссылка и `php artisan storage:link` не используются.
- Ограничения файла: только PDF, до 5 МБ (`mimes:pdf|max:5120`). Чтобы запрос прошёл, `client_max_body_size` в nginx и `upload_max_filesize`/`post_max_size` в PHP должны быть не меньше.
- Файлы нельзя передать в JSON: Web-форма отправляется как `multipart/form-data`, API-клиент тоже должен слать multipart и заголовок `Accept: application/json`, иначе ошибки валидации вернутся редиректом, а не `422`.

### Публикация вакансии

- Вакансия создается только для компании текущего работодателя.
- `company_id` назначается сервером.
- В Web-сценарии валюта принудительно устанавливается в `KZT`, а вакансия публикуется активной.
- Публичный каталог и публичная карточка показывают только активные вакансии.

Типы занятости из `app/Enums/EmploymentType.php`:

| Значение | Смысл |
|---|---|
| `full_time` | Полная занятость |
| `part_time` | Частичная занятость |
| `contract` | Контракт |
| `internship` | Стажировка |

### Поиск вакансий

Каталог поддерживает два параметра:

- `search` — поиск по названию вакансии, описанию и названию компании;
- `location` — фильтр по местоположению.

Фильтры можно сочетать. Значения сохраняются в ссылках пагинации. Запрос строится в `app/Repositories/Eloquent/VacancyRepository.php`.

### Отправка отклика

При создании отклика сервер проверяет, что:

- пользователь является соискателем;
- у пользователя есть резюме;
- вакансия существует и активна;
- пользователь еще не откликался на эту вакансию.

Поля `user_id`, `resume_id` и начальный статус нельзя выбирать на стороне клиента. Начальный статус всегда `pending`. Уникальный индекс по паре `vacancy_id + user_id` дополнительно защищает от повторного отклика на уровне БД.

### Обработка отклика

Статусы определены в `app/Enums/ApplicationStatus.php`:

| Статус | Назначение |
|---|---|
| `pending` | Новый отклик |
| `reviewed` | Отклик просмотрен |
| `accepted` | Кандидат принят |
| `rejected` | Кандидату отказано |

Работодатель должен видеть и изменять только отклики на вакансии своей компании. Проверка владения выполняется policy для отклика.

### Чат по отклику

На каждый отклик создаётся один диалог между соискателем и владельцем компании. Создание диалога идёт через `GET /applications/{application}/chat`: сервер сам определяет участников по отклику и не принимает `applicant_id` или `employer_id` от клиента.

- писать можно сразу после отклика, независимо от его статуса;
- доступ к диалогу имеют только его два участника (`ConversationPolicy`);
- список диалогов и непрочитанные сообщения показываются в разделе «Сообщения»;
- новые сообщения подгружаются AJAX-опросом `GET /messages/{conversation}/feed` каждые 7 секунд, без WebSocket;
- история переписки загружается страницами по 50 сообщений через `GET /messages/{conversation}/history`;
- отправка сообщения работает и без JavaScript: обычный `POST` с редиректом;
- на новое сообщение получателю отправляется уведомление в кабинет и email (если включено в профиле); уведомление ставится в очередь;
- сообщение хранит `read_at`, поэтому непрочитанные считаются отдельно для каждого получателя;
- текст сообщения ограничен 2000 символами и выводится с экранированием.

### Стажировки и матчинг студентов

- В `vacancies` есть `opportunity_type`: `job` или `internship`.
- Для стажировок хранятся длительность, стипендия, дедлайн, требования к курсу и специальности, количество мест, формат и язык.
- Студент может заполнить академический профиль в резюме: вуз, факультет, специальность, курс, год выпуска, GPA, интересы, языки и доступность.
- Флаг `open_to_offers` открывает профиль студента для каталога head hunter.
- Рекомендации стажировок учитывают навыки, академические интересы, специальность, город/формат и язык.
- Head hunter может открыть каталог студентов, увидеть процент совпадения и отправить приглашение откликнуться. Чат по-прежнему открывается только после отклика.

### Импорт вакансий hh.kz

- Публичный RSS hh.kz не требует токена: `https://hh.kz/search/vacancy/rss?area=40`.
- Команда `php artisan vacancies:import-hh-rss --limit=200` собирает несколько RSS-запросов, дедуплицирует по `external_id` и сохраняет вакансии с `source=hh`, `is_external=true`.
- Внешние вакансии read-only: показываются в каталоге с бейджем `hh.kz`, ведут на оригинал, не принимают локальные отклики и не открывают чат.
- Scheduler запускает импорт ежечасно через `php artisan schedule:work` (контейнер `scheduler`).
- Настройки: `HH_RSS_ENABLED`, `HH_RSS_URL`, `HH_RSS_QUERIES`, `HH_RSS_IMPORT_LIMIT`, `HH_USER_AGENT`.
- Для production лучше использовать официальный HH API с токеном; RSS остаётся fallback для демо.

## Технологический стек

### Backend

- PHP 8.2 или новее;
- Laravel 12;
- Eloquent ORM;
- `tymon/jwt-auth` для JWT;
- Laravel Sanctum установлен как зависимость, но не используется как основной механизм аутентификации;
- Dedoc Scramble установлен для генерации документации API;
- PHPUnit 11;
- Laravel Pint.

### Frontend

- Blade;
- Tailwind CSS 3;
- Vite 6;
- Axios;
- PostCSS и Autoprefixer.

### Инфраструктура

- PHP 8.3 FPM в собственном Docker-образе;
- Nginx Alpine;
- MySQL 8.0;
- Node.js 22 Alpine для сборки ассетов;
- Docker Compose и Makefile.

## Архитектура

Основной поток запроса выглядит так:

```text
HTTP request
  -> Route
  -> Middleware
  -> Controller
  -> FormRequest validation
  -> Domain Service
  -> Repository interface
  -> Eloquent/JWT repository
  -> Model or auth guard
  -> Blade View or API Resource
  -> HTTP response
```

### Слои

**Routes** определяют URI, HTTP-метод и middleware. Web и API маршруты разделены между `routes/web.php` и `routes/api.php`.

**Controllers** отвечают за HTTP: получают проверенные данные, вызывают сервисы, применяют policies и формируют redirect, View, cookie или JSON Resource.

**Form Requests** содержат правила валидации. Web- и API-формы разделены там, где их контракты отличаются.

**Services** реализуют бизнес-сценарии. Например, `ApplicationService::submitApplication()` определяет резюме текущего пользователя, исключает повторный отклик и назначает серверные поля.

**Repositories** содержат запросы к данным. Интерфейсы расположены в `app/Repositories/Interfaces`, Eloquent-реализации — в `app/Repositories/Eloquent`, JWT-адаптер — в `app/Repositories/Jwt`.

**Models** описывают Eloquent-связи и casts. Доменные значения ролей, статусов и типов занятости представлены backed enum из `app/Enums`.

**Resources** задают стабильное представление API-ответов и добавляют локализованные подписи enum-полей.

### Внедрение зависимостей

Связи интерфейсов с реализациями зарегистрированы в `app/Providers/AppServiceProvider.php`:

```text
AuthRepositoryInterface        -> JwtAuthRepository
UserRepositoryInterface        -> UserRepository
CompanyRepositoryInterface     -> CompanyRepository
ResumeRepositoryInterface      -> ResumeRepository
VacancyRepositoryInterface     -> VacancyRepository
ApplicationRepositoryInterface -> ApplicationRepository
```

При добавлении нового репозитория необходимо создать интерфейс, реализацию и binding в этом provider.

### Общая бизнес-логика Web и API

Web- и API-контроллеры являются разными транспортными слоями, но используют одни сервисы. Это позволяет не дублировать правила владения, серверные значения по умолчанию и проверки домена.

## Структура репозитория

```text
app/
  Enums/                    роли, статусы, типы занятости
  Http/
    Controllers/Api/        JSON API
    Controllers/Web/        Blade/Web интерфейс
    Middleware/             JWT-cookie, локаль, роли, redirect
    Requests/               валидация входящих данных
    Resources/              представление JSON-ответов
  Models/                   Eloquent-модели
  Policies/                 авторизация действий над моделями
  Providers/                bindings контейнера Laravel
  Repositories/
    Interfaces/             контракты доступа к данным
    Eloquent/               запросы Eloquent
    Jwt/                    адаптер JWT guard
  Services/                 бизнес-сценарии (`ResumeService`, `ResumeFileService` — хранение PDF)
bootstrap/app.php           маршрутизация, middleware и API-ошибки
config/                     конфигурация Laravel и JWT
database/
  factories/                генераторы тестовых данных
  migrations/               структура БД
  seeders/                  demo-данные
docker/                     Dockerfile PHP и конфигурация Nginx
lang/                       переводы ru, kk и en
resources/
  css/                      Tailwind entrypoint
  js/                       Vite/Axios entrypoint
  views/                    Blade-шаблоны
routes/
  api.php                   REST API
  web.php                   Web UI
tests/                      Unit и Feature тесты
```

## Модель данных

```mermaid
erDiagram
    USER ||--o| COMPANY : owns
    USER ||--o| RESUME : creates
    USER ||--o{ APPLICATION : submits
    COMPANY ||--o{ VACANCY : publishes
    VACANCY ||--o{ APPLICATION : receives
    RESUME ||--o{ APPLICATION : attached_to
    APPLICATION ||--o| CONVERSATION : starts
    CONVERSATION ||--o{ MESSAGE : contains
    USER ||--o{ MESSAGE : sends

    USER {
        bigint id PK
        string name
        string email UK
        string password
        string role
        string phone
        string avatar_url
    }
    COMPANY {
        bigint id PK
        bigint user_id FK
        string name
        text description
        string website
        string logo_url
        string location
    }
    VACANCY {
        bigint id PK
        bigint company_id FK
        string title
        text description
        decimal salary_from
        decimal salary_to
        string currency
        string employment_type
        string location
        boolean is_active
    }
    RESUME {
        bigint id PK
        bigint user_id FK, UK
        string file_path
        string file_name
        string title
        text summary
        string phone
        string city
        integer experience_years
        text education
        json skills
        decimal expected_salary
        string currency
        boolean is_active
    }
    APPLICATION {
        bigint id PK
        bigint vacancy_id FK
        bigint user_id FK
        bigint resume_id FK
        text cover_letter
        string status
    }
    CONVERSATION {
        bigint id PK
        bigint application_id FK, UK
        bigint applicant_id FK
        bigint employer_id FK
        timestamp last_message_at
    }
    MESSAGE {
        bigint id PK
        bigint conversation_id FK
        bigint sender_id FK
        text body
        timestamp read_at
    }
```

### User

Модель: `app/Models/User.php`.

- email уникален;
- пароль хешируется автоматически;
- `role` преобразуется в `UserRole`;
- модель реализует `JWTSubject`;
- связи: компания, резюме и отклики.

### Company

Модель: `app/Models/Company.php`.

- принадлежит пользователю-работодателю;
- содержит название, описание, сайт, URL логотипа и местоположение;
- имеет много вакансий;
- удаляется каскадно вместе с владельцем.

### Vacancy

Модель: `app/Models/Vacancy.php`.

- принадлежит компании;
- содержит описание, зарплатный диапазон, валюту, тип занятости и местоположение;
- `employment_type` преобразуется в `EmploymentType`;
- `is_active` определяет видимость в публичном каталоге;
- имеет много откликов.

### Resume

Модель: `app/Models/Resume.php`.

- принадлежит соискателю;
- содержит контакты, опыт, образование, навыки и зарплатные ожидания;
- навыки хранятся как JSON-массив;
- уникальность `user_id` ограничивает пользователя одним резюме;
- может использоваться в нескольких откликах;
- `has_file` — виртуальный атрибут: есть ли прикреплённый PDF;
- поля `file_path` и `file_name` не входят в `$fillable` и заполняются только сервисом;
- скачать PDF может только владелец резюме или работодатель, получивший отклик от этого соискателя.

### Application

Модель: `app/Models/Application.php`.

- связывает вакансию, соискателя и его резюме;
- содержит необязательное сопроводительное письмо;
- `status` преобразуется в `ApplicationStatus`;
- уникальная пара `vacancy_id + user_id` запрещает повторный отклик;
- внешние ключи настроены на каскадное удаление.

### Conversation

Модель: `app/Models/Conversation.php`.

- принадлежит отклику, уникальность `application_id` гарантирует один диалог на отклик;
- хранит `applicant_id` и `employer_id`, назначенных сервером;
- `last_message_at` используется для сортировки списка диалогов;
- участник определяется методом `isParticipant()`, собеседник — `counterpartFor()`.

### Message

Модель: `app/Models/Message.php`.

- принадлежит диалогу и пользователю-отправителю;
- `body` — текст сообщения, ограничен 2000 символами на уровне FormRequest;
- `read_at` заполняется, когда получатель открывает диалог или загружает новые сообщения;
- при удалении диалога сообщения удаляются каскадно.

## Web-интерфейс

### Публичные маршруты

| Метод | URI | Назначение |
|---|---|---|
| `GET` | `/` | Главная страница |
| `POST` | `/locale/{locale}` | Смена языка |
| `GET` | `/vacancies` | Каталог и поиск вакансий |
| `GET` | `/internships` | Каталог стажировок для студентов |
| `GET` | `/vacancies/{vacancy}` | Карточка активной вакансии или стажировки |
| `GET` | `/companies` | Каталог компаний |
| `GET` | `/employers` | Информационная страница для работодателей |
| `GET` | `/help`, `/contacts`, `/terms` | Информационные страницы |

### Маршруты для гостей

Эти маршруты используют `guest:api`.

| Метод | URI | Назначение |
|---|---|---|
| `GET` | `/login` | Форма входа |
| `POST` | `/login` | Вход |
| `GET` | `/register` | Форма регистрации |
| `POST` | `/register` | Регистрация |
| `GET` | `/forgot-password` | Демонстрационная форма восстановления пароля |

### Общие защищенные маршруты

| Метод | URI | Назначение |
|---|---|---|
| `POST` | `/logout` | Выход и удаление JWT-cookie |
| `GET` | `/dashboard` | Перенаправление в кабинет по роли |
| `GET` | `/messages` | Список диалогов пользователя |
| `GET` | `/messages/unread-count` | Количество непрочитанных сообщений |
| `GET` | `/messages/{conversation}` | Диалог по отклику |
| `POST` | `/messages/{conversation}` | Отправка сообщения |
| `GET` | `/messages/{conversation}/feed` | Новые сообщения для AJAX-опроса |
| `GET` | `/messages/{conversation}/history` | Более ранние сообщения |
| `GET` | `/applications/{application}/chat` | Начать или открыть чат по отклику |
| `GET` | `/notifications` | Центр уведомлений (`?filter=unread`) |
| `GET` | `/notifications/recent` | Последние уведомления для колокольчика |
| `GET` | `/notifications/unread-count` | Счётчик непрочитанных |
| `GET` | `/notifications/{notification}/open` | Отметить прочитанным и перейти по ссылке |
| `PATCH` | `/notifications/{notification}/read` | Отметить уведомление прочитанным |
| `POST` | `/notifications/read-all` | Прочитать все уведомления |
| `GET` | `/email/verify` | Страница подтверждения email |
| `POST` | `/email/verification-notification` | Повторно отправить письмо подтверждения |

### Маршруты работодателя

| Метод | URI | Назначение |
|---|---|---|
| `GET` | `/employer/dashboard` | Кабинет работодателя |
| `GET` | `/employer/vacancies/create` | Форма вакансии |
| `POST` | `/employer/vacancies` | Создание вакансии |
| `GET` | `/employer/applications` | Отклики на вакансии компании |
| `PATCH` | `/employer/applications/{application}/status` | Изменение статуса отклика |
| `GET` | `/employer/students` | Каталог студентов, открытых к предложениям |
| `POST` | `/employer/students/{resume}/invite` | Пригласить студента откликнуться |

### Маршруты соискателя

| Метод | URI | Назначение |
|---|---|---|
| `GET` | `/applicant/dashboard` | Кабинет соискателя |
| `POST` | `/vacancies/{vacancy}/apply` | Отклик на вакансию |
| `GET` | `/resume/create` | Форма резюме |
| `POST` | `/resume/create` | Создание резюме |
| `GET` | `/resume/{resume}/edit` | Редактирование своего резюме |
| `PUT` | `/resume/{resume}` | Сохранение своего резюме |
| `GET` | `/resume/{resume}/file` | Скачивание прикреплённого PDF (владелец или работодатель) |

## REST API

Все маршруты из `routes/api.php` автоматически получают префикс `/api`. При локальном Docker-запуске базовый URL равен:

```text
http://localhost:8000/api
```

Для JSON-запросов рекомендуется передавать:

```http
Accept: application/json
Content-Type: application/json
```

### Публичные endpoints

| Метод | URI | Назначение |
|---|---|---|
| `GET` | `/api/companies` | Список компаний |
| `GET` | `/api/companies/{company}` | Компания |
| `GET` | `/api/vacancies` | Список активных вакансий |
| `GET` | `/api/vacancies/{vacancy}` | Активная вакансия |
| `POST` | `/api/auth/register` | Регистрация и выдача JWT |
| `POST` | `/api/auth/login` | Вход и выдача JWT |

### JWT endpoints

Требуют `Authorization: Bearer <token>`.

| Метод | URI | Назначение |
|---|---|---|
| `POST` | `/api/auth/logout` | Инвалидация текущего токена |
| `POST` | `/api/auth/refresh` | Обновление токена |
| `GET` | `/api/auth/me` | Текущий пользователь |
| `PATCH` | `/api/auth/profile` | Изменение профиля |

### Endpoints работодателя

Требуют JWT и роль `employer`.

| Метод | URI | Назначение |
|---|---|---|
| `GET` | `/api/resumes` | Список резюме |
| `GET` | `/api/resumes/{resume}` | Резюме |
| `POST` | `/api/companies` | Создать компанию |
| `PATCH` | `/api/companies/{company}` | Изменить свою компанию |
| `DELETE` | `/api/companies/{company}` | Удалить свою компанию |
| `POST` | `/api/vacancies` | Создать вакансию |
| `PATCH` | `/api/vacancies/{vacancy}` | Изменить свою вакансию |
| `DELETE` | `/api/vacancies/{vacancy}` | Удалить свою вакансию |
| `GET` | `/api/applications` | Список откликов |
| `GET` | `/api/applications/{application}` | Отклик |
| `PATCH` | `/api/applications/{application}` | Изменить отклик |
| `DELETE` | `/api/applications/{application}` | Удалить отклик |
| `GET` | `/api/resumes/{resume}/file` | Скачать PDF резюме (для своей роли; доступ определяет политика) |

`GET /api/resumes/{resume}/file` вынесен из групп по ролям: маршрут требует только JWT и роль `applicant` или `employer`, а право на конкретное резюме проверяет `ResumePolicy::downloadFile`. Ответ — бинарный файл, а не JSON.

### Endpoints соискателя

Требуют JWT и роль `applicant`.

| Метод | URI | Назначение |
|---|---|---|
| `POST` | `/api/resumes` | Создать резюме |
| `PATCH` | `/api/resumes/{resume}` | Изменить свое резюме |
| `DELETE` | `/api/resumes/{resume}` | Удалить свое резюме |
| `POST` | `/api/applications` | Откликнуться на вакансию |

Загрузка файла в `POST /api/resumes` и `PATCH /api/resumes/{resume}` выполняется в `multipart/form-data` (JSON не подойдет) и должна сопровождаться заголовком `Accept: application/json`, иначе ошибка валидации вернется как редирект вместо `422`:

```bash
curl -X POST http://localhost:8000/api/resumes \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json" \
  -F "title=Backend Developer" \
  -F "file=@cv.pdf;type=application/pdf"
```

Флаг `remove_file=1` удаляет прикрепленный файл. В ответе `ResumeResource` появляются `has_file`, `file_name` и `file_url`.

### Регистрация через API

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H 'Accept: application/json' \
  -H 'Content-Type: application/json' \
  -d '{
    "name": "Test Applicant",
    "email": "applicant@example.com",
    "password": "password123",
    "role": "applicant",
    "phone": "+7 700 000 00 00"
  }'
```

Допустимые роли: `applicant` и `employer`. Пароль должен содержать минимум 8 символов.

Успешная регистрация возвращает HTTP `201`, пользователя, JWT и данные о сроке действия:

```json
{
  "user": {
    "id": 1,
    "name": "Test Applicant",
    "email": "applicant@example.com",
    "role": "applicant"
  },
  "access_token": "<jwt>",
  "token_type": "bearer",
  "expires_in": 3600,
  "message": "..."
}
```

Конкретный набор полей `user` сериализуется Laravel и может отличаться от сокращенного примера.

### Вход и запрос с токеном

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H 'Accept: application/json' \
  -H 'Content-Type: application/json' \
  -d '{
    "email": "applicant@example.com",
    "password": "password123"
  }'
```

```bash
curl http://localhost:8000/api/auth/me \
  -H 'Accept: application/json' \
  -H 'Authorization: Bearer <jwt>'
```

Неверные учетные данные возвращают HTTP `401`.

### Создание отклика

Перед этим у соискателя уже должно существовать резюме.

```bash
curl -X POST http://localhost:8000/api/applications \
  -H 'Accept: application/json' \
  -H 'Content-Type: application/json' \
  -H 'Authorization: Bearer <jwt>' \
  -d '{
    "vacancy_id": 10,
    "cover_letter": "Хочу присоединиться к вашей команде."
  }'
```

Успешный ответ содержит `ApplicationResource`:

```json
{
  "data": {
    "id": 15,
    "vacancy_id": 10,
    "user_id": 7,
    "resume_id": 3,
    "cover_letter": "Хочу присоединиться к вашей команде.",
    "status": "pending",
    "status_label": "В ожидании",
    "created_at": "2026-09-02T10:00:00+00:00",
    "updated_at": "2026-09-02T10:00:00+00:00"
  }
}
```

Если резюме отсутствует или отклик уже существует, API возвращает HTTP `422`. Неактивная вакансия возвращается как `404`.

### Локализация API

Язык ответа выбирается заголовком `Accept-Language`:

```bash
curl http://localhost:8000/api/vacancies \
  -H 'Accept: application/json' \
  -H 'Accept-Language: kk'
```

Ответ содержит `Content-Language`, а локализованные поля ресурсов имеют суффикс `_label`, например `employment_type_label` и `status_label`.

### Основные коды ответа

| Код | Значение |
|---|---|
| `200` | Успешное чтение или изменение |
| `201` | Ресурс создан |
| `204` | Ресурс удален без тела ответа (для endpoints, использующих этот контракт) |
| `401` | JWT отсутствует, истек или неверен |
| `403` | Роль или policy запрещает действие |
| `404` | Ресурс не найден или не должен быть публично виден |
| `422` | Ошибка валидации или нарушение бизнес-правила |

## Аутентификация и авторизация

### JWT guard

В `config/auth.php` guard по умолчанию и единственный активный guard — `api` с драйвером `jwt`. Поэтому и API, и Web используют JWT, а не стандартную session-аутентификацию Laravel.

Стандартные значения `config/jwt.php`:

- access token TTL — 60 минут;
- refresh window — 20 160 минут, или 14 дней;
- blacklist включен;
- после logout текущий токен инвалидируется.

Метод API `expires_in` возвращает срок жизни в секундах.

### JWT в Web-интерфейсе

```mermaid
sequenceDiagram
    participant Browser
    participant WebController
    participant AuthService
    participant JwtGuard
    participant Middleware as UseJwtCookie

    Browser->>WebController: POST /login
    WebController->>AuthService: login(credentials)
    AuthService->>JwtGuard: attempt(credentials)
    JwtGuard-->>AuthService: JWT
    AuthService-->>WebController: token data
    WebController-->>Browser: Set-Cookie jwt_token (HttpOnly, SameSite=Lax)
    Browser->>Middleware: GET /dashboard + cookie
    Middleware->>Middleware: Authorization = Bearer JWT
    Middleware->>JwtGuard: auth:api
    JwtGuard-->>Browser: authenticated request
```

Cookie `jwt_token`:

- недоступна JavaScript благодаря `HttpOnly`;
- использует `SameSite=Lax`;
- получает флаг `Secure`, если запрос выполняется по HTTPS;
- является session-cookie без опции «запомнить меня»;
- живет до истечения JWT при включенной опции «запомнить меня».

Middleware `app/Http/Middleware/UseJwtCookie.php` копирует JWT из cookie в `Authorization`, если Bearer-токен уже не передан явно.

### Middleware и policies

Middleware зарегистрированы в `bootstrap/app.php`:

- `SetLocale` выбирает язык;
- `UseJwtCookie` соединяет Web-cookie с JWT guard;
- `EnsureUserHasRole` доступен под alias `role`;
- `RedirectToRoleDashboard` доступен под alias `dashboard.redirect`.

Policies расположены в `app/Policies` и проверяют владение `Company`, `Vacancy`, `Resume` и `Application`.

### Рекомендации для production

- заменить все локальные пароли БД;
- хранить `APP_KEY` и `JWT_SECRET` только в секретах окружения;
- использовать HTTPS, чтобы JWT-cookie всегда имела `Secure`;
- отключить `APP_DEBUG`;
- ограничить доступ к MySQL и не публиковать порт `3306` без необходимости;
- настроить production-драйверы cache, queue, session и mail;
- проверить срок жизни JWT и политику refresh;
- выполнить отдельный security review API scoping и policies перед публичным запуском.

## Локализация

Поддерживаются три языка:

- `ru` — русский, язык по умолчанию и fallback;
- `kk` — казахский;
- `en` — английский.

Переводы находятся в `lang/ru`, `lang/kk` и `lang/en`.

Web хранит выбранный язык в HttpOnly-cookie `locale`. API читает `Accept-Language` и добавляет заголовки `Content-Language` и `Vary: Accept-Language`.

Enum сами предоставляют локализованные подписи через метод `label()`. При добавлении нового значения enum необходимо обновить переводы во всех трех языках.

## Установка и запуск

### Требования для Docker-варианта

- Docker;
- Docker Compose plugin;
- свободные порты `8000` и `3306`.

### Автоматическая установка скриптом

```bash
./setup.sh
```

Скрипт:

1. Проверяет Docker и Docker Compose.
2. Создает `.env` из `.env.example`, если файл отсутствует.
3. Собирает и запускает контейнеры.
4. Ждет MySQL.
5. Устанавливает Composer-зависимости.
6. Настраивает права `storage` и `bootstrap/cache`.
7. Генерирует `APP_KEY`, если нужно.
8. Выполняет миграции.
9. Запускает только `UsersSeeder`.
10. Публикует JWT-конфигурацию и генерирует `JWT_SECRET`, если нужно.
11. Выполняет `npm ci` и `npm run build`.
12. Очищает config cache, перезапускает приложение и выполняет проверки.

После установки приложение доступно на `http://localhost:8000`.

### Автоматическая установка через Makefile

```bash
make setup
```

Процесс почти аналогичен `setup.sh`, но `make setup` запускает общий `DatabaseSeeder`. Кроме двух фиксированных demo-пользователей он создает случайные компании, вакансии, резюме и отклики.

### Важное различие setup-команд

| Команда | Seed-данные |
|---|---|
| `./setup.sh` | Только `UsersSeeder`: два demo-пользователя и компания работодателя |
| `make setup` | Полный `DatabaseSeeder`: `UsersSeeder` плюс сгенерированные данные |

Обе команды безопасно сохраняют существующий `.env`, но миграции и сидеры изменяют базу данных.

### Локальная установка без Docker

Потребуются PHP 8.2+, Composer, Node.js/npm и доступная база данных.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Перед миграцией настройте `DB_*` в `.env`. Для одновременного запуска Laravel server, queue listener, Pail и Vite можно использовать:

```bash
composer dev
```

### Устранение ошибки JWT secret

Если появляется `Tymon\JWTAuth\Exceptions\JWTException: Secret is not set`:

```bash
docker compose exec -T app php artisan jwt:secret --force
docker compose exec -T app php artisan config:clear
docker compose restart app
```

После этого проверьте, что `JWT_SECRET` заполнен в `.env`. Не публикуйте его значение.

## Переменные окружения

Шаблон находится в `.env.example`.

### Приложение

| Переменная | Назначение |
|---|---|
| `APP_NAME` | Имя приложения |
| `APP_ENV` | Окружение, например `local` или `production` |
| `APP_KEY` | Ключ шифрования Laravel, генерируется командой `key:generate` |
| `APP_DEBUG` | Подробные ошибки; в production должно быть `false` |
| `APP_URL` | Публичный URL приложения |
| `APP_TIMEZONE` | Часовой пояс |
| `APP_LOCALE` | Язык по умолчанию |
| `APP_FALLBACK_LOCALE` | Резервный язык |

Для Docker URL по умолчанию фактически равен `http://localhost:8000`, хотя исходный `.env.example` содержит `http://localhost`.

### База данных

| Переменная | Docker-значение по умолчанию |
|---|---|
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | `mysql` |
| `DB_PORT` | `3306` |
| `DB_DATABASE` | `laravel` |
| `DB_USERNAME` | `laravel` |
| `DB_PASSWORD` | `laravel` |

Эти credentials предназначены только для локальной разработки.

### JWT

| Переменная | Назначение |
|---|---|
| `JWT_SECRET` | Секрет подписи токенов; обязателен и не должен попадать в Git |
| `JWT_TTL` | Срок жизни access token в минутах |
| `JWT_REFRESH_TTL` | Период, в котором разрешен refresh |
| `JWT_ALGO` | Алгоритм подписи |
| `JWT_BLACKLIST_ENABLED` | Инвалидация токенов после logout/refresh |
| `JWT_LEEWAY` | Допуск времени при проверке claims |

Дополнительные JWT-настройки описаны в `config/jwt.php`.

### Session, cache и queue

Локальные значения по умолчанию:

```dotenv
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

Нужные таблицы создаются стандартными миграциями Laravel. В тестах используются `array`, `array` и `sync`, поэтому внешние сервисы не требуются.

### Mail и filesystem

- `MAIL_MAILER=log` записывает письма в лог вместо отправки;
- `FILESYSTEM_DISK=local` использует локальный диск;
- AWS-переменные предусмотрены стандартной Laravel-конфигурацией, но загрузка файлов в проекте не реализована;
- `avatar_url` и `logo_url` хранят ссылки, а не загруженные файлы.

### Redis и Memcached

Стандартные переменные присутствуют. Текущая конфигурация использует MySQL для cache, session и queue. Сервис `worker` в `docker-compose.yml` запускает `php artisan queue:work`, поэтому уведомления чата, поставленные в очередь, отправляются автоматически.

## Docker-инфраструктура

| Сервис | Образ | Назначение | Порт |
|---|---|---|---|
| `app` | Собственный PHP 8.3 FPM | Laravel, Artisan, Composer | Внутренний FPM |
| `worker` | Собственный PHP 8.3 FPM | `php artisan queue:work` для писем и очередей | Нет |
| `scheduler` | Собственный PHP 8.3 FPM | `php artisan schedule:work` для импорта hh.kz | Нет |
| `nginx` | `nginx:alpine` | HTTP server | `8000:80` |
| `mysql` | `mysql:8.0` | Основная БД | `3306:3306` |
| `node` | `node:22-alpine` | npm и Vite, профиль `tools` | Нет |

Корень репозитория монтируется в `/var/www`. Данные MySQL сохраняются в volume `mysql_data`.

PHP-образ устанавливает расширения `pdo_mysql`, `mbstring`, `exif`, `pcntl`, `bcmath`, `gd` и `zip`. Nginx-конфигурация находится в `docker/nginx/default.conf`.

> `make clean` выполняет `docker compose down -v` и безвозвратно удаляет локальный volume MySQL вместе с данными.

## Миграции и демонстрационные данные

### Основные миграции

- `create_users_table` — пользователи, password reset tokens и sessions;
- `create_companies_table` — компании;
- `create_vacancies_table` — вакансии;
- `create_resumes_table` — резюме;
- `add_file_to_resumes_table` — `file_path` и `file_name` для прикрепленного PDF;
- `create_applications_table` — отклики;
- `create_favorites_table` — избранные вакансии;
- `create_notifications_table` — уведомления в кабинете;
- `create_conversations_table` — диалоги по откликам;
- `create_messages_table` — сообщения чата;
- `add_email_notifications_enabled_to_users_table` — настройка email-уведомлений;
- `create_resume_sections` — записи опыта работы и образования;
- `add_slug_to_vacancies` — ЧПУ-ссылки вида `/jobs/backend-developer-12`;
- стандартные таблицы cache, queue и failed jobs;
- personal access tokens Laravel Sanctum.

### UsersSeeder

`database/seeders/UsersSeeder.php` создает локальные demo-аккаунты:

| Роль | Email | Пароль |
|---|---|---|
| Работодатель | `admin@hh.kz` | `password` |
| Соискатель | `user@hh.kz` | `password` |

Работодателю создается компания `JobFinder Team` в Алматы.

> Эти учетные данные публичны и предназначены исключительно для локальной разработки. Их нельзя использовать в production.

### DatabaseSeeder

Дополнительно вызывает `DemoCatalogSeeder`, который создает детерминированный демонстрационный каталог:

- 3 компании с реалистичными названиями и городами;
- 8 вакансий с описаниями навыков для проверки рекомендаций;
- повторный запуск идемпотентен и не создает дубликаты.

Для очистки уже существующих тестовых объявлений используйте `php artisan demo:cleanup`: по умолчанию команда только показывает найденные записи, а с флагом `--apply` архивирует их, не удаляя пользователей, компании и отклики.

Фабрики из `database/factories` сохраняют корректные связи владения и используются как сидерами, так и тестами. Состояние `Resume::factory()->withPdfFile()` кладет на диск небольшой placeholder-PDF, чтобы демо-данные и тесты проверяли сценарий скачивания.

## Frontend

Vite entrypoints:

- `resources/css/app.css`;
- `resources/js/app.js`.

Blade-шаблоны находятся в `resources/views`. Общий layout — `resources/views/layouts/app.blade.php`. Отдельные кабинеты расположены в `resources/views/employer` и `resources/views/applicant`.

Tailwind сканирует Blade- и JavaScript-файлы согласно `tailwind.config.js`. JavaScript минимален: Axios подключается через `resources/js/bootstrap.js`, динамические секции опыта и образования вынесены в `resources/js/resume-sections.js`, а часть небольших взаимодействий реализована непосредственно в Blade-шаблонах.

Команды:

```bash
npm run dev
npm run build
```

В проекте нет отдельных npm scripts для lint или typecheck.

## Тестирование и качество кода

### Тестовое окружение

`phpunit.xml` принудительно использует:

- SQLite `:memory:`;
- `CACHE_STORE=array`;
- `SESSION_DRIVER=array`;
- `MAIL_MAILER=array`;
- `QUEUE_CONNECTION=sync`;
- отдельный тестовый `JWT_SECRET`.

Поэтому полный тестовый набор не зависит от Docker MySQL.

### Запуск тестов

```bash
php artisan test
```

Один файл:

```bash
php artisan test tests/Feature/Api/ApplicationTest.php
```

Один тест:

```bash
php artisan test --filter=test_applicant_cannot_apply_twice_to_the_same_vacancy
```

В Docker:

```bash
make test
docker compose exec -T app php artisan test tests/Feature/Api/ApplicationTest.php
```

`make test` не перенаправляет дополнительные аргументы, поэтому для одного файла или фильтра используйте `docker compose exec`.

Дополнительные проверки:

```bash
vendor/bin/pint --test          # стиль кода
vendor/bin/phpstan analyse      # статический анализ (Larastan, с baseline)
composer audit                  # уязвимости зависимостей
```

В GitLab CI (`.gitlab-ci.yml`) автоматически запускаются тесты, Pint, PHPStan, `composer audit` и сборка frontend-ассетов.

### Текущее покрытие

Feature-тесты проверяют:

- публичность активных и скрытие неактивных вакансий;
- серверное назначение владельца и начального статуса отклика;
- запрет отклика без резюме;
- запрет повторного отклика;
- запрет отклика на неактивную вакансию;
- поиск вакансий и сочетание фильтров;
- валидацию и нормализацию параметров поиска;
- сохранение фильтров при пагинации;
- локализацию Web, API, ошибок и labels ресурсов;
- корректность `ApplicationFactory`.

### Форматирование PHP

```bash
vendor/bin/pint <измененные-файлы>
vendor/bin/pint --test <измененные-файлы>
```

## Известные ограничения

Документ описывает текущее состояние проекта, включая незавершенные части:

- страница восстановления пароля содержит форму, но backend-flow отправки письма и смены пароля не реализован;
- редактирование профиля компании в Web-кабинете отключено;
- часть статистики и карточек на главной странице статична;
- некоторые маркетинговые CTA используют `href="#"`;
- страница для работодателей преимущественно информационная;
- API `ApplicationController::index()` в текущей реализации возвращает общий `all()`, а не явно ограниченную компанией выборку;
- API `ApplicationController::show()` не вызывает policy;
- API update отклика использует общий сервисный `update()`, а request допускает больше полей, чем только статус;
- API create отклика напрямую загружает `Vacancy` через Eloquent в контроллере;
- `User::resumes()` объявлена как `hasMany`, хотя уникальный индекс БД фактически задает одно резюме;
- `User::company()` объявлена как `hasOne`, но в БД нет уникального индекса на `companies.user_id`;
- Sanctum установлен и его миграция присутствует, однако активная схема аутентификации — JWT;
- отдельная проектная конфигурация Scramble не добавлена;
- загрузка аватаров и логотипов отсутствует, используются URL;
- login/logout/refresh, Web-регистрация, dashboards, CRUD и ownership policies покрыты тестами не полностью.

Перед production-развертыванием в первую очередь следует закрыть API scoping/policy gaps, добавить тесты авторизации и заменить локальные инфраструктурные credentials.

## Как расширять проект

### Новый бизнес-сценарий

1. Определите четко названный метод сервиса, например `publishVacancy()` или `withdrawApplication()`.
2. Поместите запросы Eloquent в конкретный репозиторий.
3. Добавьте метод в интерфейс репозитория.
4. Оставьте HTTP-ответы, redirects, cookies и status codes в контроллере.
5. Добавьте FormRequest для входных данных.
6. Примените `auth:api`, role middleware и policy там, где это необходимо.
7. Добавьте переводы пользовательских сообщений на `ru`, `kk` и `en`.
8. Покройте сценарий Feature-тестом.

### Новая сущность

1. Создайте migration, model и factory.
2. Определите связи и ограничения БД.
3. Создайте repository interface и Eloquent-реализацию.
4. Зарегистрируйте binding в `AppServiceProvider`.
5. Создайте сервис с доменными методами.
6. Добавьте Web/API controller, FormRequest и при необходимости Resource.
7. Создайте policy и подключите маршруты с нужными middleware.
8. Добавьте тесты, сидер и документацию.

### Архитектурные правила

- не передавайте `Request` в сервисы;
- не формируйте HTTP responses и redirects в сервисах;
- не вызывайте `abort()` из сервисов;
- не дублируйте бизнес-правила в Web- и API-контроллерах;
- не принимайте от клиента ownership-поля, которые должен назначать сервер;
- используйте enum вместо строк для ролей, статусов и типов занятости;
- используйте route model binding и не загружайте уже связанную модель повторно без необходимости.

## Справочник команд

| Команда | Назначение |
|---|---|
| `./setup.sh` | Полная установка с базовыми demo-пользователями |
| `make setup` | Полная установка с расширенными demo-данными |
| `make up` | Запустить существующие контейнеры |
| `make down` | Остановить контейнеры |
| `make build` | Собрать Docker-образы |
| `make rebuild` | Пересобрать и пересоздать контейнеры |
| `make restart` | Перезапустить контейнеры |
| `make ps` | Показать состояние сервисов |
| `make logs` | Смотреть логи всех сервисов |
| `make shell` | Открыть zsh в контейнере `app` |
| `make artisan` | Показать Artisan-команды |
| `make migrate` | Выполнить миграции |
| `make migrate-fresh` | Пересоздать БД и запустить полный seeder |
| `make seed` | Запустить только `UsersSeeder` |
| `make tinker` | Открыть Laravel Tinker |
| `make test` | Запустить все тесты в Docker |
| `make composer` | Запустить Composer в контейнере |
| `make npm-install` | Установить npm-зависимости |
| `make npm-build` | Собрать frontend |
| `make key` | Перегенерировать `APP_KEY` |
| `make db` | Открыть MySQL CLI |
| `make clean` | Удалить контейнеры и volumes, включая данные MySQL |
| `php artisan demo:cleanup` | Показать известные тестовые вакансии и дубли компаний без изменений |
| `php artisan demo:cleanup --apply` | Архивировать найденные тестовые вакансии, сохранив отклики |

## Связанные файлы

- `README.md` — краткая установка и основные команды;
- `AGENTS.md` — правила работы с архитектурой репозитория;
- `routes/web.php` — Web-маршруты;
- `routes/api.php` — API-маршруты;
- `docker-compose.yml` — локальная инфраструктура;
- `.env.example` — шаблон конфигурации;
- `Makefile` и `setup.sh` — автоматизация локального запуска.
