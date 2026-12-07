# Repository Guide

## Stack And Entrypoints

- Laravel 12 on PHP 8.2+ (Docker uses PHP 8.3), Blade + Tailwind + Vite, JWT auth via `tymon/jwt-auth`.
- `routes/web.php` and `routes/api.php` are separate transport layers over the same services; API routes get Laravel's `/api` prefix.
- Vite entrypoints: `resources/css/app.css` and `resources/js/app.js`.
- Bind repository interfaces to Eloquent implementations in `app/Providers/AppServiceProvider.php`; add the binding when creating an interface.

## Commands

- Full local suite: `php artisan test`. In Docker: `make test` (does not forward arguments) or `docker compose exec -T app php artisan test ...`.
- One file: `php artisan test tests/Feature/Api/ApplicationTest.php`; one test: `php artisan test --filter=test_name`.
- Style: `vendor/bin/pint <files>`; verify with `vendor/bin/pint --test`.
- Static analysis: `composer analyse` (`phpstan.neon` + baseline). Keep new code free of new PHPStan errors.
- Dependency audit: `composer audit`; CI expects no advisories.
- Frontend: `npm run build` locally or `make npm-build` in Docker. There is no JS lint/typecheck script.
- Preferred setup: `./setup.sh` or `make setup`; starts Docker, migrates/seeds, configures JWT and builds assets. App: `http://localhost:8000`.
- Run Artisan migrations from Docker (`make migrate`) when `.env` uses `DB_HOST=mysql`; host PHP cannot resolve that hostname.

## Tests

- `phpunit.xml` forces SQLite `:memory:`, array cache/session/mail, synchronous queue and a test JWT secret; MySQL is not needed.
- API auth tests must use the `api` guard: `actingAs($user, 'api')`.
- Use `RefreshDatabase` for feature tests that write; factories encode ownership (e.g. application resume belongs to applicant).
- Tests exercise Blade views; after changing views run `php artisan view:cache`/`view:clear` or a test to catch compile errors.
- Do not run `php artisan test` on the production server: cached config points tests at the production DB and session driver.

## Architecture And Domain Rules

- Keep `Controller -> concrete domain Service -> Repository`. Controllers own FormRequests, policies, views/Resources, status codes, redirects and flash; services must not accept `Request` or call `abort()`/redirect.
- Do not use inherited `BaseService::create()/update()/all()` for aggregates needing scoping, ownership, immutable foreign keys, status transitions or defaults; use named service methods (e.g. `submitApplication()`, `createVacancyForCompany()`).
- Put Eloquent query construction in repositories and add methods to their interfaces. Route-bound models are already loaded; do not re-query just for layering.
- Use backed enums in `app/Enums` for roles, statuses, employment/opportunity types and vacancy sources, not raw strings.
- `Vacancy` uses soft deletes and slug route binding; application/vacancy lookups often need `withTrashed()`.
- Chat is tied to an application: one `Conversation` per `application_id`; only the applicant/company owner may access it. Chat opens after applying, not before.
- `Vacancy` has `opportunity_type` (`job`/`internship`); internships carry duration, stipend, deadline, study year/program, seats, remote and language fields.
- `Resume` has optional academic fields (`university`, `study_program`, `study_year`, `gpa`, `academic_interests`, `languages`, `availability`, `open_to_offers`). `open_to_offers` controls visibility in the employer student directory and invitations.
- Recommendations use `VacancyRecommendationService`; internships weight academic profile, program, city/remote and language in addition to skills. Preserve match explanations/reasons when changing scoring.
- External vacancies (`source=hh`, `is_external=true`) are read-only: `company_id` is nullable, use `displayCompanyName()`, and render `x-vacancy-company-avatar`. Do not allow local applications, chat or employer management for them.
- `HhRssVacancyImporter` imports public hh.kz RSS (no token), deduplicates by `(source, external_id)` and only archives with `--prune`. RSS queries yield ~20 items each; do not assume pagination.
- Scheduler runs `vacancies:import-hh-rss` hourly when `HH_RSS_ENABLED=true`; queue worker is required for queued mail notifications.

## Auth And Security

- The only configured guard is `api` with JWT, including Web routes. `UseJwtCookie` copies the JWT cookie into `Authorization`; do not assume Laravel's session `web` guard.
- Access control combines `auth:api`, `role:employer|applicant` middleware and model policies. Preserve all three when changing routes/controllers.
- API application endpoints are scoped to the employer's company; `ApplicationPolicy::view` and `updateStatus` must stay enforced. Never return `ApplicationService::all()` to employers.
- Student directory/invitations: only employers with an active company may browse students with `open_to_offers`; invitations are unique per vacancy/student and notify the student. Chat still requires an application.
- `VacancyPolicy`/`ApplicationPolicy` must null-safe `company` for external vacancies.

## Localization And UI

- All user-facing copy needs `ru`, `kk`, and `en` translations. Update all three when adding keys.
- `layouts.app` is composed with unread notification/message counters; chat and bell use JSON endpoints and polling. Preserve the `data-*` hooks used by `resources/js/*` and tests.
- Header switches to mobile navigation below `xl` (1280px); the main desktop nav is for `xl+`.
- Vite `public/build` is ignored; production deploy rebuilds it. If you pull manually, run `make npm-build` so the manifest points at current assets.

## Deploy And Operations

- Production uses `docker-compose.prod.yml`, `deploy/setup.sh`, `deploy/update.sh` and Docker Compose; services include `app`, `nginx`, `mysql`, `worker`, `scheduler`.
- Current production host is `sduapp.pp.ua`; TLS config lives in `docker-compose.prod.yml` + `docker/nginx/prod.conf` and expects certs under `/etc/letsencrypt/live/sduapp.pp.ua`. Adjust domain/cert paths if reusing on another host.
- `.env` on the server must be readable by `www-data` (`chmod 644`), not `600`; `APP_DEBUG=false`.
- Normal deploy: `git pull && ./deploy/update.sh`. `--seed` can add/overwrite demo data — avoid on production unless intended. `--import-hh` imports RSS vacancies.
- `deploy/update.sh` rebuilds assets only when it detects frontend changes from `git pull`; manually pulled frontend changes need `make npm-build`.
- Before migrating production, back up MySQL (`hh-backup.sh` or `mysqldump --no-tablespaces`) and verify with `docker compose -f docker-compose.prod.yml ps` and an HTTP check.
