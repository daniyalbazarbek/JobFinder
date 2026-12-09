# JobFinder — User Story Implementation Log (US1–US14)

Project 8 · practice group 13-P · SDU University

This document records what was added to the codebase for each user story from the public
PM workbook: story metadata, acceptance criteria, implementation artifacts, routes,
automated tests and the commits that introduced them.

Generated on 09.12.2026 from `assets/pm-sheet.xlsx` and the repository.

## Sources and how to read this document

- **Stories, sprints, deadlines, owners and QA criteria** — the public PM workbook
  (<https://pm.sduapp.pp.ua>, snapshot in `assets/pm-sheet.xlsx`). The identifiers
  US1–US14 and the Given/When/Then text match the workbook.
- **Implementation artifacts** — verified paths in this repository. Layers follow the
  project architecture: route → controller → request → service → repository → model → view.
- **Tests** — the PHPUnit files that exercise the story. A test file may cover several
  stories; the description lists the relevant cases.
- **Commits** — the commits that introduced or substantially extended the story's code.
  Git history was consolidated during the project, so a commit can span several stories.
- **Code excerpts** — extracted from the current source files when this document is
  generated. Methods are shown in full unless a note says that a fragment is trimmed.
- **Presentation video** — <https://youtu.be/hTuCEQwYrtw>. Per-story walkthroughs are
  collected in the [user story explanation folder](https://drive.google.com/drive/folders/1WZD82HwLDbAnqd8ueTDxGgTedo95bEZC).

## Summary

| US | Story | Sprint | Deadline | Status | Main code areas | Tests |
| --- | --- | --- | --- | --- | --- | --- |
| US1 | User Registration | 1 | 27.09.2026 | Completed | Controllers, Enums, Middleware, Migrations, Models, Notifications, Repositories, Requests, Services, Views | 2 files |
| US2 | User Login & Roles | 1 | 27.09.2026 | Completed | Controllers, Enums, Middleware, Requests, Services, Views | 3 files |
| US3 | Job Seeker Profile | 2 | 04.10.2026 | Completed | Controllers, Requests, Services, Views | 2 files |
| US4 | Resume Management | 2 | 04.10.2026 | Completed | Controllers, JS, Migrations, Models, Policies, Repositories, Requests, Services, Views | 5 files |
| US5 | Company Profile | 3 | 11.10.2026 | Completed | Controllers, Migrations, Models, Policies, Repositories, Requests, Services, Views | 3 files |
| US6 | Create Job Vacancy | 3 | 11.10.2026 | Completed | Controllers, Enums, JS, Migrations, Models, Policies, Repositories, Requests, Services, Views | 2 files |
| US7 | Manage Job Vacancies | 4 | 18.10.2026 | Completed | Controllers, Middleware, Migrations, Requests, Services, Views | 3 files |
| US8 | Job Search & Filters | 4 | 18.10.2026 | Completed | Controllers, Repositories, Requests, Services, Views | 3 files |
| US9 | View Job Details | 5 | 25.10.2026 | Completed | Controllers, Policies, Resources, Views | 3 files |
| US10 | Apply for Job | 5 | 25.10.2026 | Completed | Controllers, Enums, Migrations, Models, Policies, Repositories, Requests, Services, Views | 3 files |
| US11 | View Applications | 6 | 01.11.2026 | Completed | Controllers, Policies, Repositories, Services, Views | 2 files |
| US12 | Update Application Status | 6 | 01.11.2026 | Completed | Controllers, Enums, Notifications, Requests, Services, Views | 2 files |
| US13 | Favorites & Notifications | 7 | 08.11.2026 | Completed | Controllers, JS, Migrations, Models, Repositories, Services, Views | 3 files |
| US14 | Job Recommendations & Matching | 7 | 08.11.2026 | Completed | Controllers, Repositories, Services, Views | 2 files |

## Table of contents

- [US1 — User Registration](#us1)
- [US2 — User Login & Roles](#us2)
- [US3 — Job Seeker Profile](#us3)
- [US4 — Resume Management](#us4)
- [US5 — Company Profile](#us5)
- [US6 — Create Job Vacancy](#us6)
- [US7 — Manage Job Vacancies](#us7)
- [US8 — Job Search & Filters](#us8)
- [US9 — View Job Details](#us9)
- [US10 — Apply for Job](#us10)
- [US11 — View Applications](#us11)
- [US12 — Update Application Status](#us12)
- [US13 — Favorites & Notifications](#us13)
- [US14 — Job Recommendations & Matching](#us14)
- [Beyond the 14 planned stories (US15–US18)](#extensions)

---

<a id="us1"></a>
## US1 — User Registration

**Story.** As a user, I want to register an account so that I can use the platform.

| Role | Sprint | Deadline | Owners | Estimate | Status |
| --- | --- | --- | --- | --- | --- |
| Job Seeker / Employer | 1 | 27.09.2026 | Daniyal (Dev), Kadyr (PM) | 4 | Completed |

**Pre-requirements.** Laravel project and database must be configured

### Acceptance criteria (from `US1QATest`)

**Scenario 1: Successful registration**

- **Given** User is on registration page
- **When** Fills valid data and clicks Register
- **Then** Account is created and user is redirected

**Rules**

- Password minimum 8 characters.
- Role selection is mandatory.

### Added to the code

| Layer | Artifact | Responsibility |
| --- | --- | --- |
| Migration | `database/migrations/0001_01_01_000000_create_users_table.php` | users table with unique email, hashed password, role, verification timestamp. |
| Model | `app/Models/User.php` | Identity model: role helpers, verification state, relations to resume/company. |
| Enum | `app/Enums/UserRole.php` | Backed enum `applicant` / `employer` used by middleware, policies and seeders. |
| Service | `app/Services/AuthService.php` | Registers a user, hashes the password, issues a JWT and starts the session. |
| Repository | `app/Repositories/Eloquent/UserRepository.php` | User persistence behind `UserRepositoryInterface`. |
| Repository | `app/Repositories/Jwt/JwtAuthRepository.php` | JWT issuing/refresh behind `AuthRepositoryInterface`. |
| Request | `app/Http/Requests/Web/RegisterRequest.php` | Validates name, email, password confirmation and role for the Web form. |
| Controller | `app/Http/Controllers/Web/AuthController.php` | `showRegister` / `register` for the Blade flow. |
| Controller | `app/Http/Controllers/Api/AuthController.php` | JSON registration endpoint. |
| Middleware | `app/Http/Middleware/UseJwtCookie.php` | Copies the HttpOnly JWT cookie into the Authorization header for Web requests. |
| View | `resources/views/auth/register.blade.php` | Registration form with role selector and password toggle. |
| Notification | `app/Notifications/VerifyEmail.php` | Signed verification link sent after registration. |

### Code excerpts

**`app/Services/AuthService.php` — `AuthService::register()`**

```php
public function register(array $data, ?string $companyName = null): array
{
    $user = DB::transaction(function () use ($data, $companyName) {
        $user = $this->users->create($data);

        if ($companyName !== null) {
            $user->company()->create(['name' => $companyName]);
        }

        return $user;
    });

    event(new Registered($user));

    return [
        'user' => $user,
        ...$this->tokenData($this->repository->login($user)),
    ];
}
```

*Registration is transactional: the user and the optional company are created together, then the JWT is issued. A failure rolls both writes back.*

**`app/Http/Requests/Web/RegisterRequest.php` — `RegisterRequest::rules()`**

```php
public function rules(): array
{
    return [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'unique:users,email'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
        'role' => ['required', Rule::enum(UserRole::class)],
        'company_name' => ['required_if:role,'.UserRole::Employer->value, 'nullable', 'string', 'max:255'],
        'terms' => ['accepted'],
    ];
}
```

*Role is required and must be a `UserRole` value; `company_name` becomes required only for employers, and the password needs at least eight characters.*

### Routes

| Method | URI | Handler |
| --- | --- | --- |
| GET | `/register` | `Web\AuthController@showRegister` |
| POST | `/register` | `Web\AuthController@register` |
| POST | `/api/auth/register` | `Api\AuthController@register` |

### Tests

| Test file | What it verifies |
| --- | --- | --- |
| `tests/Feature/AuthRateLimitTest.php` | Registration and login throttling (`test_registration_is_rate_limited`, `test_web_login_is_rate_limited`, `test_api_login_is_rate_limited`). |
| `tests/Feature/EmailVerificationTest.php` | Verification email on registration, signed link reuse, tampered links, resend, email change invalidation, notice page. |

### Commits

| Commit | Date | Subject |
| --- | --- | --- |
| `1c16d43` | 2026-07-14 | feat: add JWT authentication service and registration |
| `b1edb12` | 2026-07-21 | JWT auth for WEB |
| `5f82086` | 2026-12-07 | feat: improve UI/UX for notifications, email verification and forms |

---

<a id="us2"></a>
## US2 — User Login & Roles

**Story.** As a user, I want to log in and access features according to my role.

| Role | Sprint | Deadline | Owners | Estimate | Status |
| --- | --- | --- | --- | --- | --- |
| Job Seeker / Employer | 1 | 27.09.2026 | Daniyal (Dev), Kadyr (PM) | 5 | Completed |

**Pre-requirements.** User registration must be available

### Acceptance criteria (from `US2QATest`)

**Scenario 1: Role-based login**

- **Given** User on login page
- **When** Enters valid credentials
- **Then** Redirected to specific role dashboard

**Rules**

- Access restricted for unauthenticated users.

### Added to the code

| Layer | Artifact | Responsibility |
| --- | --- | --- |
| Middleware | `app/Http/Middleware/EnsureUserHasRole.php` | `role:employer` / `role:applicant` guard used on Web and API route groups. |
| Middleware | `app/Http/Middleware/RedirectToRoleDashboard.php` | Sends `/dashboard` to the applicant or employer dashboard after login. |
| Middleware | `app/Http/Middleware/UseJwtCookie.php` | Web requests authenticate with the JWT cookie instead of a session guard. |
| Enum | `app/Enums/UserRole.php` | Role values shared by routes, policies and views. |
| Service | `app/Services/AuthService.php` | Credential check, token issuing, logout and current-user lookup. |
| Controller | `app/Http/Controllers/Web/AuthController.php` | `showLogin` / `login` / `logout` with role-based redirect. |
| Controller | `app/Http/Controllers/Api/AuthController.php` | `login`, `logout`, `refresh`, `me` for Bearer tokens. |
| Request | `app/Http/Requests/Auth/LoginRequest.php` | Email/password validation and throttling hooks. |
| View | `resources/views/auth/login.blade.php` | Login form with password visibility toggle. |
| View | `resources/views/partials/header.blade.php` | Role-aware navigation and account menu. |

### Code excerpts

**`app/Http/Middleware/EnsureUserHasRole.php` — `EnsureUserHasRole::handle()`**

```php
public function handle(Request $request, Closure $next, string ...$roles): Response
{
    /** @var User|null $user */
    $user = auth('api')->user();

    abort_unless(
        $user && in_array($user->role->value, $roles, true),
        Response::HTTP_FORBIDDEN,
        trans('auth.forbidden'),
    );

    return $next($request);
}
```

*Role middleware reads the JWT identity and returns 403 for a wrong or missing role, so controllers never need to check roles themselves.*

**`app/Http/Middleware/RedirectToRoleDashboard.php` — `RedirectToRoleDashboard::handle()`**

```php
public function handle(Request $request, Closure $next): Response
{
    /** @var User $user */
    $user = auth('api')->user();

    return match ($user->role) {
        UserRole::Employer => redirect()->route('employer.dashboard'),
        UserRole::Applicant => redirect()->route('applicant.dashboard'),
    };
}
```

*`/dashboard` is resolved with a `match` on the backed enum, which keeps the routing exhaustive when a new role is added.*

### Routes

| Method | URI | Handler |
| --- | --- | --- |
| GET | `/login` | `Web\AuthController@showLogin` |
| POST | `/login` | `Web\AuthController@login` |
| POST | `/logout` | `Web\AuthController@logout` |
| POST | `/api/auth/login` | `Api\AuthController@login` |
| GET | `/api/auth/me` | `Api\AuthController@me` |
| PATCH | `/api/auth/profile` | `Api\UserController@updateProfile` |

### Tests

| Test file | What it verifies |
| --- | --- | --- |
| `tests/Feature/AuthRateLimitTest.php` | Web and API login throttling. |
| `tests/Feature/HeaderTest.php` | Guest/applicant/employer navigation changes with role. |
| `tests/Feature/Api/ProfileTest.php` | API profile updates keep the role and reset email verification. |

### Commits

| Commit | Date | Subject |
| --- | --- | --- |
| `b1edb12` | 2026-07-21 | JWT auth for WEB |
| `9f50185` | 2026-07-21 | refactor: redirect users to role-specific dashboard via middleware |
| `a478cbb` | 2026-08-12 | feat: implement authorization checks in controllers and organize API routes by user role middleware |

---

<a id="us3"></a>
## US3 — Job Seeker Profile

**Story.** As a Job Seeker, I want to create and edit my profile so that employers can learn about me.

| Role | Sprint | Deadline | Owners | Estimate | Status |
| --- | --- | --- | --- | --- | --- |
| Job Seeker | 2 | 04.10.2026 | Rakhat (Frontend), Daniyal (Dev), Kadyr (PM) | 5 | Completed |

**Pre-requirements.** User must be authenticated

### Acceptance criteria (from `US3QATest`)

**Scenario 1: Update profile**

- **Given** Job seeker on profile page
- **When** Updates data and saves
- **Then** Profile info is updated in DB

**Rules**

- Only owner can edit.

### Added to the code

| Layer | Artifact | Responsibility |
| --- | --- | --- |
| Controller | `app/Http/Controllers/Web/ProfileController.php` | `edit`, `update`, `updatePassword`, `updateCompany`, `updateNotifications`. |
| Request | `app/Http/Requests/Web/UpdateProfileRequest.php` | Personal data rules, unique email, optional fields. |
| Request | `app/Http/Requests/Web/UpdatePasswordRequest.php` | Current-password check and new-password confirmation. |
| Request | `app/Http/Requests/User/UpdateUserRequest.php` | API variant of the personal data rules. |
| Controller | `app/Http/Controllers/Api/UserController.php` | `updateProfile` for `PATCH /api/auth/profile`. |
| Service | `app/Services/UserService.php` | Profile updates that must preserve role and immutable ownership. |
| View | `resources/views/profile/edit.blade.php` | Personal details, password, employer company block and notification preferences. |
| Component | `resources/views/components/user-menu.blade.php` | Account menu shared by every authenticated page. |

### Code excerpts

**`app/Services/UserService.php` — `UserService::updateProfile()`**

```php
public function updateProfile(User $user, array $data): User
{
    $data = Arr::only($data, ['name', 'email', 'phone', 'avatar_url', 'password']);

    $emailChanged = isset($data['email']) && $data['email'] !== $user->email;
    if ($emailChanged) {
        $user->email_verified_at = null;
    }

    $user = $this->repository->update($user, $data);
    if ($emailChanged) {
        $user->sendEmailVerificationNotification();
    }

    return $user;
}
```

*The service whitelists editable fields, clears `email_verified_at` on an email change and sends a new verification link. Role and ownership are not editable.*

**`app/Http/Controllers/Web/ProfileController.php` — `ProfileController::update()`**

```php
public function update(UpdateProfileRequest $request): RedirectResponse
{
    $emailChanged = $request->user()->email !== $request->validated('email');

    $this->users->updateProfile($request->user(), $request->validated());

    return redirect()->route('profile.edit')->with(
        'success',
        $emailChanged ? __('profile.saved_email_check') : __('profile.saved'),
    );
}
```

*The controller compares the old and new email only to choose the flash message; the actual verification reset lives in the service.*

### Routes

| Method | URI | Handler |
| --- | --- | --- |
| GET | `/profile` | `Web\ProfileController@edit` |
| PATCH | `/profile` | `Web\ProfileController@update` |
| PUT | `/profile/password` | `Web\ProfileController@updatePassword` |
| PATCH | `/profile/notifications` | `Web\ProfileController@updateNotifications` |

### Tests

| Test file | What it verifies |
| --- | --- | --- |
| `tests/Feature/ProfileTest.php` | Guest protection, role-specific forms, email change semantics, password rules, company block, translations. |
| `tests/Feature/Api/ProfileTest.php` | API profile/password/company updates cannot change role or ownership. |

### Commits

| Commit | Date | Subject |
| --- | --- | --- |
| `74ddd67` | 2026-10-19 | feat: add applicant and employer profiles |
| `5f82086` | 2026-12-07 | feat: improve UI/UX for notifications, email verification and forms |

---

<a id="us4"></a>
## US4 — Resume Management

**Story.** As a Job Seeker, I want to add my skills, education and experience so that I can create a complete resume.

| Role | Sprint | Deadline | Owners | Estimate | Status |
| --- | --- | --- | --- | --- | --- |
| Job Seeker | 2 | 04.10.2026 | Daniyal (Dev), Kadyr (PM), Nurasyl (BA) | 7 | Completed |

**Pre-requirements.** Job Seeker profile must exist

### Acceptance criteria (from `US4QATest`)

**Scenario 1: Adding work experience**

- **Given** User on resume page
- **When** Fills experience details and saves
- **Then** Experience is added to the resume list

**Rules**

- Skills must be selectable from a predefined taxonomy or added as custom tags.

### Added to the code

| Layer | Artifact | Responsibility |
| --- | --- | --- |
| Migration | `database/migrations/2025_06_25_000003_create_resumes_table.php` | One resume per applicant with title, skills, salary expectations. |
| Migration | `database/migrations/2026_11_30_000004_create_resume_sections.php` | Ordered experience and education child rows. |
| Migration | `database/migrations/2026_10_12_000000_add_file_to_resumes_table.php` | Private PDF file path and original name. |
| Model | `app/Models/Resume.php` | Resume aggregate with casts for skills, sections and file metadata. |
| Model | `app/Models/ResumeExperience.php` | Experience row: company, position, date range. |
| Model | `app/Models/ResumeEducation.php` | Education row: institution, degree, field of study. |
| Service | `app/Services/ResumeService.php` | Creates/updates the resume and replaces sections transactionally. |
| Service | `app/Services/ResumeFileService.php` | Stores, replaces and deletes the private PDF. |
| Service | `app/Services/ResumePdfTextExtractor.php` | Extracts text from the uploaded PDF for the autofill assistant. |
| Repository | `app/Repositories/Eloquent/ResumeRepository.php` | Resume persistence and owner-scoped queries. |
| Repository | `app/Repositories/Eloquent/ResumeSectionRepository.php` | Section rows behind `ResumeSectionRepositoryInterface`. |
| Request | `app/Http/Requests/Resume/ValidatesResumeSections.php` | Per-entry date rules: current entries cannot have an end date. |
| Request | `app/Http/Requests/Web/StoreResumeRequest.php` | Web create rules including PDF upload (max 5 MB). |
| Controller | `app/Http/Controllers/Web/ResumeController.php` | `create`, `store`, `edit`, `update`, `downloadFile`. |
| Controller | `app/Http/Controllers/Api/ResumeController.php` | JSON resume CRUD and file download. |
| Policy | `app/Policies/ResumePolicy.php` | Only the owner or an employer with an application may read the file. |
| View | `resources/views/resumes/_form.blade.php` | Resume form and file block. |
| JavaScript | `resources/js/resume-sections.js` | Add/remove experience and education rows. |

### Code excerpts

**`app/Services/ResumeService.php` — `ResumeService::updateResume()`**

```php
public function updateResume(Resume $resume, array $data): Resume
{
    return DB::transaction(function () use ($resume, $data) {
        $sections = Arr::only($data, ['experiences', 'educations']);
        unset($data['experiences'], $data['educations']);
        $file = $this->pullUploadedFile($data);
        $shouldRemoveFile = (bool) ($data['remove_file'] ?? false);

        unset($data['remove_file']);

        if (array_key_exists('skills', $data)) {
            $data['skills'] = $this->normalizeSkills($data['skills']);
        }

        foreach (['academic_interests', 'languages'] as $listField) {
            if (array_key_exists($listField, $data)) {
                $data[$listField] = $this->normalizeList($data[$listField]);
            }
        }

        if (array_key_exists('open_to_offers', $data)) {
            $data['open_to_offers'] = (bool) $data['open_to_offers'];
        }

        $resume = $this->repository->update($resume, $data);
        $this->sections->syncForResume($resume, $sections);

        if ($file) {
            return $this->attachResumeFile($resume, $file);
        }

        return $shouldRemoveFile ? $this->deleteResumeFile($resume) : $resume;
    });
}
```

*The whole update runs in a transaction: profile fields, ordered sections, skills/lists normalisation and the private PDF are replaced together.*

**`app/Policies/ResumePolicy.php` — `ResumePolicy::downloadFile()`**

```php
public function downloadFile(User $user, Resume $resume): bool
{
    if ($resume->user_id === $user->id) {
        return true;
    }

    if ($user->role !== UserRole::Employer) {
        return false;
    }

    return $resume->applications()
        ->whereHas('vacancy.company', fn ($query) => $query->where('user_id', $user->id))
        ->exists();
}
```

*The PDF is private. An employer may download it only when an application links this resume to a vacancy of their company.*

**`app/Http/Requests/Resume/ValidatesResumeSections.php` — `ValidatesResumeSections::sectionRules()`**

```php
protected function sectionRules(): array
{
    $rules = [];
    foreach (['experiences', 'educations'] as $section) {
        $rules[$section] = ['sometimes', 'array', 'max:20'];
        $rules["$section.*"] = ['array'];
        $rules["$section.*.start_date"] = ['required', 'date_format:Y-m-d', 'before_or_equal:today'];
        $rules["$section.*.end_date"] = ['nullable', 'required_unless:'.$section.'.*.is_current,1,true', 'date_format:Y-m-d', "after_or_equal:$section.*.start_date", 'before_or_equal:today', "prohibited_if:$section.*.is_current,1,true"];
        $rules["$section.*.is_current"] = ['sometimes', 'boolean'];
        $rules["$section.*.description"] = ['nullable', 'string', 'max:10000'];
    }
    $rules['experiences.*.company'] = ['required', 'string', 'max:255'];
    $rules['experiences.*.position'] = ['required', 'string', 'max:255'];
    $rules['educations.*.institution'] = ['required', 'string', 'max:255'];
    $rules['educations.*.degree'] = ['nullable', 'string', 'max:255'];
    $rules['educations.*.field_of_study'] = ['nullable', 'string', 'max:255'];

    return $rules;
}
```

*Per-entry date rules: a current position cannot have an end date, and every end date must follow its start date.*

### Routes

| Method | URI | Handler |
| --- | --- | --- |
| GET | `/resume/create` | `Web\ResumeController@create` |
| POST | `/resume/create` | `Web\ResumeController@store` |
| GET | `/resume/{resume}/edit` | `Web\ResumeController@edit` |
| PUT | `/resume/{resume}` | `Web\ResumeController@update` |
| GET | `/resume/{resume}/file` | `Web\ResumeController@downloadFile` |
| POST | `/api/resumes` | `Api\ResumeController@store` |
| PATCH | `/api/resumes/{resume}` | `Api\ResumeController@update` |

### Tests

| Test file | What it verifies |
| --- | --- | --- |
| `tests/Feature/ResumeSectionsTest.php` | Multiple sections, date validation, per-owner replacement, API parity, foreign resume protection. |
| `tests/Feature/ResumeFileUploadTest.php` | PDF-only rule, 5 MB limit, replacement, removal, owner/employer download rules. |
| `tests/Feature/Api/ResumeFileTest.php` | API file download and authorisation. |
| `tests/Feature/AcademicProfileTest.php` | Extension: university, programme, GPA, interests and visibility. |
| `tests/Feature/ResumeAutofillTest.php` | Extension: PDF autofill request validation and throttle. |

### Commits

| Commit | Date | Subject |
| --- | --- | --- |
| `b75d019` | 2026-10-12 | add pdf CV |
| `f98f351` | 2026-11-30 | feat: complete favorites, notifications, recommendations and release flows |
| `811a283` | 2026-11-30 | feat: add AI-powered resume autofill from PDF upload |

---

<a id="us5"></a>
## US5 — Company Profile

**Story.** As an Employer, I want to create a company profile so that candidates can learn about my company.

| Role | Sprint | Deadline | Owners | Estimate | Status |
| --- | --- | --- | --- | --- | --- |
| Employer | 3 | 11.10.2026 | Rakhat (Frontend), Daniyal (Dev), Kadyr (PM) | 5 | Completed |

**Pre-requirements.** Employer account must exist

### Acceptance criteria (from `US5QATest`)

**Scenario 1: Create company profile**

- **Given** Employer on company setup page
- **When** Submits valid company details
- **Then** Company profile goes live

**Rules**

- Website URL must have a valid format.

### Added to the code

| Layer | Artifact | Responsibility |
| --- | --- | --- |
| Migration | `database/migrations/2025_06_25_000001_create_companies_table.php` | Company owned by an employer. |
| Migration | `database/migrations/2026_12_07_000003_add_unique_user_id_to_companies_table.php` | One company per employer enforced by a unique index. |
| Model | `app/Models/Company.php` | Company profile with owner relation and vacancy relation. |
| Service | `app/Services/CompanyService.php` | Create/update rules that never transfer ownership. |
| Repository | `app/Repositories/Eloquent/CompanyRepository.php` | Company queries and persistence. |
| Controller | `app/Http/Controllers/Web/CompanyController.php` | Public `index` and `show` company pages. |
| Controller | `app/Http/Controllers/Api/CompanyController.php` | `index`, `show`, `store`, `update`, `destroy`. |
| Request | `app/Http/Requests/Company/StoreCompanyRequest.php` | Company creation rules. |
| Request | `app/Http/Requests/Web/UpdateProfileCompanyRequest.php` | Employer profile company block. |
| Policy | `app/Policies/CompanyPolicy.php` | Only the owner may update or delete the company. |
| View | `resources/views/companies/show.blade.php` | Public company page with active vacancies. |
| View | `resources/views/companies/index.blade.php` | Company directory. |

### Code excerpts

**`app/Services/CompanyService.php` — `CompanyService::createForUser()`**

```php
public function createForUser(User $user, array $data): Company
{
    unset($data['user_id']);

    return $this->repository->firstOrCreateForUser($user, $data);
}
```

*`user_id` is removed from the payload and the relation is created through the owner, so a request can never attach a company to another account.*

**`app/Policies/CompanyPolicy.php` — `CompanyPolicy::update()`**

```php
public function update(User $user, Company $company): bool
{
    return $company->user_id === $user->id;
}
```

*Ownership is the only rule: an employer edits their own company and nobody else's.*

### Routes

| Method | URI | Handler |
| --- | --- | --- |
| GET | `/companies` | `Web\CompanyController@index` |
| GET | `/companies/{company}` | `Web\CompanyController@show` |
| POST | `/api/companies` | `Api\CompanyController@store` |
| PATCH | `/api/companies/{company}` | `Api\CompanyController@update` |

### Tests

| Test file | What it verifies |
| --- | --- | --- |
| `tests/Feature/Api/CompanyTest.php` | Employer can create only one company; ownership checks. |
| `tests/Feature/ProfileTest.php` | Company form visibility and employer-only updates. |
| `tests/Feature/ReleaseReadinessTest.php` | Public company page only lists active vacancies. |

### Commits

| Commit | Date | Subject |
| --- | --- | --- |
| `74ddd67` | 2026-10-19 | feat: add applicant and employer profiles |
| `1c693d8` | 2026-08-10 | refactor: centralize business logic for companies, vacancies, and resumes into service layers |

---

<a id="us6"></a>
## US6 — Create Job Vacancy

**Story.** As an Employer, I want to create a job vacancy so that I can attract candidates.

| Role | Sprint | Deadline | Owners | Estimate | Status |
| --- | --- | --- | --- | --- | --- |
| Employer | 3 | 11.10.2026 | Daniyal (Dev), Kadyr (PM), Nurasyl (BA) | 8 | Completed |

**Pre-requirements.** Company profile must exist

### Acceptance criteria (from `US6QATest`)

**Scenario 1: Publishing a job**

- **Given** Employer has a company profile
- **When** Fills vacancy details and clicks Publish
- **Then** Job vacancy is live and searchable

**Rules**

- Salary range is optional but must be numerical if provided.

### Added to the code

| Layer | Artifact | Responsibility |
| --- | --- | --- |
| Migration | `database/migrations/2025_06_25_000002_create_vacancies_table.php` | Vacancy fields, salary, location, employment type. |
| Migration | `database/migrations/2026_12_07_000005_add_opportunity_fields_to_vacancies_table.php` | Internship fields: duration, stipend, deadline, study year, seats, remote. |
| Model | `app/Models/Vacancy.php` | Vacancy aggregate with soft deletes, slug binding and opportunity helpers. |
| Enum | `app/Enums/EmploymentType.php` | Full-time, part-time, contract, internship. |
| Enum | `app/Enums/OpportunityType.php` | `job` / `internship`. |
| Service | `app/Services/VacancyService.php` | `createVacancyForCompany` keeps the company immutable and clears internship fields for jobs. |
| Repository | `app/Repositories/Eloquent/VacancyRepository.php` | Vacancy persistence and scoped queries. |
| Request | `app/Http/Requests/Vacancy/StoreVacancyRequest.php` | Shared creation rules including conditional internship requirements. |
| Controller | `app/Http/Controllers/Web/VacancyController.php` | `create` and `store` in the employer area. |
| Controller | `app/Http/Controllers/Api/VacancyController.php` | JSON creation endpoint. |
| Policy | `app/Policies/VacancyPolicy.php` | Employer ownership and role checks. |
| View | `resources/views/employer/vacancies/create.blade.php` | Creation page. |
| View | `resources/views/employer/vacancies/_form.blade.php` | Shared vacancy/internship form. |
| JavaScript | `resources/js/vacancy-form.js` | Shows internship-only fields when the type changes. |

### Code excerpts

**`app/Services/VacancyService.php` — `VacancyService::createVacancyForCompany()`**

```php
public function createVacancyForCompany(Company $company, array $data): Vacancy
{
    $data['company_id'] = $company->id;
    $data['currency'] = 'KZT';
    $data['is_active'] = true;
    $data['opportunity_type'] = $data['opportunity_type'] ?? OpportunityType::Job->value;
    $data['is_remote'] = (bool) ($data['is_remote'] ?? false);

    if ($data['opportunity_type'] === OpportunityType::Job->value) {
        $data = array_merge($data, [
            'duration_months' => null,
            'stipend' => null,
            'application_deadline' => null,
            'required_study_year' => null,
            'required_study_program' => null,
            'seats' => null,
            'is_remote' => false,
            'language' => null,
        ]);
    }

    return $this->repository->create($data);
}
```

*The company, currency and active flag are forced by the service. Switching the type to `job` clears every internship-only field instead of leaving stale data.*

**`app/Http/Requests/Vacancy/StoreVacancyRequest.php` — `StoreVacancyRequest::rules()`**

```php
public function rules(): array
{
    $isInternship = fn (): bool => $this->input('opportunity_type') === OpportunityType::Internship->value;

    return [
        'title' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
        'salary_from' => ['nullable', 'numeric', 'min:0'],
        'salary_to' => ['nullable', 'numeric', 'min:0'],
        'currency' => ['nullable', 'string', 'max:3'],
        'employment_type' => ['required', Rule::enum(EmploymentType::class)],
        'location' => ['nullable', 'string', 'max:255'],
        'is_active' => ['boolean'],
        'opportunity_type' => ['nullable', Rule::enum(OpportunityType::class)],
        'duration_months' => ['nullable', 'integer', 'min:1', 'max:60', Rule::requiredIf($isInternship)],
        'application_deadline' => ['nullable', 'date', Rule::requiredIf($isInternship)],
        'stipend' => ['nullable', 'integer', 'min:0'],
        'required_study_year' => ['nullable', 'integer', 'min:1', 'max:6'],
        'required_study_program' => ['nullable', 'string', 'max:255'],
        'seats' => ['nullable', 'integer', 'min:1', 'max:1000'],
        'is_remote' => ['sometimes', 'boolean'],
        'language' => ['nullable', 'string', 'max:64'],
    ];
}
```

*Internship duration and deadline are required only when `opportunity_type` is `internship` (`Rule::requiredIf`), so one form serves both types.*

### Routes

| Method | URI | Handler |
| --- | --- | --- |
| GET | `/employer/vacancies/create` | `Web\VacancyController@create` |
| POST | `/employer/vacancies` | `Web\VacancyController@store` |
| POST | `/api/vacancies` | `Api\VacancyController@store` |

### Tests

| Test file | What it verifies |
| --- | --- | --- |
| `tests/Feature/EmployerVacancyManagementTest.php` | Guests/applicants blocked, owner-only editing, validation, archive rule. |
| `tests/Feature/OpportunityCatalogTest.php` | Internship creation with student details; job defaults clear internship fields. |

### Commits

| Commit | Date | Subject |
| --- | --- | --- |
| `66965ef` | 2026-07-30 | Add employer vacancy creation |
| `1c693d8` | 2026-08-10 | refactor: centralize business logic for companies, vacancies, and resumes into service layers |

---

<a id="us7"></a>
## US7 — Manage Job Vacancies

**Story.** As an Employer, I want to edit and delete my vacancies so that job information remains up to date.

| Role | Sprint | Deadline | Owners | Estimate | Status |
| --- | --- | --- | --- | --- | --- |
| Employer | 4 | 18.10.2026 | Daniyal (Dev), Kadyr (PM) | 6 | Completed |

**Pre-requirements.** Employer must have existing vacancies

### Acceptance criteria (from `US7QATest`)

**Scenario 1: Archiving a job**

- **Given** Employer on dashboard
- **When** Clicks archive on a vacancy
- **Then** Vacancy is removed from public search but kept in records

**Rules**

- Archived jobs remain accessible to already applied candidates.

### Added to the code

| Layer | Artifact | Responsibility |
| --- | --- | --- |
| Migration | `database/migrations/2026_11_01_000000_add_deleted_at_to_vacancies_table.php` | Soft delete preserves application history. |
| Migration | `database/migrations/2026_11_30_000005_add_slug_to_vacancies.php` | Stable public URLs. |
| Service | `app/Services/VacancyService.php` | `updateVacancy`, `archive`, `activate`, `deleteVacancy` with ownership rules. |
| Controller | `app/Http/Controllers/Web/VacancyController.php` | `edit`, `update`, `destroy`, `archive`, `activate`. |
| Controller | `app/Http/Controllers/Api/VacancyController.php` | `update`, `destroy`. |
| Request | `app/Http/Requests/Vacancy/UpdateVacancyRequest.php` | Update rules and salary range validation. |
| Middleware | `app/Http/Middleware/EnsureUserHasRole.php` | Employer-only management routes. |
| View | `resources/views/employer/vacancies/edit.blade.php` | Edit form with current values. |
| View | `resources/views/employer/dashboard.blade.php` | Management actions and status controls. |

### Code excerpts

**`app/Services/VacancyService.php` — `VacancyService::deleteVacancy()`**

```php
public function deleteVacancy(Vacancy $vacancy): bool
{
    if ($this->repository->hasApplications($vacancy)) {
        return false;
    }

    return $this->repository->delete($vacancy);
}
```

*A vacancy with applications cannot be deleted; the caller must archive it, which preserves the applicant's history.*

**`app/Http/Controllers/Web/VacancyController.php` — `VacancyController::destroy()`**

```php
public function destroy(Vacancy $vacancy): RedirectResponse
{
    $this->authorize('delete', $vacancy);

    if (! $this->vacancyService->deleteVacancy($vacancy)) {
        return back()->with('error', trans('release.vacancy_delete_blocked'));
    }

    return redirect()->route('employer.dashboard')
        ->with('success', trans('vacancies.deleted'));
}
```

*The policy check runs first; a blocked delete returns a flash error instead of a 500, and a successful delete keeps the soft-deleted record.*

**`app/Services/VacancyService.php` — `VacancyService::setVacancyAvailability()`**

```php
public function setVacancyAvailability(Vacancy $vacancy, bool $active): Vacancy
{
    return $this->repository->update($vacancy, ['is_active' => $active]);
}
```

*Archive and reactivate are the same operation with a boolean, so there is no duplicate code path.*

### Routes

| Method | URI | Handler |
| --- | --- | --- |
| GET | `/employer/vacancies/{vacancy}/edit` | `Web\VacancyController@edit` |
| PUT | `/employer/vacancies/{vacancy}` | `Web\VacancyController@update` |
| DELETE | `/employer/vacancies/{vacancy}` | `Web\VacancyController@destroy` |
| PATCH | `/employer/vacancies/{vacancy}/archive` | `Web\VacancyController@archive` |
| PATCH | `/employer/vacancies/{vacancy}/activate` | `Web\VacancyController@activate` |

### Tests

| Test file | What it verifies |
| --- | --- | --- |
| `tests/Feature/EmployerVacancyManagementTest.php` | Owner-only updates, deactivation, archive instead of delete when applications exist. |
| `tests/Feature/ReleaseReadinessTest.php` | Delete blocked with applications, archive keeps applicant access, slug stability. |
| `tests/Feature/Api/VacancyTest.php` | API owner/non-owner update and soft delete. |

### Commits

| Commit | Date | Subject |
| --- | --- | --- |
| `50c4332` | 2026-08-27 | refactor: profile management while restricting unauthorized access to inactive vacancies. |
| `7a781c8` | 2026-08-27 | feat: implement getActiveVacancies and update application status checks to use enum constants |
| `c323856` | 2026-11-02 | feat: A filter has been added and the employer’s office has been improved. |

---

<a id="us8"></a>
## US8 — Job Search & Filters

**Story.** As a Job Seeker, I want to search and filter vacancies so that I can quickly find suitable jobs.

| Role | Sprint | Deadline | Owners | Estimate | Status |
| --- | --- | --- | --- | --- | --- |
| Job Seeker | 4 | 18.10.2026 | Rakhat (Frontend), Daniyal (Dev), Kadyr (PM) | 7 | Completed |

**Pre-requirements.** Vacancies must exist in the database

### Acceptance criteria (from `US8QATest`)

**Scenario 1: Filtering by job type**

- **Given** User on job search page
- **When** Selects 'Internship' filter
- **Then** Only internship roles are displayed

**Rules**

- Default sorting is by newest first.

### Added to the code

| Layer | Artifact | Responsibility |
| --- | --- | --- |
| Request | `app/Http/Requests/Vacancy/SearchVacanciesRequest.php` | Validates and trims search, location, employment, opportunity type, source and salary. |
| Repository | `app/Repositories/Eloquent/VacancyRepository.php` | Search query builder: title/company/description, location, salary overlap, pagination. |
| Service | `app/Services/VacancyService.php` | `searchActiveVacancies` keeps inactive records out of the catalogue. |
| Controller | `app/Http/Controllers/Web/VacancyController.php` | `index` and `internships` render the filtered catalogue. |
| Controller | `app/Http/Controllers/Api/VacancyController.php` | JSON catalogue with the same filters. |
| View | `resources/views/vacancies/index.blade.php` | Sidebar filters, tabs and mobile toggle. |
| Component | `resources/views/components/filter-chip.blade.php` | Removable active-filter chips. |

### Code excerpts

**`app/Http/Requests/Vacancy/SearchVacanciesRequest.php` — `SearchVacanciesRequest::rules()`**

```php
public function rules(): array
{
    return [
        'q' => ['nullable', 'string', 'max:255'],
        'location' => ['nullable', 'string', 'max:255'],
        'employment_type' => ['nullable', Rule::enum(EmploymentType::class)],
        'opportunity_type' => ['nullable', Rule::enum(OpportunityType::class)],
        'source' => ['nullable', Rule::enum(VacancySource::class)],
        'salary_min' => ['nullable', 'integer', 'min:0'],
        'salary_max' => ['nullable', 'integer', 'min:0', Rule::when($this->filled('salary_min'), ['gte:salary_min'])],
    ];
}
```

*Every filter is optional and enum-backed; `salary_max` must be greater than or equal to `salary_min`, and text inputs are trimmed before validation.*

**`app/Repositories/Eloquent/VacancyRepository.php` — `VacancyRepository::activeVacanciesQuery() — search, location, type and source filters`**

```php
$search = $filters['q'] ?? null;
$location = $filters['location'] ?? null;
$employmentType = $filters['employment_type'] ?? null;
$opportunityType = $filters['opportunity_type'] ?? null;
$source = $filters['source'] ?? null;
$salaryMin = $filters['salary_min'] ?? null;
$salaryMax = $filters['salary_max'] ?? null;

return $this->model
    ->newQuery()
    ->with('company')
    ->where('is_active', true)
    ->when($search, function (Builder $query, string $search) {
        $term = "%{$search}%";

        $query->where(function (Builder $query) use ($term) {
            $query
                ->whereLike('title', $term)
                ->orWhereLike('description', $term)
                ->orWhereHas('company', fn (Builder $query) => $query->whereLike('name', $term));
        });
    })
    ->when($location, fn (Builder $query, string $location) => $query->whereLike('location', "%{$location}%"))
    ->when($employmentType, fn (Builder $query, string $type) => $query->where('employment_type', $type))
    ->when($opportunityType, fn (Builder $query, string $type) => $query->where('opportunity_type', $type))
    ->when($source, fn (Builder $query, string $value) => $query->where('source', $value))
```

*The public catalogue always starts from `is_active = true`. The `salary_min`/`salary_max` clauses follow the same `->when()` pattern and handle open-ended ranges.*

**`app/Repositories/Eloquent/VacancyRepository.php` — `VacancyRepository::paginateActiveVacancies()`**

```php
public function paginateActiveVacancies(array $filters = [], int $perPage = 12): LengthAwarePaginator
{
    return $this->activeVacanciesQuery($filters)
        ->latest()
        ->paginate($perPage);
}
```

*Pagination lives in the repository, so the controller and the API receive the same filtered query.*

### Routes

| Method | URI | Handler |
| --- | --- | --- |
| GET | `/vacancies` | `Web\VacancyController@index` |
| GET | `/internships` | `Web\VacancyController@internships` |
| GET | `/api/vacancies` | `Api\VacancyController@index` |

### Tests

| Test file | What it verifies |
| --- | --- | --- |
| `tests/Feature/VacancySearchTest.php` | 17 tests: search fields, location, employment, salary ranges, chips, pagination with filters. |
| `tests/Feature/OpportunityCatalogTest.php` | Catalogue filtering by opportunity type. |
| `tests/Feature/Api/VacancyTest.php` | API search/filter parity and invalid filter rejection. |

### Commits

| Commit | Date | Subject |
| --- | --- | --- |
| `9962b52` | 2026-08-24 | feat: implement vacancy search and location filtering functionality with pagination support |
| `c323856` | 2026-11-02 | feat: A filter has been added and the employer’s office has been improved. |

---

<a id="us9"></a>
## US9 — View Job Details

**Story.** As a Job Seeker, I want to view detailed information about a vacancy so that I can decide whether to apply.

| Role | Sprint | Deadline | Owners | Estimate | Status |
| --- | --- | --- | --- | --- | --- |
| Job Seeker | 5 | 25.10.2026 | Rakhat (Frontend), Kadyr (PM) | 4 | Completed |

**Pre-requirements.** Published vacancy must exist

### Acceptance criteria (from `US9QATest`)

**Scenario 1: Viewing active job**

- **Given** User clicks on a job card
- **When** Page loads
- **Then** Full details and active apply button are visible

**Rules**

- URL should be SEO friendly (e.g., /jobs/software-engineer).

### Added to the code

| Layer | Artifact | Responsibility |
| --- | --- | --- |
| Controller | `app/Http/Controllers/Web/VacancyController.php` | `show` renders an active vacancy or the owner's inactive preview by slug. |
| Controller | `app/Http/Controllers/Api/VacancyController.php` | JSON detail endpoint. |
| Resource | `app/Http/Resources/VacancyResource.php` | API representation of the opportunity. |
| Policy | `app/Policies/VacancyPolicy.php` | Public view for active records, owner preview for inactive ones. |
| View | `resources/views/vacancies/show.blade.php` | Full details, internship block, apply form, chat link, source link. |
| Component | `resources/views/components/vacancy-company-avatar.blade.php` | Company logo or initial, including external employers. |
| Component | `resources/views/components/favorite-button.blade.php` | Save control on the detail page. |

### Code excerpts

**`app/Http/Controllers/Web/VacancyController.php` — `VacancyController::show()`**

```php
public function show(Request $request, Vacancy $vacancy): View|RedirectResponse
{
    /** @var User|null $user */
    $user = $request->user('api');

    $application = $user !== null && $user->isApplicant()
        ? $this->applicationService->findApplicationForUserAndVacancy($user, $vacancy)
        : null;

    abort_unless(
        $vacancy->is_active || ($user !== null && ($user->can('view', $vacancy)
            || $application !== null)),
        404,
    );

    if ($request->path() !== 'jobs/'.$vacancy->slug) {
        return redirect()->route('vacancies.show', $vacancy, 301);
    }

    return view('vacancies.show', [
        'vacancy' => $this->vacancyService->getPublicVacancy($vacancy),
        'hasApplied' => $application !== null,
        'application' => $application,
        'userResume' => $user !== null ? $this->resumeService->findResumeForUser($user) : null,
        'isFavorite' => $user !== null && $user->isApplicant()
            ? $this->favoriteService->isFavorite($user, $vacancy)
            : false,
    ]);
}
```

*Inactive vacancies are visible only to the owner or to an applicant who already applied; legacy `/vacancies/{slug}` links redirect permanently to `/jobs/{slug}`.*

**`app/Policies/VacancyPolicy.php` — `VacancyPolicy::view()`**

```php
public function view(User $user, Vacancy $vacancy): bool
{
    return $vacancy->is_active || $vacancy->company?->user_id === $user->id;
}
```

*The policy expresses the same rule for every transport: active for everyone, inactive only for the owning company.*

### Routes

| Method | URI | Handler |
| --- | --- | --- |
| GET | `/jobs/{vacancy}` | `Web\VacancyController@show (slug binding)` |
| GET | `/api/vacancies/{vacancy}` | `Api\VacancyController@show` |

### Tests

| Test file | What it verifies |
| --- | --- | --- |
| `tests/Feature/Api/VacancyTest.php` | Active vacancies are public, inactive ones are hidden from the API. |
| `tests/Feature/EmployerVacancyManagementTest.php` | Only the owner can preview an inactive vacancy. |
| `tests/Feature/ReleaseReadinessTest.php` | Slug URLs are unique, stable and legacy links redirect. |

### Commits

| Commit | Date | Subject |
| --- | --- | --- |
| `b75d019` | 2026-10-12 | add pdf CV |
| `f98f351` | 2026-11-30 | feat: complete favorites, notifications, recommendations and release flows |

---

<a id="us10"></a>
## US10 — Apply for Job

**Story.** As a Job Seeker, I want to apply for a vacancy using my resume so that I can become a candidate.

| Role | Sprint | Deadline | Owners | Estimate | Status |
| --- | --- | --- | --- | --- | --- |
| Job Seeker | 5 | 25.10.2026 | Daniyal (Dev), Kadyr (PM) | 8 | Completed |

**Pre-requirements.** Resume and active vacancy must exist

### Acceptance criteria (from `US10QATest`)

**Scenario 1: Successful application**

- **Given** Job seeker with a complete profile is on job details
- **When** Clicks apply and confirms
- **Then** Application is sent to employer and confirmation email is triggered

**Rules**

- Application status defaults to 'Pending'.

### Added to the code

| Layer | Artifact | Responsibility |
| --- | --- | --- |
| Migration | `database/migrations/2025_06_25_000004_create_applications_table.php` | Applications with unique (vacancy_id, user_id) and status. |
| Model | `app/Models/Application.php` | Relations to vacancy, applicant, resume; status cast. |
| Enum | `app/Enums/ApplicationStatus.php` | Pending, reviewed, accepted, rejected. |
| Service | `app/Services/ApplicationService.php` | `submitApplication` checks activity, resume and duplicates, then writes inside a transaction. |
| Repository | `app/Repositories/Eloquent/ApplicationRepository.php` | Existence checks and persistence. |
| Controller | `app/Http/Controllers/Web/ApplicationController.php` | `store` for the Web apply form. |
| Controller | `app/Http/Controllers/Api/ApplicationController.php` | `store` for the API. |
| Request | `app/Http/Requests/Application/StoreApplicationRequest.php` | Cover letter and acceptable vacancy rules. |
| Policy | `app/Policies/ApplicationPolicy.php` | Applicant-only creation, ownership rules. |
| View | `resources/views/vacancies/show.blade.php` | Apply button/form state for eligible applicants. |
| View | `resources/views/applicant/dashboard.blade.php` | Application history after submission. |

### Code excerpts

**`app/Services/ApplicationService.php` — `ApplicationService::submitApplication()`**

```php
public function submitApplication(User $user, Vacancy $vacancy, ?string $coverLetter): ?Application
{
    if (! $vacancy->is_active) {
        return null;
    }

    $resume = $user->resumes()->first();

    if ($resume === null) {
        return null;
    }

    if ($this->repository->applicationExistsForUserAndVacancy($user, $vacancy)) {
        return null;
    }

    try {
        return $this->repository->create([
            'vacancy_id' => $vacancy->id,
            'user_id' => $user->id,
            'resume_id' => $resume->id,
            'cover_letter' => $coverLetter,
            'status' => ApplicationStatus::Pending,
        ]);
    } catch (UniqueConstraintViolationException) {
        // A concurrent request already created the same application.
        return null;
    }
}
```

*The service checks activity, resume presence and duplicates before writing. The unique index remains the final guard, and a concurrent duplicate is caught as `UniqueConstraintViolationException`.*

**`app/Http/Controllers/Web/ApplicationController.php` — `Web\ApplicationController::store()`**

```php
public function store(StoreApplicationRequest $request, Vacancy $vacancy): RedirectResponse
{
    abort_if($vacancy->isExternal(), 404);
    abort_unless($vacancy->is_active, 404);

    /** @var User $user */
    $user = $request->user();

    if (! $this->resumeService->userHasResume($user)) {
        return back()->with('error', trans('applications.resume_required'));
    }

    if ($this->applicationService->hasUserAppliedToVacancy($user, $vacancy)) {
        return back()->with('status', trans('applications.duplicate'));
    }

    $application = $this->applicationService->submitApplication(
        $user,
        $vacancy,
        $request->validated()['cover_letter'] ?? null,
    );

    if ($application === null) {
        return back()->with('error', trans('applications.submit_failed'));
    }

    return back()->with('status', trans('applications.submitted'));
}
```

*External hh.kz vacancies are rejected with 404, a missing resume redirects back with a message, and a duplicate never reaches the service.*

### Routes

| Method | URI | Handler |
| --- | --- | --- |
| POST | `/vacancies/{vacancy}/apply` | `Web\ApplicationController@store` |
| POST | `/api/applications` | `Api\ApplicationController@store` |

### Tests

| Test file | What it verifies |
| --- | --- | --- |
| `tests/Feature/Api/ApplicationTest.php` | No resume, duplicate application, inactive vacancy, ownership/status override attempts. |
| `tests/Feature/ApplicationFactoryTest.php` | Factory always uses the applicant's own resume. |
| `tests/Feature/ChatTest.php` | Chat opens only after an application exists. |

### Representative test

**`tests/Feature/Api/ApplicationTest.php` — `ApplicationTest::test_applicant_cannot_apply_twice_to_the_same_vacancy()`**

```php
public function test_applicant_cannot_apply_twice_to_the_same_vacancy(): void
{
    $applicant = User::factory()->applicant()->create();
    Resume::factory()->for($applicant)->create();
    $vacancy = Vacancy::factory()->create(['is_active' => true]);

    $this->actingAs($applicant, 'api')
        ->postJson('/api/applications', ['vacancy_id' => $vacancy->id])
        ->assertCreated();

    $this->actingAs($applicant, 'api')
        ->postJson('/api/applications', ['vacancy_id' => $vacancy->id])
        ->assertUnprocessable();

    $this->assertDatabaseCount('applications', 1);
}
```

*Two identical API calls: the first returns 201, the second 422, and the database still holds exactly one row.*

### Commits

| Commit | Date | Subject |
| --- | --- | --- |
| `16b6425` | 2026-08-24 | feat: implement secure vacancy application logic and add comprehensive feature tests |
| `7a781c8` | 2026-08-27 | feat: implement getActiveVacancies and update application status checks to use enum constants |
| `7635f4c` | 2026-12-07 | fix: secure API access and harden chat |

---

<a id="us11"></a>
## US11 — View Applications

**Story.** As an Employer, I want to view received applications so that I can review candidates.

| Role | Sprint | Deadline | Owners | Estimate | Status |
| --- | --- | --- | --- | --- | --- |
| Employer | 6 | 01.11.2026 | Daniyal (Dev), Kadyr (PM), Nurasyl (BA) | 7 | Completed |

**Pre-requirements.** Employer must have published vacancies

### Acceptance criteria (from `US11QATest`)

**Scenario 1: Reviewing applicants**

- **Given** Employer navigates to vacancy applicants
- **When** Page loads
- **Then** List of candidates and their resumes are displayed

**Rules**

- List should be sortable by application date or match score.

### Added to the code

| Layer | Artifact | Responsibility |
| --- | --- | --- |
| Service | `app/Services/ApplicationService.php` | `getApplicationsForEmployer` scopes by the employer's company. |
| Repository | `app/Repositories/Eloquent/ApplicationRepository.php` | Company-scoped queries with eager loading. |
| Controller | `app/Http/Controllers/Web/ApplicationController.php` | `index` for the employer application list. |
| Controller | `app/Http/Controllers/Api/ApplicationController.php` | `index` and `show` with ownership checks. |
| Policy | `app/Policies/ApplicationPolicy.php` | Employers may read only applications to their vacancies. |
| Controller | `app/Http/Controllers/Web/DashboardController.php` | Employer dashboard funnel and recent applications. |
| Service | `app/Services/PlatformStatsService.php` | Aggregates used by dashboards. |
| View | `resources/views/employer/applications/index.blade.php` | Candidate list with resume, match score and status. |
| View | `resources/views/employer/dashboard.blade.php` | Application funnel and quick actions. |

### Code excerpts

**`app/Services/ApplicationService.php` — `ApplicationService::getApplicationsForEmployer()`**

```php
public function getApplicationsForEmployer(User $user): Collection
{
    return $user->company
        ? $this->repository->getApplicationsForCompany($user->company)
        : new Collection;
}
```

*An employer without a company receives an empty collection instead of an unscoped list.*

**`app/Repositories/Eloquent/ApplicationRepository.php` — `ApplicationRepository::getApplicationsForCompany()`**

```php
public function getApplicationsForCompany(Company $company): Collection
{
    return $this->model
        ->newQuery()
        ->with(['user', 'resume.experiences', 'resume.educations', 'vacancy.company'])
        ->whereHas('vacancy', fn ($query) => $query->where('company_id', $company->id))
        ->latest()
        ->get();
}
```

*The company scope is applied in SQL with `whereHas('vacancy', ...)`, not filtered in PHP after loading everything.*

**`app/Policies/ApplicationPolicy.php` — `ApplicationPolicy::view()`**

```php
public function view(User $user, Application $application): bool
{
    return $application->user_id === $user->id
        || $application->vacancy?->company?->user_id === $user->id;
}
```

*The applicant and the owning employer are the only readers; the null-safe `company?->user_id` keeps external vacancies safe.*

### Routes

| Method | URI | Handler |
| --- | --- | --- |
| GET | `/employer/applications` | `Web\ApplicationController@index` |
| GET | `/api/applications` | `Api\ApplicationController@index` |
| GET | `/api/applications/{application}` | `Api\ApplicationController@show` |

### Tests

| Test file | What it verifies |
| --- | --- | --- |
| `tests/Feature/Api/ApplicationTest.php` | Employer sees only their company's applications; foreign application cannot be shown. |
| `tests/Feature/ReleaseReadinessTest.php` | Homepage statistics use real data. |

### Representative test

**`tests/Feature/Api/ApplicationTest.php` — `ApplicationTest::test_employer_sees_only_their_company_applications()`**

```php
public function test_employer_sees_only_their_company_applications(): void
{
    [$employer, , , , , $ownApplication] = $this->applicationForEmployer();
    [, , , , , $foreignApplication] = $this->applicationForEmployer();

    $response = $this->actingAs($employer, 'api')->getJson('/api/applications');

    $response->assertOk();

    $ids = collect($response->json('data'))->pluck('id')->all();

    $this->assertSame([$ownApplication->id], $ids);
    $this->assertNotContains($foreignApplication->id, $ids);
}
```

*Two employers, two applications: the response contains the employer's own application id and not the foreign one.*

### Commits

| Commit | Date | Subject |
| --- | --- | --- |
| `a478cbb` | 2026-08-12 | feat: implement authorization checks in controllers and organize API routes by user role middleware |
| `a122f6e` | 2026-08-27 | feat: update employer dashboard to display dynamic application funnel statistics with calculated progress bars |
| `f98f351` | 2026-11-30 | feat: complete favorites, notifications, recommendations and release flows |

---

<a id="us12"></a>
## US12 — Update Application Status

**Story.** As an Employer, I want to update the status of an application so that candidates can know the result of the hiring process.

| Role | Sprint | Deadline | Owners | Estimate | Status |
| --- | --- | --- | --- | --- | --- |
| Employer | 6 | 01.11.2026 | Daniyal (Dev), Kadyr (PM), Nurasyl (BA) | 6 | Completed |

**Pre-requirements.** Application must exist

### Acceptance criteria (from `US12QATest`)

**Scenario 1: Rejecting a candidate**

- **Given** Employer is viewing candidate details
- **When** Changes status to 'Rejected'
- **Then** Candidate is updated and receives a polite rejection email

**Rules**

- Once 'Hired', the vacancy can prompt to automatically close.

### Added to the code

| Layer | Artifact | Responsibility |
| --- | --- | --- |
| Service | `app/Services/ApplicationService.php` | `updateApplicationStatus` validates the transition and notifies the applicant. |
| Controller | `app/Http/Controllers/Web/ApplicationController.php` | `updateStatus` for the employer form. |
| Controller | `app/Http/Controllers/Api/ApplicationController.php` | `update` restricted to the status field. |
| Request | `app/Http/Requests/Web/UpdateApplicationStatusRequest.php` | Accept only known statuses. |
| Enum | `app/Enums/ApplicationStatus.php` | Shared status values and labels. |
| Notification | `app/Notifications/ApplicationStatusChanged.php` | In-app notification with the new status. |
| Service | `app/Services/NotificationService.php` | Creates database notifications and optional email. |
| View | `resources/views/components/application-status.blade.php` | Status badge shared by both dashboards. |

### Code excerpts

**`app/Services/ApplicationService.php` — `ApplicationService::updateApplicationStatus()`**

```php
public function updateApplicationStatus(Application $application, ApplicationStatus $status): Application
{
    if ($application->status === $status) {
        return $application;
    }

    $updated = $this->repository->update($application, ['status' => $status]);

    $updated->loadMissing('vacancy.company');
    $updated->user->notify(new ApplicationStatusChanged($updated));

    return $updated;
}
```

*Saving the same status returns early, which suppresses duplicate notifications for a repeated click.*

**`app/Notifications/ApplicationStatusChanged.php` — `ApplicationStatusChanged::via()`**

```php
public function via(object $notifiable): array
{
    $channels = ['database'];

    if ($notifiable->email_notifications_enabled ?? true) {
        $channels[] = 'mail';
    }

    return $channels;
}
```

*In-app notifications are always written; email is added only when the user kept `email_notifications_enabled`.*

### Routes

| Method | URI | Handler |
| --- | --- | --- |
| PATCH | `/employer/applications/{application}/status` | `Web\ApplicationController@updateStatus` |
| PATCH | `/api/applications/{application}` | `Api\ApplicationController@update` |

### Tests

| Test file | What it verifies |
| --- | --- | --- |
| `tests/Feature/Api/ApplicationTest.php` | Only the status can be changed over the API; ownership enforced. |
| `tests/Feature/NotificationsTest.php` | Status change creates one notification, duplicates are suppressed, email respects preferences. |

### Representative test

**`tests/Feature/NotificationsTest.php` — `NotificationsTest::test_status_change_creates_an_in_app_notification_and_renders_it()`**

```php
public function test_status_change_creates_an_in_app_notification_and_renders_it(): void
{
    [$employer, $applicant, $application] = $this->applicationForEmployer();

    $this->actingAs($employer, 'api')
        ->patch(route('employer.applications.status', $application), [
            'status' => ApplicationStatus::Accepted->value,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('notifications', [
        'notifiable_id' => $applicant->id,
        'notifiable_type' => $applicant->getMorphClass(),
    ]);

    $this->actingAs($applicant, 'api')
        ->get(route('notifications.index'))
        ->assertOk()
        ->assertSee('data-notification-id', false)
        ->assertSee($application->vacancy->title)
        ->assertSee(ApplicationStatus::Accepted->label());
}
```

*The status update asserts a database notification for the applicant and checks that the notification centre renders the vacancy and the new status.*

### Commits

| Commit | Date | Subject |
| --- | --- | --- |
| `7a781c8` | 2026-08-27 | feat: implement getActiveVacancies and update application status checks to use enum constants |
| `a122f6e` | 2026-08-27 | feat: update employer dashboard to display dynamic application funnel statistics with calculated progress bars |
| `f98f351` | 2026-11-30 | feat: complete favorites, notifications, recommendations and release flows |

---

<a id="us13"></a>
## US13 — Favorites & Notifications

**Story.** As a Job Seeker, I want to save vacancies and receive notifications about application updates.

| Role | Sprint | Deadline | Owners | Estimate | Status |
| --- | --- | --- | --- | --- | --- |
| Job Seeker | 7 | 08.11.2026 | Rakhat (Frontend), Daniyal (Dev), Kadyr (PM) | 6 | Completed |

**Pre-requirements.** User must be authenticated

### Acceptance criteria (from `US13QATest`)

**Scenario 1: Saving a job**

- **Given** User views job details
- **When** Clicks the bookmark icon
- **Then** Job is added to the user's saved list

**Rules**

- Notifications can be marked as read.

### Added to the code

| Layer | Artifact | Responsibility |
| --- | --- | --- |
| Migration | `database/migrations/2026_11_30_000001_create_favorites_table.php` | Unique (user_id, vacancy_id). |
| Migration | `database/migrations/2026_11_30_000002_create_notifications_table.php` | Laravel database notifications. |
| Migration | `database/migrations/2026_11_30_000003_add_email_notifications_enabled_to_users_table.php` | Per-user email preference. |
| Model | `app/Models/Favorite.php` | Saved opportunity relation. |
| Service | `app/Services/FavoriteService.php` | Toggle and owner-scoped listing. |
| Service | `app/Services/NotificationService.php` | Unread counts, mark-read, preferences. |
| Repository | `app/Repositories/Eloquent/NotificationRepository.php` | Notification queries and pagination. |
| Controller | `app/Http/Controllers/Web/FavoriteController.php` | `index` and `toggle`. |
| Controller | `app/Http/Controllers/Web/NotificationController.php` | `index`, `recent`, `unreadCount`, `open`, `markAsRead`, `markAllAsRead`. |
| View | `resources/views/favorites/index.blade.php` | Saved opportunities page. |
| View | `resources/views/notifications/index.blade.php` | Notification centre with unread filter. |
| Component | `resources/views/components/notification-bell.blade.php` | Header bell with unread counter. |
| JavaScript | `resources/js/notifications.js` | Polling and mark-as-read interactions. |

### Code excerpts

**`app/Services/FavoriteService.php` — `FavoriteService::toggleFavorite()`**

```php
public function toggleFavorite(User $user, Vacancy $vacancy): bool
{
    if ($this->repository->isFavorite($user, $vacancy)) {
        $this->repository->deleteFavorite($user, $vacancy);

        return false;
    }

    $this->repository->createFavorite($user, $vacancy);

    return true;
}
```

*The toggle returns the new state, which the controller uses to choose the "added" or "removed" flash message. The unique pair is enforced by the database.*

**`app/Repositories/Eloquent/NotificationRepository.php` — `NotificationRepository::markAsRead()`**

```php
public function markAsRead(User $user, string $notificationId): bool
{
    return $this->queryFor($user)
        ->whereKey($notificationId)
        ->whereNull('read_at')
        ->update(['read_at' => now()]) > 0;
}
```

*Read state is updated only for the current user's notification and only when it is still unread; another user's UUID cannot be marked.*

**`app/Http/Controllers/Web/NotificationController.php` — `Web\NotificationController::unreadCount()`**

```php
public function unreadCount(Request $request): JsonResponse
{
    return response()->json([
        'count' => $this->notifications->unreadCountFor($request->user()),
    ]);
}
```

*The header polls this JSON endpoint; the response is a single integer, so the cost stays constant as notifications grow.*

### Routes

| Method | URI | Handler |
| --- | --- | --- |
| GET | `/favorites` | `Web\FavoriteController@index` |
| POST | `/vacancies/{vacancy}/favorite` | `Web\FavoriteController@toggle` |
| GET | `/notifications` | `Web\NotificationController@index` |
| GET | `/notifications/recent` | `Web\NotificationController@recent` |
| PATCH | `/notifications/{notification}/read` | `Web\NotificationController@markAsRead` |
| POST | `/notifications/read-all` | `Web\NotificationController@markAllAsRead` |

### Tests

| Test file | What it verifies |
| --- | --- | --- |
| `tests/Feature/FavoritesTest.php` | Guests blocked, toggle in/out, saved page, employers blocked, owner-only list. |
| `tests/Feature/NotificationsTest.php` | 15 tests: creation, dedupe, read state, filters, endpoints, preferences, badge. |
| `tests/Feature/HeaderTest.php` | Notification badge and role-aware header. |

### Commits

| Commit | Date | Subject |
| --- | --- | --- |
| `f98f351` | 2026-11-30 | feat: complete favorites, notifications, recommendations and release flows |
| `5f82086` | 2026-12-07 | feat: improve UI/UX for notifications, email verification and forms |

---

<a id="us14"></a>
## US14 — Job Recommendations & Matching

**Story.** As a Job Seeker, I want to receive recommended vacancies based on my skills and experience so that I can find relevant jobs faster.

| Role | Sprint | Deadline | Owners | Estimate | Status |
| --- | --- | --- | --- | --- | --- |
| Job Seeker | 7 | 08.11.2026 | Daniyal (Dev), Bexultan (Data Analyst), Kadyr (PM) | 8 | Completed |

**Pre-requirements.** Profile, skills and vacancies must exist

### Acceptance criteria (from `US14QATest`)

**Scenario 1: Viewing recommendations**

- **Given** User has a complete skill profile and logs in
- **When** Views the dashboard
- **Then** Top 5 matching jobs are displayed based on skill overlap

**Rules**

- Match score percentage should be visible to the user.

### Added to the code

| Layer | Artifact | Responsibility |
| --- | --- | --- |
| Service | `app/Services/VacancyRecommendationService.php` | `recommendForUser` / `matchResume`: skill overlap, city, salary, internship academic criteria. |
| Value object | `app/Services/Recommendations/VacancyMatch.php` | Vacancy, score, matched skills, city flag and explanation keys. |
| Repository | `app/Repositories/Eloquent/VacancyRepository.php` | Candidate pool of active vacancies. |
| Controller | `app/Http/Controllers/Web/VacancyController.php` | `recommended` page with all matches. |
| Controller | `app/Http/Controllers/Web/DashboardController.php` | Top five matches on the applicant dashboard. |
| View | `resources/views/vacancies/recommended.blade.php` | Match list with score and reasons. |
| View | `resources/views/applicant/dashboard.blade.php` | Recommendation cards and resume prompt. |

### Code excerpts

**`app/Services/VacancyRecommendationService.php` — `VacancyRecommendationService::recommendForUser()`**

```php
public function recommendForUser(User $user, ?int $limit = null): Collection
{
    $resume = $this->resumes->findResumeForUser($user);

    if ($resume === null || empty($resume->skills)) {
        return collect();
    }

    $skills = $this->normalizeSkills($resume->skills);

    if ($skills === []) {
        return collect();
    }

    $matches = $this->vacancies->getActiveVacancies([])
        ->map(fn (Vacancy $vacancy): ?VacancyMatch => $this->matchVacancy($resume, $vacancy, $skills))
        ->filter()
        ->sort(function (VacancyMatch $left, VacancyMatch $right): int {
            return ($right->score <=> $left->score)
                ?: ($right->vacancy->created_at <=> $left->vacancy->created_at);
        })
        ->values();

    return $limit !== null ? $matches->take($limit) : $matches;
}
```

*Only vacancies with at least one matched skill are kept, then results are sorted by score with creation date as the tie-breaker. The dashboard passes a limit of five.*

**`app/Services/Recommendations/VacancyMatch.php` — `Recommendations\VacancyMatch`**

```php
readonly class VacancyMatch
{
    /**
     * @param  array<int, string>  $matchedSkills
     * @param  array<int, string>  $reasons
     */
    public function __construct(
        public Vacancy $vacancy,
        public int $score,
        public array $matchedSkills,
        public bool $cityMatches,
        public array $reasons = [],
    ) {}
}
```

*A readonly value object: the score is never recalculated in the view, and `reasons` carries translation keys such as `skills`, `city` or `study_program`.*

**`resources/views/vacancies/recommended.blade.php` — `explanation chips`**

```blade
@if (! empty($match->reasons))
    <div class="mt-2 flex flex-wrap gap-1.5">
        @foreach ($match->reasons as $reason)
            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">{{ __('recommendations.reasons.' . $reason) }}</span>
        @endforeach
    </div>
@endif
```

*Each reason key is translated, so the same match explanation works in Russian, Kazakh and English.*

### Routes

| Method | URI | Handler |
| --- | --- | --- |
| GET | `/recommendations` | `Web\VacancyController@recommended` |
| GET | `/applicant/dashboard` | `Web\DashboardController@applicant` |

### Tests

| Test file | What it verifies |
| --- | --- | --- |
| `tests/Feature/RecommendationsTest.php` | Skill-based scores, dashboard limit of five, page access, prompts, employer restriction. |
| `tests/Feature/ReleaseReadinessTest.php` | Demo catalogue supports top-five matching. |

### Representative test

**`tests/Feature/RecommendationsTest.php` — `RecommendationsTest::test_dashboard_limits_recommendations_to_five()`**

```php
public function test_dashboard_limits_recommendations_to_five(): void
{
    $user = User::factory()->applicant()->create();
    Resume::factory()->for($user)->create([
        'skills' => ['PHP'],
        'city' => 'Алматы',
    ]);

    $company = Company::factory()->create();

    foreach (range(1, 7) as $index) {
        Vacancy::factory()->for($company)->create([
            'title' => "PHP Developer {$index}",
            'description' => 'PHP development.',
            'is_active' => true,
        ]);
    }

    $response = $this->actingAs($user, 'api')->get(route('applicant.dashboard'));

    $response->assertOk();
    $this->assertCount(5, $response->viewData('recommendations'));
}
```

*Seven matching vacancies are created; the dashboard view receives exactly five, proving the limit is applied in the service.*

### Commits

| Commit | Date | Subject |
| --- | --- | --- |
| `f98f351` | 2026-11-30 | feat: complete favorites, notifications, recommendations and release flows |
| `db64fb7` | 2026-12-07 | feat: add internships, academic profiles and student directory |

---

<a id="extensions"></a>
## Beyond the 14 planned stories (US15–US18)

These stories were delivered after the initial PM plan and are documented in the
requirements section of the main PDF. They are listed here for completeness.

### US15 — Chat per application

**Story.** As a student and employer, I want a chat per application so that we can discuss the opportunity after applying.

| Layer | Artifact |
| --- | --- |
| Migration | `database/migrations/2026_12_07_000001_create_conversations_table.php` |
| Migration | `database/migrations/2026_12_07_000002_create_messages_table.php` |
| Service | `app/Services/ConversationService.php` |
| Repository | `app/Repositories/Eloquent/ConversationRepository.php` |
| Controller | `app/Http/Controllers/Web/ConversationController.php` |
| Policy | `app/Policies/ConversationPolicy.php` |
| Notification | `app/Notifications/NewChatMessage.php` |
| View | `resources/views/chat/show.blade.php` |
| JavaScript | `resources/js/chat.js` |

| Test file | What it verifies |
| --- | --- |
| `tests/Feature/ChatTest.php` | 20 tests: one conversation per application, participant access, notifications, polling, history. |

### Code excerpts

**`app/Services/ConversationService.php` — `ConversationService::sendMessage()`**

```php
public function sendMessage(Conversation $conversation, User $sender, string $body): Message
{
    $this->assertParticipant($conversation, $sender);

    $message = DB::transaction(function () use ($conversation, $sender, $body): Message {
        $message = $this->messages->createInConversation($conversation, $sender, $body);

        $conversation->forceFill(['last_message_at' => now()])->save();

        return $message;
    });

    $recipient = $conversation->counterpartFor($sender);

    $recipient?->notify(new NewChatMessage($conversation, $message, $sender));

    return $message;
}
```

*Participation is asserted first, the message and the conversation timestamp are written in one transaction, and the counterpart is notified afterwards.*

**Introduced in:** `bb1d2aa` — feat: add applicant-employer chat per application (2026-12-07).

### US16 — Internships and academic profile

**Story.** As a student, I want internships and an academic profile so that I can find opportunities that fit my study programme and interests.

| Layer | Artifact |
| --- | --- |
| Migration | `database/migrations/2026_12_07_000005_add_opportunity_fields_to_vacancies_table.php` |
| Migration | `database/migrations/2026_12_07_000006_add_academic_profile_to_resumes_table.php` |
| Enum | `app/Enums/OpportunityType.php` |
| Service | `app/Services/VacancyRecommendationService.php` |
| Controller | `app/Http/Controllers/Web/VacancyController.php` |

| Test file | What it verifies |
| --- | --- |
| `tests/Feature/OpportunityCatalogTest.php` | Internship fields and catalogue filtering. |
| `tests/Feature/AcademicProfileTest.php` | Academic fields, visibility and validation. |

### Code excerpts

**`app/Services/VacancyRecommendationService.php` — `VacancyRecommendationService::studyProgramMatches()`**

```php
private function studyProgramMatches(Resume $resume, Vacancy $vacancy, string $haystack): bool
{
    $programs = collect([
        $resume->study_program,
        $resume->faculty,
        $resume->university,
    ])->filter();

    if ($programs->isEmpty()) {
        return false;
    }

    $target = mb_strtolower(trim((string) ($vacancy->required_study_program ?: $haystack)));

    return $programs->contains(fn (string $program): bool => mb_stripos($target, mb_strtolower($program)) !== false);
}
```

*The study programme, faculty and university are compared with the internship's required programme or the vacancy text.*

**`app/Services/VacancyRecommendationService.php` — `VacancyRecommendationService::languageMatches()`**

```php
private function languageMatches(Resume $resume, Vacancy $vacancy): bool
{
    $required = trim((string) $vacancy->language);

    if ($required === '') {
        return true;
    }

    return collect($resume->languages ?? [])
        ->filter()
        ->contains(fn (string $language): bool => mb_stripos($language, $required) !== false || mb_stripos($required, $language) !== false);
}
```

*A vacancy without a language requirement matches everyone; otherwise the resume languages are compared case-insensitively.*

**Introduced in:** `db64fb7` — feat: add internships, academic profiles and student directory (2026-12-07).

### US17 — Student directory and invitations

**Story.** As a head hunter, I want a directory of students open to offers and an invitation action so that I can reach suitable candidates.

| Layer | Artifact |
| --- | --- |
| Migration | `database/migrations/2026_12_07_000007_create_invitations_table.php` |
| Model | `app/Models/Invitation.php` |
| Service | `app/Services/InvitationService.php` |
| Controller | `app/Http/Controllers/Web/StudentController.php` |
| Notification | `app/Notifications/InvitationReceived.php` |
| View | `resources/views/students/index.blade.php` |

| Test file | What it verifies |
| --- | --- |
| `tests/Feature/StudentDirectoryTest.php` | Consent-based visibility, filters, match score, unique invitation, notification. |

### Code excerpts

**`app/Http/Controllers/Web/StudentController.php` — `Web\StudentController::invite()`**

```php
public function invite(StoreInvitationRequest $request, Resume $resume): RedirectResponse
{
    abort_unless($resume->is_active && $resume->open_to_offers, 404);

    /** @var Vacancy $vacancy */
    $vacancy = Vacancy::query()->findOrFail($request->integer('vacancy_id'));

    abort_unless($vacancy->is_active && $resume->user->isApplicant(), 404);

    $this->authorize('update', $vacancy);

    $this->invitations->invite(
        $vacancy,
        $resume->user,
        $request->user(),
        $request->validated('message'),
    );

    return back()->with('success', trans('students.invited'));
}
```

*The invitation is allowed only for an active resume that opted in to offers and for a vacancy the head hunter owns.*

**`app/Services/InvitationService.php` — `InvitationService::invite()`**

```php
public function invite(Vacancy $vacancy, User $student, User $headHunter, ?string $message = null): Invitation
{
    $invitation = $this->repository->firstOrCreateFor($vacancy, $student, $headHunter, $message);

    if ($invitation->wasRecentlyCreated) {
        $student->notify(new InvitationReceived($invitation));
    }

    return $invitation;
}
```

*`firstOrCreate` makes the invitation idempotent; the student is notified only when a new row was actually created.*

**Introduced in:** `db64fb7` — feat: add internships, academic profiles and student directory (2026-12-07).

### US18 — hh.kz RSS import

**Story.** As a visitor, I want to see public hh.kz vacancies with a link to the original so that the catalogue is useful from the first visit.

| Layer | Artifact |
| --- | --- |
| Migration | `database/migrations/2026_12_07_000008_add_external_source_to_vacancies_table.php` |
| Service | `app/Services/Hh/HhRssClient.php` |
| Service | `app/Services/Hh/HhRssVacancyImporter.php` |
| Command | `app/Console/Commands/ImportHhRssVacancies.php` |
| Schedule | `routes/console.php` |

| Test file | What it verifies |
| --- | --- |
| `tests/Feature/HhRssImportTest.php` | Parsing, dedupe by external id, read-only external records, no local applications. |

### Code excerpts

**`app/Services/Hh/HhRssVacancyImporter.php` — `HhRssVacancyImporter::mapItem()`**

```php
private function mapItem(array $item): array
{
    $plain = trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode($item['description']))) ?? '');
    $company = $this->field($plain, 'Вакансия компании:');
    $region = $this->field($plain, 'Регион:');
    $salaryText = $this->field($plain, 'Предполагаемый уровень месячного дохода:');
    [$salaryFrom, $salaryTo] = $this->salary($salaryText);
    $isInternship = preg_match('/(стаж|интерн|intern|trainee)/iu', $item['title'].' '.$plain) === 1;

    $descriptionParts = array_filter([
        $company ? 'Компания: '.$company : null,
        $region ? 'Регион: '.$region : null,
        $salaryText ? 'Доход: '.$salaryText : null,
    ]);

    return [
        'company_id' => null,
        'title' => Str::limit($item['title'], 255, ''),
        'description' => implode("\n", $descriptionParts),
        'salary_from' => $salaryFrom,
        'salary_to' => $salaryTo,
        'currency' => 'KZT',
        'employment_type' => $isInternship ? EmploymentType::Internship->value : EmploymentType::FullTime->value,
        'opportunity_type' => $isInternship ? OpportunityType::Internship->value : OpportunityType::Job->value,
        'location' => $region ? Str::limit($region, 255, '') : null,
        'is_active' => true,
        'is_external' => true,
        'external_url' => $item['link'],
        'external_company_name' => $company ? Str::limit($company, 255, '') : null,
        'external_company_logo' => null,
        'source_published_at' => $this->publishedAt($item['pubDate']),
        'imported_at' => now(),
        'raw_payload' => [
            'title' => $item['title'],
            'link' => $item['link'],
            'guid' => $item['guid'],
            'pubDate' => $item['pubDate'],
            'description' => $plain,
        ],
    ];
}
```

*RSS fields are mapped to a local vacancy, internship detection is keyword-based, and the record is stored with `company_id = null`, `is_external = true` and the original URL.*

**Introduced in:** `33488fa` — feat: import hh.kz vacancies via RSS (2026-12-07).

---

## Verification

All artifact paths in this document were checked against the working tree when it was
generated. Automated tests are run with `php artisan test` (222 tests, 1042 assertions);
code style with `vendor/bin/pint --test`; static analysis with `composer analyse`.

Regenerate this file with:

```bash
cd docs/project-8-documentation
python3 build_user_stories.py
```
