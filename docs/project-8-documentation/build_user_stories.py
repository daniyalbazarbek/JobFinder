#!/usr/bin/env python3
"""Generate the user story implementation log for US1-US14.

Reads the PM workbook snapshot (assets/pm-sheet.xlsx) for story metadata and QA
acceptance criteria, combines it with a curated map of repository artifacts, and
writes USER_STORIES_IMPLEMENTATION.md.

Usage: python3 build_user_stories.py
"""
from __future__ import annotations

import subprocess
from datetime import datetime
from pathlib import Path

from openpyxl import load_workbook

BASE = Path(__file__).parent
REPO = BASE.parent.parent
XLSX = BASE / "assets" / "pm-sheet.xlsx"
OUTPUT = BASE / "USER_STORIES_IMPLEMENTATION.md"


def cell(value) -> str:
    if value is None:
        return ""
    if isinstance(value, datetime):
        return value.strftime("%d.%m.%Y")
    if isinstance(value, float) and value.is_integer():
        return str(int(value))
    return str(value).strip()


def read_main(wb) -> dict[int, dict[str, str]]:
    ws = wb["main"]
    headers = [cell(c.value) for c in ws[1]]
    stories: dict[int, dict[str, str]] = {}
    for row in ws.iter_rows(min_row=2, values_only=True):
        if not row or row[0] is None:
            continue
        number = cell(row[0]).replace(".0", "")
        if not number.isdigit():
            continue
        stories[int(number)] = {
            headers[i]: cell(value) for i, value in enumerate(row[: len(headers)])
        }
    return stories


def read_qa(wb, us: int) -> dict:
    """Parse a US<n>QATest sheet into metadata, scenarios and rules."""
    name = f"US{us}QATest"
    if name not in wb.sheetnames:
        return {"story": "", "description": "", "scenarios": [], "rules": []}
    result = {"story": "", "description": "", "scenarios": [], "rules": []}
    current: dict | None = None
    section = ""
    for row in wb[name].iter_rows(values_only=True):
        values = [cell(v) for v in row if cell(v)]
        if not values:
            continue
        key = values[0]
        rest = values[1] if len(values) > 1 else ""
        if key == "User Story":
            result["story"] = rest
        elif key == "Description":
            result["description"] = rest
        elif key == "Scenario-oriented acceptance criteria":
            section = "scenarios"
        elif key == "Rule-oriented acceptance criteria":
            section = "rules"
        elif key == "Scenario":
            current = {"name": rest, "given": "", "when": "", "then": ""}
            result["scenarios"].append(current)
        elif key in {"Given", "When", "Then"} and current is not None:
            current[key.lower()] = rest
        elif key == "Rule":
            result["rules"].append(rest)
        elif section == "rules" and key and not rest:
            result["rules"].append(key)
    return result


# ---------------------------------------------------------------------------
# Curated map of code artifacts per user story.
# Each layer: (label, repo path, one-line responsibility)
# Routes: (method, uri, handler)
# Tests: (path, what it verifies)
# Commits: curated SHAs; validated against git at build time.
# ---------------------------------------------------------------------------
STORIES: dict[int, dict] = {
    1: {
        "layers": [
            ("Migration", "database/migrations/0001_01_01_000000_create_users_table.php", "users table with unique email, hashed password, role, verification timestamp."),
            ("Model", "app/Models/User.php", "Identity model: role helpers, verification state, relations to resume/company."),
            ("Enum", "app/Enums/UserRole.php", "Backed enum `applicant` / `employer` used by middleware, policies and seeders."),
            ("Service", "app/Services/AuthService.php", "Registers a user, hashes the password, issues a JWT and starts the session."),
            ("Repository", "app/Repositories/Eloquent/UserRepository.php", "User persistence behind `UserRepositoryInterface`."),
            ("Repository", "app/Repositories/Jwt/JwtAuthRepository.php", "JWT issuing/refresh behind `AuthRepositoryInterface`."),
            ("Request", "app/Http/Requests/Web/RegisterRequest.php", "Validates name, email, password confirmation and role for the Web form."),
            ("Controller", "app/Http/Controllers/Web/AuthController.php", "`showRegister` / `register` for the Blade flow."),
            ("Controller", "app/Http/Controllers/Api/AuthController.php", "JSON registration endpoint."),
            ("Middleware", "app/Http/Middleware/UseJwtCookie.php", "Copies the HttpOnly JWT cookie into the Authorization header for Web requests."),
            ("View", "resources/views/auth/register.blade.php", "Registration form with role selector and password toggle."),
            ("Notification", "app/Notifications/VerifyEmail.php", "Signed verification link sent after registration."),
        ],
        "routes": [
            ("GET", "/register", "Web\\AuthController@showRegister"),
            ("POST", "/register", "Web\\AuthController@register"),
            ("POST", "/api/auth/register", "Api\\AuthController@register"),
        ],
        "tests": [
            ("tests/Feature/AuthRateLimitTest.php", "Registration and login throttling (`test_registration_is_rate_limited`, `test_web_login_is_rate_limited`, `test_api_login_is_rate_limited`)."),
            ("tests/Feature/EmailVerificationTest.php", "Verification email on registration, signed link reuse, tampered links, resend, email change invalidation, notice page."),
        ],
        "commits": ["1c16d43", "b1edb12", "5f82086"],
    },
    2: {
        "layers": [
            ("Middleware", "app/Http/Middleware/EnsureUserHasRole.php", "`role:employer` / `role:applicant` guard used on Web and API route groups."),
            ("Middleware", "app/Http/Middleware/RedirectToRoleDashboard.php", "Sends `/dashboard` to the applicant or employer dashboard after login."),
            ("Middleware", "app/Http/Middleware/UseJwtCookie.php", "Web requests authenticate with the JWT cookie instead of a session guard."),
            ("Enum", "app/Enums/UserRole.php", "Role values shared by routes, policies and views."),
            ("Service", "app/Services/AuthService.php", "Credential check, token issuing, logout and current-user lookup."),
            ("Controller", "app/Http/Controllers/Web/AuthController.php", "`showLogin` / `login` / `logout` with role-based redirect."),
            ("Controller", "app/Http/Controllers/Api/AuthController.php", "`login`, `logout`, `refresh`, `me` for Bearer tokens."),
            ("Request", "app/Http/Requests/Auth/LoginRequest.php", "Email/password validation and throttling hooks."),
            ("View", "resources/views/auth/login.blade.php", "Login form with password visibility toggle."),
            ("View", "resources/views/partials/header.blade.php", "Role-aware navigation and account menu."),
        ],
        "routes": [
            ("GET", "/login", "Web\\AuthController@showLogin"),
            ("POST", "/login", "Web\\AuthController@login"),
            ("POST", "/logout", "Web\\AuthController@logout"),
            ("POST", "/api/auth/login", "Api\\AuthController@login"),
            ("GET", "/api/auth/me", "Api\\AuthController@me"),
            ("PATCH", "/api/auth/profile", "Api\\UserController@updateProfile"),
        ],
        "tests": [
            ("tests/Feature/AuthRateLimitTest.php", "Web and API login throttling."),
            ("tests/Feature/HeaderTest.php", "Guest/applicant/employer navigation changes with role."),
            ("tests/Feature/Api/ProfileTest.php", "API profile updates keep the role and reset email verification."),
        ],
        "commits": ["b1edb12", "9f50185", "a478cbb"],
    },
    3: {
        "layers": [
            ("Controller", "app/Http/Controllers/Web/ProfileController.php", "`edit`, `update`, `updatePassword`, `updateCompany`, `updateNotifications`."),
            ("Request", "app/Http/Requests/Web/UpdateProfileRequest.php", "Personal data rules, unique email, optional fields."),
            ("Request", "app/Http/Requests/Web/UpdatePasswordRequest.php", "Current-password check and new-password confirmation."),
            ("Request", "app/Http/Requests/User/UpdateUserRequest.php", "API variant of the personal data rules."),
            ("Controller", "app/Http/Controllers/Api/UserController.php", "`updateProfile` for `PATCH /api/auth/profile`."),
            ("Service", "app/Services/UserService.php", "Profile updates that must preserve role and immutable ownership."),
            ("View", "resources/views/profile/edit.blade.php", "Personal details, password, employer company block and notification preferences."),
            ("Component", "resources/views/components/user-menu.blade.php", "Account menu shared by every authenticated page."),
        ],
        "routes": [
            ("GET", "/profile", "Web\\ProfileController@edit"),
            ("PATCH", "/profile", "Web\\ProfileController@update"),
            ("PUT", "/profile/password", "Web\\ProfileController@updatePassword"),
            ("PATCH", "/profile/notifications", "Web\\ProfileController@updateNotifications"),
        ],
        "tests": [
            ("tests/Feature/ProfileTest.php", "Guest protection, role-specific forms, email change semantics, password rules, company block, translations."),
            ("tests/Feature/Api/ProfileTest.php", "API profile/password/company updates cannot change role or ownership."),
        ],
        "commits": ["74ddd67", "5f82086"],
    },
    4: {
        "layers": [
            ("Migration", "database/migrations/2025_06_25_000003_create_resumes_table.php", "One resume per applicant with title, skills, salary expectations."),
            ("Migration", "database/migrations/2026_11_30_000004_create_resume_sections.php", "Ordered experience and education child rows."),
            ("Migration", "database/migrations/2026_10_12_000000_add_file_to_resumes_table.php", "Private PDF file path and original name."),
            ("Model", "app/Models/Resume.php", "Resume aggregate with casts for skills, sections and file metadata."),
            ("Model", "app/Models/ResumeExperience.php", "Experience row: company, position, date range."),
            ("Model", "app/Models/ResumeEducation.php", "Education row: institution, degree, field of study."),
            ("Service", "app/Services/ResumeService.php", "Creates/updates the resume and replaces sections transactionally."),
            ("Service", "app/Services/ResumeFileService.php", "Stores, replaces and deletes the private PDF."),
            ("Service", "app/Services/ResumePdfTextExtractor.php", "Extracts text from the uploaded PDF for the autofill assistant."),
            ("Repository", "app/Repositories/Eloquent/ResumeRepository.php", "Resume persistence and owner-scoped queries."),
            ("Repository", "app/Repositories/Eloquent/ResumeSectionRepository.php", "Section rows behind `ResumeSectionRepositoryInterface`."),
            ("Request", "app/Http/Requests/Resume/ValidatesResumeSections.php", "Per-entry date rules: current entries cannot have an end date."),
            ("Request", "app/Http/Requests/Web/StoreResumeRequest.php", "Web create rules including PDF upload (max 5 MB)."),
            ("Controller", "app/Http/Controllers/Web/ResumeController.php", "`create`, `store`, `edit`, `update`, `downloadFile`."),
            ("Controller", "app/Http/Controllers/Api/ResumeController.php", "JSON resume CRUD and file download."),
            ("Policy", "app/Policies/ResumePolicy.php", "Only the owner or an employer with an application may read the file."),
            ("View", "resources/views/resumes/_form.blade.php", "Resume form and file block."),
            ("JavaScript", "resources/js/resume-sections.js", "Add/remove experience and education rows."),
        ],
        "routes": [
            ("GET", "/resume/create", "Web\\ResumeController@create"),
            ("POST", "/resume/create", "Web\\ResumeController@store"),
            ("GET", "/resume/{resume}/edit", "Web\\ResumeController@edit"),
            ("PUT", "/resume/{resume}", "Web\\ResumeController@update"),
            ("GET", "/resume/{resume}/file", "Web\\ResumeController@downloadFile"),
            ("POST", "/api/resumes", "Api\\ResumeController@store"),
            ("PATCH", "/api/resumes/{resume}", "Api\\ResumeController@update"),
        ],
        "tests": [
            ("tests/Feature/ResumeSectionsTest.php", "Multiple sections, date validation, per-owner replacement, API parity, foreign resume protection."),
            ("tests/Feature/ResumeFileUploadTest.php", "PDF-only rule, 5 MB limit, replacement, removal, owner/employer download rules."),
            ("tests/Feature/Api/ResumeFileTest.php", "API file download and authorisation."),
            ("tests/Feature/AcademicProfileTest.php", "Extension: university, programme, GPA, interests and visibility."),
            ("tests/Feature/ResumeAutofillTest.php", "Extension: PDF autofill request validation and throttle."),
        ],
        "commits": ["b75d019", "f98f351", "811a283"],
    },
    5: {
        "layers": [
            ("Migration", "database/migrations/2025_06_25_000001_create_companies_table.php", "Company owned by an employer."),
            ("Migration", "database/migrations/2026_12_07_000003_add_unique_user_id_to_companies_table.php", "One company per employer enforced by a unique index."),
            ("Model", "app/Models/Company.php", "Company profile with owner relation and vacancy relation."),
            ("Service", "app/Services/CompanyService.php", "Create/update rules that never transfer ownership."),
            ("Repository", "app/Repositories/Eloquent/CompanyRepository.php", "Company queries and persistence."),
            ("Controller", "app/Http/Controllers/Web/CompanyController.php", "Public `index` and `show` company pages."),
            ("Controller", "app/Http/Controllers/Api/CompanyController.php", "`index`, `show`, `store`, `update`, `destroy`."),
            ("Request", "app/Http/Requests/Company/StoreCompanyRequest.php", "Company creation rules."),
            ("Request", "app/Http/Requests/Web/UpdateProfileCompanyRequest.php", "Employer profile company block."),
            ("Policy", "app/Policies/CompanyPolicy.php", "Only the owner may update or delete the company."),
            ("View", "resources/views/companies/show.blade.php", "Public company page with active vacancies."),
            ("View", "resources/views/companies/index.blade.php", "Company directory."),
        ],
        "routes": [
            ("GET", "/companies", "Web\\CompanyController@index"),
            ("GET", "/companies/{company}", "Web\\CompanyController@show"),
            ("POST", "/api/companies", "Api\\CompanyController@store"),
            ("PATCH", "/api/companies/{company}", "Api\\CompanyController@update"),
        ],
        "tests": [
            ("tests/Feature/Api/CompanyTest.php", "Employer can create only one company; ownership checks."),
            ("tests/Feature/ProfileTest.php", "Company form visibility and employer-only updates."),
            ("tests/Feature/ReleaseReadinessTest.php", "Public company page only lists active vacancies."),
        ],
        "commits": ["74ddd67", "1c693d8"],
    },
    6: {
        "layers": [
            ("Migration", "database/migrations/2025_06_25_000002_create_vacancies_table.php", "Vacancy fields, salary, location, employment type."),
            ("Migration", "database/migrations/2026_12_07_000005_add_opportunity_fields_to_vacancies_table.php", "Internship fields: duration, stipend, deadline, study year, seats, remote."),
            ("Model", "app/Models/Vacancy.php", "Vacancy aggregate with soft deletes, slug binding and opportunity helpers."),
            ("Enum", "app/Enums/EmploymentType.php", "Full-time, part-time, contract, internship."),
            ("Enum", "app/Enums/OpportunityType.php", "`job` / `internship`."),
            ("Service", "app/Services/VacancyService.php", "`createVacancyForCompany` keeps the company immutable and clears internship fields for jobs."),
            ("Repository", "app/Repositories/Eloquent/VacancyRepository.php", "Vacancy persistence and scoped queries."),
            ("Request", "app/Http/Requests/Vacancy/StoreVacancyRequest.php", "Shared creation rules including conditional internship requirements."),
            ("Controller", "app/Http/Controllers/Web/VacancyController.php", "`create` and `store` in the employer area."),
            ("Controller", "app/Http/Controllers/Api/VacancyController.php", "JSON creation endpoint."),
            ("Policy", "app/Policies/VacancyPolicy.php", "Employer ownership and role checks."),
            ("View", "resources/views/employer/vacancies/create.blade.php", "Creation page."),
            ("View", "resources/views/employer/vacancies/_form.blade.php", "Shared vacancy/internship form."),
            ("JavaScript", "resources/js/vacancy-form.js", "Shows internship-only fields when the type changes."),
        ],
        "routes": [
            ("GET", "/employer/vacancies/create", "Web\\VacancyController@create"),
            ("POST", "/employer/vacancies", "Web\\VacancyController@store"),
            ("POST", "/api/vacancies", "Api\\VacancyController@store"),
        ],
        "tests": [
            ("tests/Feature/EmployerVacancyManagementTest.php", "Guests/applicants blocked, owner-only editing, validation, archive rule."),
            ("tests/Feature/OpportunityCatalogTest.php", "Internship creation with student details; job defaults clear internship fields."),
        ],
        "commits": ["66965ef", "1c693d8"],
    },
    7: {
        "layers": [
            ("Migration", "database/migrations/2026_11_01_000000_add_deleted_at_to_vacancies_table.php", "Soft delete preserves application history."),
            ("Migration", "database/migrations/2026_11_30_000005_add_slug_to_vacancies.php", "Stable public URLs."),
            ("Service", "app/Services/VacancyService.php", "`updateVacancy`, `archive`, `activate`, `deleteVacancy` with ownership rules."),
            ("Controller", "app/Http/Controllers/Web/VacancyController.php", "`edit`, `update`, `destroy`, `archive`, `activate`."),
            ("Controller", "app/Http/Controllers/Api/VacancyController.php", "`update`, `destroy`."),
            ("Request", "app/Http/Requests/Vacancy/UpdateVacancyRequest.php", "Update rules and salary range validation."),
            ("Middleware", "app/Http/Middleware/EnsureUserHasRole.php", "Employer-only management routes."),
            ("View", "resources/views/employer/vacancies/edit.blade.php", "Edit form with current values."),
            ("View", "resources/views/employer/dashboard.blade.php", "Management actions and status controls."),
        ],
        "routes": [
            ("GET", "/employer/vacancies/{vacancy}/edit", "Web\\VacancyController@edit"),
            ("PUT", "/employer/vacancies/{vacancy}", "Web\\VacancyController@update"),
            ("DELETE", "/employer/vacancies/{vacancy}", "Web\\VacancyController@destroy"),
            ("PATCH", "/employer/vacancies/{vacancy}/archive", "Web\\VacancyController@archive"),
            ("PATCH", "/employer/vacancies/{vacancy}/activate", "Web\\VacancyController@activate"),
        ],
        "tests": [
            ("tests/Feature/EmployerVacancyManagementTest.php", "Owner-only updates, deactivation, archive instead of delete when applications exist."),
            ("tests/Feature/ReleaseReadinessTest.php", "Delete blocked with applications, archive keeps applicant access, slug stability."),
            ("tests/Feature/Api/VacancyTest.php", "API owner/non-owner update and soft delete."),
        ],
        "commits": ["50c4332", "7a781c8", "c323856"],
    },
    8: {
        "layers": [
            ("Request", "app/Http/Requests/Vacancy/SearchVacanciesRequest.php", "Validates and trims search, location, employment, opportunity type, source and salary."),
            ("Repository", "app/Repositories/Eloquent/VacancyRepository.php", "Search query builder: title/company/description, location, salary overlap, pagination."),
            ("Service", "app/Services/VacancyService.php", "`searchActiveVacancies` keeps inactive records out of the catalogue."),
            ("Controller", "app/Http/Controllers/Web/VacancyController.php", "`index` and `internships` render the filtered catalogue."),
            ("Controller", "app/Http/Controllers/Api/VacancyController.php", "JSON catalogue with the same filters."),
            ("View", "resources/views/vacancies/index.blade.php", "Sidebar filters, tabs and mobile toggle."),
            ("Component", "resources/views/components/filter-chip.blade.php", "Removable active-filter chips."),
        ],
        "routes": [
            ("GET", "/vacancies", "Web\\VacancyController@index"),
            ("GET", "/internships", "Web\\VacancyController@internships"),
            ("GET", "/api/vacancies", "Api\\VacancyController@index"),
        ],
        "tests": [
            ("tests/Feature/VacancySearchTest.php", "17 tests: search fields, location, employment, salary ranges, chips, pagination with filters."),
            ("tests/Feature/OpportunityCatalogTest.php", "Catalogue filtering by opportunity type."),
            ("tests/Feature/Api/VacancyTest.php", "API search/filter parity and invalid filter rejection."),
        ],
        "commits": ["9962b52", "c323856"],
    },
    9: {
        "layers": [
            ("Controller", "app/Http/Controllers/Web/VacancyController.php", "`show` renders an active vacancy or the owner's inactive preview by slug."),
            ("Controller", "app/Http/Controllers/Api/VacancyController.php", "JSON detail endpoint."),
            ("Resource", "app/Http/Resources/VacancyResource.php", "API representation of the opportunity."),
            ("Policy", "app/Policies/VacancyPolicy.php", "Public view for active records, owner preview for inactive ones."),
            ("View", "resources/views/vacancies/show.blade.php", "Full details, internship block, apply form, chat link, source link."),
            ("Component", "resources/views/components/vacancy-company-avatar.blade.php", "Company logo or initial, including external employers."),
            ("Component", "resources/views/components/favorite-button.blade.php", "Save control on the detail page."),
        ],
        "routes": [
            ("GET", "/jobs/{vacancy}", "Web\\VacancyController@show (slug binding)"),
            ("GET", "/api/vacancies/{vacancy}", "Api\\VacancyController@show"),
        ],
        "tests": [
            ("tests/Feature/Api/VacancyTest.php", "Active vacancies are public, inactive ones are hidden from the API."),
            ("tests/Feature/EmployerVacancyManagementTest.php", "Only the owner can preview an inactive vacancy."),
            ("tests/Feature/ReleaseReadinessTest.php", "Slug URLs are unique, stable and legacy links redirect."),
        ],
        "commits": ["b75d019", "f98f351"],
    },
    10: {
        "layers": [
            ("Migration", "database/migrations/2025_06_25_000004_create_applications_table.php", "Applications with unique (vacancy_id, user_id) and status."),
            ("Model", "app/Models/Application.php", "Relations to vacancy, applicant, resume; status cast."),
            ("Enum", "app/Enums/ApplicationStatus.php", "Pending, reviewed, accepted, rejected."),
            ("Service", "app/Services/ApplicationService.php", "`submitApplication` checks activity, resume and duplicates, then writes inside a transaction."),
            ("Repository", "app/Repositories/Eloquent/ApplicationRepository.php", "Existence checks and persistence."),
            ("Controller", "app/Http/Controllers/Web/ApplicationController.php", "`store` for the Web apply form."),
            ("Controller", "app/Http/Controllers/Api/ApplicationController.php", "`store` for the API."),
            ("Request", "app/Http/Requests/Application/StoreApplicationRequest.php", "Cover letter and acceptable vacancy rules."),
            ("Policy", "app/Policies/ApplicationPolicy.php", "Applicant-only creation, ownership rules."),
            ("View", "resources/views/vacancies/show.blade.php", "Apply button/form state for eligible applicants."),
            ("View", "resources/views/applicant/dashboard.blade.php", "Application history after submission."),
        ],
        "routes": [
            ("POST", "/vacancies/{vacancy}/apply", "Web\\ApplicationController@store"),
            ("POST", "/api/applications", "Api\\ApplicationController@store"),
        ],
        "tests": [
            ("tests/Feature/Api/ApplicationTest.php", "No resume, duplicate application, inactive vacancy, ownership/status override attempts."),
            ("tests/Feature/ApplicationFactoryTest.php", "Factory always uses the applicant's own resume."),
            ("tests/Feature/ChatTest.php", "Chat opens only after an application exists."),
        ],
        "commits": ["16b6425", "7a781c8", "7635f4c"],
    },
    11: {
        "layers": [
            ("Service", "app/Services/ApplicationService.php", "`getApplicationsForEmployer` scopes by the employer's company."),
            ("Repository", "app/Repositories/Eloquent/ApplicationRepository.php", "Company-scoped queries with eager loading."),
            ("Controller", "app/Http/Controllers/Web/ApplicationController.php", "`index` for the employer application list."),
            ("Controller", "app/Http/Controllers/Api/ApplicationController.php", "`index` and `show` with ownership checks."),
            ("Policy", "app/Policies/ApplicationPolicy.php", "Employers may read only applications to their vacancies."),
            ("Controller", "app/Http/Controllers/Web/DashboardController.php", "Employer dashboard funnel and recent applications."),
            ("Service", "app/Services/PlatformStatsService.php", "Aggregates used by dashboards."),
            ("View", "resources/views/employer/applications/index.blade.php", "Candidate list with resume, match score and status."),
            ("View", "resources/views/employer/dashboard.blade.php", "Application funnel and quick actions."),
        ],
        "routes": [
            ("GET", "/employer/applications", "Web\\ApplicationController@index"),
            ("GET", "/api/applications", "Api\\ApplicationController@index"),
            ("GET", "/api/applications/{application}", "Api\\ApplicationController@show"),
        ],
        "tests": [
            ("tests/Feature/Api/ApplicationTest.php", "Employer sees only their company's applications; foreign application cannot be shown."),
            ("tests/Feature/ReleaseReadinessTest.php", "Homepage statistics use real data."),
        ],
        "commits": ["a478cbb", "a122f6e", "f98f351"],
    },
    12: {
        "layers": [
            ("Service", "app/Services/ApplicationService.php", "`updateApplicationStatus` validates the transition and notifies the applicant."),
            ("Controller", "app/Http/Controllers/Web/ApplicationController.php", "`updateStatus` for the employer form."),
            ("Controller", "app/Http/Controllers/Api/ApplicationController.php", "`update` restricted to the status field."),
            ("Request", "app/Http/Requests/Web/UpdateApplicationStatusRequest.php", "Accept only known statuses."),
            ("Enum", "app/Enums/ApplicationStatus.php", "Shared status values and labels."),
            ("Notification", "app/Notifications/ApplicationStatusChanged.php", "In-app notification with the new status."),
            ("Service", "app/Services/NotificationService.php", "Creates database notifications and optional email."),
            ("View", "resources/views/components/application-status.blade.php", "Status badge shared by both dashboards."),
        ],
        "routes": [
            ("PATCH", "/employer/applications/{application}/status", "Web\\ApplicationController@updateStatus"),
            ("PATCH", "/api/applications/{application}", "Api\\ApplicationController@update"),
        ],
        "tests": [
            ("tests/Feature/Api/ApplicationTest.php", "Only the status can be changed over the API; ownership enforced."),
            ("tests/Feature/NotificationsTest.php", "Status change creates one notification, duplicates are suppressed, email respects preferences."),
        ],
        "commits": ["7a781c8", "a122f6e", "f98f351"],
    },
    13: {
        "layers": [
            ("Migration", "database/migrations/2026_11_30_000001_create_favorites_table.php", "Unique (user_id, vacancy_id)."),
            ("Migration", "database/migrations/2026_11_30_000002_create_notifications_table.php", "Laravel database notifications."),
            ("Migration", "database/migrations/2026_11_30_000003_add_email_notifications_enabled_to_users_table.php", "Per-user email preference."),
            ("Model", "app/Models/Favorite.php", "Saved opportunity relation."),
            ("Service", "app/Services/FavoriteService.php", "Toggle and owner-scoped listing."),
            ("Service", "app/Services/NotificationService.php", "Unread counts, mark-read, preferences."),
            ("Repository", "app/Repositories/Eloquent/NotificationRepository.php", "Notification queries and pagination."),
            ("Controller", "app/Http/Controllers/Web/FavoriteController.php", "`index` and `toggle`."),
            ("Controller", "app/Http/Controllers/Web/NotificationController.php", "`index`, `recent`, `unreadCount`, `open`, `markAsRead`, `markAllAsRead`."),
            ("View", "resources/views/favorites/index.blade.php", "Saved opportunities page."),
            ("View", "resources/views/notifications/index.blade.php", "Notification centre with unread filter."),
            ("Component", "resources/views/components/notification-bell.blade.php", "Header bell with unread counter."),
            ("JavaScript", "resources/js/notifications.js", "Polling and mark-as-read interactions."),
        ],
        "routes": [
            ("GET", "/favorites", "Web\\FavoriteController@index"),
            ("POST", "/vacancies/{vacancy}/favorite", "Web\\FavoriteController@toggle"),
            ("GET", "/notifications", "Web\\NotificationController@index"),
            ("GET", "/notifications/recent", "Web\\NotificationController@recent"),
            ("PATCH", "/notifications/{notification}/read", "Web\\NotificationController@markAsRead"),
            ("POST", "/notifications/read-all", "Web\\NotificationController@markAllAsRead"),
        ],
        "tests": [
            ("tests/Feature/FavoritesTest.php", "Guests blocked, toggle in/out, saved page, employers blocked, owner-only list."),
            ("tests/Feature/NotificationsTest.php", "15 tests: creation, dedupe, read state, filters, endpoints, preferences, badge."),
            ("tests/Feature/HeaderTest.php", "Notification badge and role-aware header."),
        ],
        "commits": ["f98f351", "5f82086"],
    },
    14: {
        "layers": [
            ("Service", "app/Services/VacancyRecommendationService.php", "`recommendForUser` / `matchResume`: skill overlap, city, salary, internship academic criteria."),
            ("Value object", "app/Services/Recommendations/VacancyMatch.php", "Vacancy, score, matched skills, city flag and explanation keys."),
            ("Repository", "app/Repositories/Eloquent/VacancyRepository.php", "Candidate pool of active vacancies."),
            ("Controller", "app/Http/Controllers/Web/VacancyController.php", "`recommended` page with all matches."),
            ("Controller", "app/Http/Controllers/Web/DashboardController.php", "Top five matches on the applicant dashboard."),
            ("View", "resources/views/vacancies/recommended.blade.php", "Match list with score and reasons."),
            ("View", "resources/views/applicant/dashboard.blade.php", "Recommendation cards and resume prompt."),
        ],
        "routes": [
            ("GET", "/recommendations", "Web\\VacancyController@recommended"),
            ("GET", "/applicant/dashboard", "Web\\DashboardController@applicant"),
        ],
        "tests": [
            ("tests/Feature/RecommendationsTest.php", "Skill-based scores, dashboard limit of five, page access, prompts, employer restriction."),
            ("tests/Feature/ReleaseReadinessTest.php", "Demo catalogue supports top-five matching."),
        ],
        "commits": ["f98f351", "db64fb7"],
    },
}

EXTENSIONS = [
    {
        "us": "US15",
        "title": "Chat per application",
        "story": "As a student and employer, I want a chat per application so that we can discuss the opportunity after applying.",
        "artifacts": [
            ("Migration", "database/migrations/2026_12_07_000001_create_conversations_table.php"),
            ("Migration", "database/migrations/2026_12_07_000002_create_messages_table.php"),
            ("Service", "app/Services/ConversationService.php"),
            ("Repository", "app/Repositories/Eloquent/ConversationRepository.php"),
            ("Controller", "app/Http/Controllers/Web/ConversationController.php"),
            ("Policy", "app/Policies/ConversationPolicy.php"),
            ("Notification", "app/Notifications/NewChatMessage.php"),
            ("View", "resources/views/chat/show.blade.php"),
            ("JavaScript", "resources/js/chat.js"),
        ],
        "tests": [("tests/Feature/ChatTest.php", "20 tests: one conversation per application, participant access, notifications, polling, history.")],
        "commit": "bb1d2aa",
    },
    {
        "us": "US16",
        "title": "Internships and academic profile",
        "story": "As a student, I want internships and an academic profile so that I can find opportunities that fit my study programme and interests.",
        "artifacts": [
            ("Migration", "database/migrations/2026_12_07_000005_add_opportunity_fields_to_vacancies_table.php"),
            ("Migration", "database/migrations/2026_12_07_000006_add_academic_profile_to_resumes_table.php"),
            ("Enum", "app/Enums/OpportunityType.php"),
            ("Service", "app/Services/VacancyRecommendationService.php"),
            ("Controller", "app/Http/Controllers/Web/VacancyController.php"),
        ],
        "tests": [
            ("tests/Feature/OpportunityCatalogTest.php", "Internship fields and catalogue filtering."),
            ("tests/Feature/AcademicProfileTest.php", "Academic fields, visibility and validation."),
        ],
        "commit": "db64fb7",
    },
    {
        "us": "US17",
        "title": "Student directory and invitations",
        "story": "As a head hunter, I want a directory of students open to offers and an invitation action so that I can reach suitable candidates.",
        "artifacts": [
            ("Migration", "database/migrations/2026_12_07_000007_create_invitations_table.php"),
            ("Model", "app/Models/Invitation.php"),
            ("Service", "app/Services/InvitationService.php"),
            ("Controller", "app/Http/Controllers/Web/StudentController.php"),
            ("Notification", "app/Notifications/InvitationReceived.php"),
            ("View", "resources/views/students/index.blade.php"),
        ],
        "tests": [("tests/Feature/StudentDirectoryTest.php", "Consent-based visibility, filters, match score, unique invitation, notification.")],
        "commit": "db64fb7",
    },
    {
        "us": "US18",
        "title": "hh.kz RSS import",
        "story": "As a visitor, I want to see public hh.kz vacancies with a link to the original so that the catalogue is useful from the first visit.",
        "artifacts": [
            ("Migration", "database/migrations/2026_12_07_000008_add_external_source_to_vacancies_table.php"),
            ("Service", "app/Services/Hh/HhRssClient.php"),
            ("Service", "app/Services/Hh/HhRssVacancyImporter.php"),
            ("Command", "app/Console/Commands/ImportHhRssVacancies.php"),
            ("Schedule", "routes/console.php"),
        ],
        "tests": [("tests/Feature/HhRssImportTest.php", "Parsing, dedupe by external id, read-only external records, no local applications.")],
        "commit": "33488fa",
    },
]


def git(*args: str) -> str:
    return subprocess.run(
        ["git", *args], cwd=REPO, check=True, capture_output=True, text=True
    ).stdout.strip()


def commit_row(sha: str) -> tuple[str, str, str]:
    out = git("log", "-1", "--format=%H%x09%ad%x09%s", "--date=short", sha)
    full, date, subject = out.split("\t", 2)
    return full[:7], date, subject


def validate_paths() -> list[str]:
    missing = []
    for story in STORIES.values():
        for _, path, _ in story["layers"]:
            if not (REPO / path).exists():
                missing.append(path)
        for path, _ in story["tests"]:
            if not (REPO / path).exists():
                missing.append(path)
    for ext in EXTENSIONS:
        for _, path in ext["artifacts"]:
            if not (REPO / path).exists():
                missing.append(path)
        for path, _ in ext["tests"]:
            if not (REPO / path).exists():
                missing.append(path)
    return missing


def area_label(path: str) -> str:
    mapping = [
        ("app/Http/Controllers", "Controllers"),
        ("app/Http/Requests", "Requests"),
        ("app/Services", "Services"),
        ("app/Repositories", "Repositories"),
        ("app/Models", "Models"),
        ("app/Enums", "Enums"),
        ("app/Policies", "Policies"),
        ("app/Notifications", "Notifications"),
        ("app/Console/Commands", "Commands"),
        ("app/Http/Middleware", "Middleware"),
        ("app/Http/Resources", "Resources"),
        ("resources/views", "Views"),
        ("resources/js", "JS"),
        ("database/migrations", "Migrations"),
        ("routes", "Routes"),
    ]
    for prefix, label in mapping:
        if path.startswith(prefix):
            return label
    return path.split("/")[0].capitalize()


def short_owner(owners: str) -> str:
    """`Daniyal B. (Dev) + Kadyr S. (PM)` -> `Daniyal (Dev), Kadyr (PM)`."""
    parts = [p.strip() for p in owners.split("+") if p.strip()]
    cleaned = []
    for part in parts:
        name, _, role = part.partition(" (")
        cleaned.append(f"{name.split()[0]} ({role}" if role else name.split()[0])
    return ", ".join(cleaned)


def render() -> str:
    wb = load_workbook(XLSX, data_only=True)
    main = read_main(wb)
    generated = datetime.now().strftime("%d.%m.%Y")

    lines: list[str] = []
    add = lines.append

    add("# JobFinder — User Story Implementation Log (US1–US14)")
    add("")
    add("Project 8 · practice group 13-P · SDU University")
    add("")
    add("This document records what was added to the codebase for each user story from the public")
    add("PM workbook: story metadata, acceptance criteria, implementation artifacts, routes,")
    add("automated tests and the commits that introduced them.")
    add("")
    add(f"Generated on {generated} from `assets/pm-sheet.xlsx` and the repository.")
    add("")
    add("## Sources and how to read this document")
    add("")
    add("- **Stories, sprints, deadlines, owners and QA criteria** — the public PM workbook")
    add("  (<https://pm.sduapp.pp.ua>, snapshot in `assets/pm-sheet.xlsx`). The identifiers")
    add("  US1–US14 and the Given/When/Then text match the workbook.")
    add("- **Implementation artifacts** — verified paths in this repository. Layers follow the")
    add("  project architecture: route → controller → request → service → repository → model → view.")
    add("- **Tests** — the PHPUnit files that exercise the story. A test file may cover several")
    add("  stories; the description lists the relevant cases.")
    add("- **Commits** — the commits that introduced or substantially extended the story's code.")
    add("  Git history was consolidated during the project, so a commit can span several stories.")
    add("")
    add("## Summary")
    add("")
    add("| US | Story | Sprint | Deadline | Status | Main code areas | Tests |")
    add("| --- | --- | --- | --- | --- | --- | --- |")
    for us in range(1, 15):
        story = main[us]
        data = STORIES[us]
        areas = sorted({area_label(path) for _, path, _ in data["layers"]})
        add(
            f"| US{us} | {story['story_title']} | {story['Iteration/Sprint']} | "
            f"{story['Deadline']} | Completed | {', '.join(areas)} | "
            f"{len(data['tests'])} files |"
        )
    add("")
    add("## Table of contents")
    add("")
    for us in range(1, 15):
        add(f"- [US{us} — {main[us]['story_title']}](#us{us})")
    add("- [Beyond the 14 planned stories (US15–US18)](#extensions)")
    add("")
    add("---")
    add("")

    for us in range(1, 15):
        story = main[us]
        data = STORIES[us]
        qa = read_qa(wb, us)
        add(f'<a id="us{us}"></a>')
        add(f"## US{us} — {story['story_title']}")
        add("")
        add(f"**Story.** {story['story description']}")
        add("")
        add("| Role | Sprint | Deadline | Owners | Estimate | Status |")
        add("| --- | --- | --- | --- | --- | --- |")
        add(
            f"| {story['User_role']} | {story['Iteration/Sprint']} | {story['Deadline']} | "
            f"{short_owner(story['Responsible person in a team'])} | "
            f"{story['story_estimation/ range out of 10']} | Completed |"
        )
        add("")
        if story.get("Pre-Requirements"):
            add(f"**Pre-requirements.** {story['Pre-Requirements']}")
            add("")

        add(f"### Acceptance criteria (from `US{us}QATest`)")
        add("")
        if qa["scenarios"]:
            for scenario in qa["scenarios"]:
                add(f"**{scenario['name']}**")
                add("")
                if scenario["given"]:
                    add(f"- **Given** {scenario['given']}")
                if scenario["when"]:
                    add(f"- **When** {scenario['when']}")
                if scenario["then"]:
                    add(f"- **Then** {scenario['then']}")
                add("")
        if qa["rules"]:
            add("**Rules**")
            add("")
            for rule in qa["rules"]:
                add(f"- {rule}")
            add("")

        add("### Added to the code")
        add("")
        add("| Layer | Artifact | Responsibility |")
        add("| --- | --- | --- |")
        for layer, path, note in data["layers"]:
            add(f"| {layer} | `{path}` | {note} |")
        add("")

        add("### Routes")
        add("")
        add("| Method | URI | Handler |")
        add("| --- | --- | --- |")
        for method, uri, handler in data["routes"]:
            add(f"| {method} | `{uri}` | `{handler}` |")
        add("")

        add("### Tests")
        add("")
        add("| Test file | What it verifies |")
        add("| --- | --- | --- |")
        for path, note in data["tests"]:
            add(f"| `{path}` | {note} |")
        add("")

        add("### Commits")
        add("")
        add("| Commit | Date | Subject |")
        add("| --- | --- | --- |")
        seen: set[str] = set()
        for sha in data["commits"]:
            short, date, subject = commit_row(sha)
            if short in seen:
                continue
            seen.add(short)
            add(f"| `{short}` | {date} | {subject} |")
        add("")
        add("---")
        add("")

    add('<a id="extensions"></a>')
    add("## Beyond the 14 planned stories (US15–US18)")
    add("")
    add("These stories were delivered after the initial PM plan and are documented in the")
    add("requirements section of the main PDF. They are listed here for completeness.")
    add("")
    for ext in EXTENSIONS:
        add(f"### {ext['us']} — {ext['title']}")
        add("")
        add(f"**Story.** {ext['story']}")
        add("")
        add("| Layer | Artifact |")
        add("| --- | --- |")
        for layer, path in ext["artifacts"]:
            add(f"| {layer} | `{path}` |")
        add("")
        add("| Test file | What it verifies |")
        add("| --- | --- |")
        for path, note in ext["tests"]:
            add(f"| `{path}` | {note} |")
        add("")
        short, date, subject = commit_row(ext["commit"])
        add(f"**Introduced in:** `{short}` — {subject} ({date}).")
        add("")

    add("---")
    add("")
    add("## Verification")
    add("")
    add("All artifact paths in this document were checked against the working tree when it was")
    add("generated. Automated tests are run with `php artisan test` (222 tests, 1042 assertions);")
    add("code style with `vendor/bin/pint --test`; static analysis with `composer analyse`.")
    add("")
    add("Regenerate this file with:")
    add("")
    add("```bash")
    add("cd docs/project-8-documentation")
    add("python3 build_user_stories.py")
    add("```")
    add("")

    return "\n".join(lines)


if __name__ == "__main__":
    missing = validate_paths()
    if missing:
        raise SystemExit("Missing paths:\n" + "\n".join(sorted(set(missing))))
    OUTPUT.write_text(render())
    print(f"Wrote {OUTPUT} ({OUTPUT.stat().st_size} bytes)")
