# Repository Guide

## Stack And Entrypoints

- This is Laravel 11 on PHP 8.2+, with Blade/Tailwind/Vite and JWT auth (`tymon/jwt-auth`).
- `routes/web.php` and `routes/api.php` are separate delivery layers over shared services. API routes receive Laravel's automatic `/api` prefix.
- Vite entrypoints are `resources/css/app.css` and `resources/js/app.js`.
- Repository interfaces are bound to Eloquent implementations in `app/Providers/AppServiceProvider.php`; update that provider when adding an interface.

## Setup And Commands

- Preferred full setup: `./setup.sh` or `make setup`. Both build `app`, `nginx`, and MySQL containers, migrate/seed, configure JWT, and build frontend assets. The app is then at `http://localhost:8000`.
- Start/stop existing containers with `make up` / `make down`; inspect them with `make ps` and `make logs`.
- Run the full suite locally with `php artisan test`, or in Docker with `make test`.
- Run one file with `php artisan test tests/Feature/Api/ApplicationTest.php`; run one test with `php artisan test --filter=test_name`. In Docker, use `docker compose exec -T app php artisan test ...` because `make test` does not forward arguments.
- Format changed PHP with `vendor/bin/pint <files>` and verify with `vendor/bin/pint --test <files>`.
- Build frontend assets with `npm run build` locally or `make npm-build` in Docker. There is no configured JS lint or typecheck script.

## Test Environment

- `phpunit.xml` forces SQLite `:memory:`, synchronous queues, array cache/session/mail, and a test JWT secret; tests do not require the Docker MySQL service.
- API authentication tests must use the `api` guard, for example `actingAs($user, 'api')`.
- Use `RefreshDatabase` for feature tests that write data; factories encode ownership relationships such as an application's resume belonging to its applicant.

## Architecture Boundaries

- Keep the project convention `Controller -> concrete domain Service -> Repository`. Web and API controllers should share the same business use cases rather than duplicate rules.
- Controllers own FormRequest input, policy authorization, Resources/Views, HTTP status codes, redirects, cookies, and flash messages. Services must not accept `Request` objects or call `abort()`, redirect, or build responses.
- Put business rules and server-controlled ownership/defaults in specifically named service methods. Do not use inherited `BaseService::create()`, `update()`, or `all()` when an aggregate needs scoping, ownership, immutable foreign keys, status transitions, or defaults.
- Put Eloquent query construction in repositories and add the method to its interface. Route-bound models are already loaded; do not re-query them merely to preserve layering.
- Keep explicit domain names such as `submitApplication()`, `getApplicationsForEmployer()`, and `createVacancyForCompany()`. Do not restore a generic no-op `show()` to `BaseService` or `BaseRepository`; use a concrete detail method when the controller-to-service boundary is required.
- Use backed enums from `app/Enums` for roles, statuses, and employment types instead of raw strings.

## Authentication Quirk

- The default and only configured auth guard is `api` with the JWT driver, including Web routes. `UseJwtCookie` copies the Web JWT cookie into the `Authorization` header before authentication; do not introduce assumptions about Laravel's default session-based `web` guard.
- Access control is split between `auth:api`, the `role:employer|applicant` middleware, and model policies. Preserve all three boundaries when changing routes or controllers.
