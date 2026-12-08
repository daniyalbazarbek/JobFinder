<?php

use App\Http\Controllers\Api\ApplicationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\ResumeController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\VacancyController;
use Illuminate\Support\Facades\Route;

Route::get('companies', [CompanyController::class, 'index'])->name('api.companies.index');
Route::get('companies/{company}', [CompanyController::class, 'show'])->name('api.companies.show');

Route::get('vacancies', [VacancyController::class, 'index'])->name('api.vacancies.index');
Route::get('vacancies/{vacancy}', [VacancyController::class, 'show'])->name('api.vacancies.show');

Route::middleware('auth:api')->group(function () {
    Route::get('resumes/{resume}/file', [ResumeController::class, 'downloadFile'])
        ->middleware('role:applicant,employer')
        ->name('api.resumes.file.download');

    Route::middleware('role:employer')->group(function () {
        Route::get('resumes', [ResumeController::class, 'index'])->name('api.resumes.index');
        Route::get('resumes/{resume}', [ResumeController::class, 'show'])->name('api.resumes.show');

        Route::post('companies', [CompanyController::class, 'store'])->name('api.companies.store');
        Route::patch('companies/{company}', [CompanyController::class, 'update'])->name('api.companies.update');
        Route::delete('companies/{company}', [CompanyController::class, 'destroy'])->name('api.companies.destroy');

        Route::post('vacancies', [VacancyController::class, 'store'])->name('api.vacancies.store');
        Route::patch('vacancies/{vacancy}', [VacancyController::class, 'update'])->name('api.vacancies.update');
        Route::delete('vacancies/{vacancy}', [VacancyController::class, 'destroy'])->name('api.vacancies.destroy');

        Route::get('applications', [ApplicationController::class, 'index'])->name('api.applications.index');
        Route::get('applications/{application}', [ApplicationController::class, 'show'])->name('api.applications.show');
        Route::patch('applications/{application}', [ApplicationController::class, 'update'])->name('api.applications.update');
        Route::delete('applications/{application}', [ApplicationController::class, 'destroy'])->name('api.applications.destroy');
    });

    Route::middleware('role:applicant')->group(function () {
        Route::post('resumes', [ResumeController::class, 'store'])->name('api.resumes.store');
        Route::patch('resumes/{resume}', [ResumeController::class, 'update'])->name('api.resumes.update');
        Route::delete('resumes/{resume}', [ResumeController::class, 'destroy'])->name('api.resumes.destroy');

        Route::post('applications', [ApplicationController::class, 'store'])->name('api.applications.store');
    });

    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('me', [AuthController::class, 'me']);
        Route::patch('profile', [UserController::class, 'updateProfile']);
    });
});

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register'])->middleware('throttle:register');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:login');
});
