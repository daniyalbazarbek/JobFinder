<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\VacancyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/vacancies', [VacancyController::class, 'index'])->name('vacancies.index');
Route::get('/vacancies/{vacancy}', [VacancyController::class, 'show'])->name('vacancies.show');

Route::view('/companies', 'companies.index')->name('companies.index');
Route::view('/resume/create', 'resumes.create')->name('resumes.create');
Route::view('/employers', 'employers.index')->name('employers.index');

Route::middleware('guest:api')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('forgot-password');

});

Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', fn () => redirect()->route('home'))
        ->middleware('dashboard.redirect')
        ->name('dashboard');

    Route::view('/employer/dashboard', 'employer.dashboard')
        ->middleware('role:employer')
        ->name('employer.dashboard');

    Route::middleware('role:employer')->group(function () {
        Route::get('/employer/vacancies/create', [VacancyController::class, 'create'])
            ->name('employer.vacancies.create');
        Route::post('/employer/vacancies', [VacancyController::class, 'store'])
            ->name('employer.vacancies.store');
    });

    Route::view('/applicant/dashboard', 'applicant.dashboard')
        ->middleware('role:applicant')
        ->name('applicant.dashboard');
});
