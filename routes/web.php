<?php

use App\Http\Controllers\Web\ApplicationController;
use App\Http\Controllers\Web\AssistantController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CompanyController;
use App\Http\Controllers\Web\ConversationController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\EmailVerificationController;
use App\Http\Controllers\Web\FavoriteController;
use App\Http\Controllers\Web\NotificationController;
use App\Http\Controllers\Web\PasswordResetController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\ResumeAutofillController;
use App\Http\Controllers\Web\ResumeController;
use App\Http\Controllers\Web\StudentController;
use App\Http\Controllers\Web\VacancyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::post('/locale/{locale}', fn () => back())->name('locale.switch');
Route::view('/help', 'pages.info', ['page' => 'help'])->name('help');
Route::view('/contacts', 'pages.info', ['page' => 'contacts'])->name('contacts');
Route::view('/terms', 'pages.info', ['page' => 'terms'])->name('terms');
Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');

Route::get('/vacancies', [VacancyController::class, 'index'])->name('vacancies.index');
Route::get('/internships', [VacancyController::class, 'internships'])->name('internships.index');
Route::get('/jobs/{vacancy}', [VacancyController::class, 'show'])->name('vacancies.show');
Route::get('/vacancies/{vacancy}', [VacancyController::class, 'show']);

Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show');
Route::view('/employers', 'employers.index')->name('employers.index');

Route::post('/assistant/ask', [AssistantController::class, 'ask'])
    ->middleware('throttle:assistant')
    ->name('assistant.ask');

Route::middleware('guest:api')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register')->name('register.store');

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotPasswordForm'])
        ->name('forgot-password');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
        ->middleware('throttle:6,1')
        ->name('password.email');

});

Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
    ->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])
    ->middleware('throttle:6,1')
    ->name('password.store');

Route::middleware('auth:api')->group(function () {
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')->name('verification.send');
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])
        ->name('verification.notice');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::patch('/profile/company', [ProfileController::class, 'updateCompany'])
        ->middleware('role:employer')->name('profile.company');
    Route::patch('/profile/notifications', [ProfileController::class, 'updateNotifications'])
        ->name('profile.notifications');

    Route::get('/dashboard', fn () => redirect()->route('home'))
        ->middleware('dashboard.redirect')
        ->name('dashboard');

    Route::get('/employer/dashboard', [DashboardController::class, 'employer'])
        ->middleware('role:employer')
        ->name('employer.dashboard');

    Route::middleware('role:employer')->group(function () {
        Route::patch('/employer/vacancies/{vacancy}/archive', [VacancyController::class, 'archive'])->name('employer.vacancies.archive');
        Route::patch('/employer/vacancies/{vacancy}/activate', [VacancyController::class, 'activate'])->name('employer.vacancies.activate');
        Route::get('/employer/vacancies/create', [VacancyController::class, 'create'])
            ->name('employer.vacancies.create');
        Route::post('/employer/vacancies', [VacancyController::class, 'store'])
            ->name('employer.vacancies.store');
        Route::get('/employer/vacancies/{vacancy}/edit', [VacancyController::class, 'edit'])
            ->name('employer.vacancies.edit');
        Route::put('/employer/vacancies/{vacancy}', [VacancyController::class, 'update'])
            ->name('employer.vacancies.update');
        Route::delete('/employer/vacancies/{vacancy}', [VacancyController::class, 'destroy'])
            ->name('employer.vacancies.destroy');

        Route::get('/employer/applications', [ApplicationController::class, 'index'])
            ->name('employer.applications.index');
        Route::get('/employer/students', [StudentController::class, 'index'])
            ->name('students.index');
        Route::post('/employer/students/{resume}/invite', [StudentController::class, 'invite'])
            ->name('students.invite');
        Route::patch('/employer/applications/{application}/status', [ApplicationController::class, 'updateStatus'])
            ->name('employer.applications.status');
    });

    Route::get('/applicant/dashboard', [DashboardController::class, 'applicant'])
        ->middleware('role:applicant')
        ->name('applicant.dashboard');

    Route::middleware('role:applicant')->group(function () {
        Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
        Route::get('/saved', [FavoriteController::class, 'index'])->name('favorites.saved');
        Route::get('/recommendations', [VacancyController::class, 'recommended'])->name('vacancies.recommended');
    });

    Route::post('/vacancies/{vacancy}/favorite', [FavoriteController::class, 'toggle'])
        ->middleware('role:applicant')
        ->withTrashed()
        ->name('favorites.toggle');

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::get('/notifications/recent', [NotificationController::class, 'recent'])
        ->name('notifications.recent');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])
        ->name('notifications.unread-count');
    Route::get('/notifications/{notification}/open', [NotificationController::class, 'open'])
        ->name('notifications.open');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');

    Route::get('/applications/{application}/chat', [ConversationController::class, 'start'])
        ->name('conversations.start');
    Route::get('/messages/unread-count', [ConversationController::class, 'unreadCount'])
        ->name('conversations.unread-count');
    Route::get('/messages', [ConversationController::class, 'index'])
        ->name('conversations.index');
    Route::get('/messages/{conversation}', [ConversationController::class, 'show'])
        ->name('conversations.show');
    Route::post('/messages/{conversation}', [ConversationController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('conversations.store');
    Route::get('/messages/{conversation}/feed', [ConversationController::class, 'feed'])
        ->name('conversations.feed');
    Route::get('/messages/{conversation}/history', [ConversationController::class, 'history'])
        ->name('conversations.history');

    Route::post('/vacancies/{vacancy}/apply', [ApplicationController::class, 'store'])
        ->middleware('role:applicant')
        ->name('applications.store');

    Route::get('/resume/create', [ResumeController::class, 'create'])
        ->middleware('role:applicant')
        ->name('resumes.create');

    Route::post('/resume/autofill', ResumeAutofillController::class)
        ->middleware(['role:applicant', 'throttle:resume-autofill'])
        ->name('resumes.autofill');

    Route::post('/resume/create', [ResumeController::class, 'store'])
        ->middleware('role:applicant')
        ->name('resumes.store');

    Route::get('/resume/{resume}/edit', [ResumeController::class, 'edit'])
        ->middleware('role:applicant')
        ->name('resumes.edit');

    Route::put('/resume/{resume}', [ResumeController::class, 'update'])
        ->middleware('role:applicant')
        ->name('resumes.update');

    Route::get('/resume/{resume}/file', [ResumeController::class, 'downloadFile'])
        ->middleware('role:applicant,employer')
        ->name('resumes.file.download');
});
