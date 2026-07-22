<?php

use App\Http\Controllers\Api\ApplicationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\ResumeController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\VacancyController;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//    return $request->user();
// })->middleware('auth:sanctum');

Route::get('users', [UserController::class, 'index'])->name('users.index');
Route::post('users', [UserController::class, 'store'])->name('users.store');
Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
Route::patch('users/{user}', [UserController::class, 'update'])->name('users.update');
Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

Route::get('companies', [CompanyController::class, 'index'])->name('api.companies.index');
Route::post('companies', [CompanyController::class, 'store'])->name('api.companies.store');
Route::get('companies/{company}', [CompanyController::class, 'show'])->name('api.companies.show');
Route::patch('companies/{company}', [CompanyController::class, 'update'])->name('api.companies.update');
Route::delete('companies/{company}', [CompanyController::class, 'destroy'])->name('api.companies.destroy');

Route::get('resumes', [ResumeController::class, 'index'])->name('resumes.index');
Route::post('resumes', [ResumeController::class, 'store'])->name('resumes.store');
Route::get('resumes/{resume}', [ResumeController::class, 'show'])->name('resumes.show');
Route::patch('resumes/{resume}', [ResumeController::class, 'update'])->name('resumes.update');
Route::delete('resumes/{resume}', [ResumeController::class, 'destroy'])->name('resumes.destroy');

Route::get('vacancies', [VacancyController::class, 'index'])->name('api.vacancies.index');
Route::post('vacancies', [VacancyController::class, 'store'])->name('api.vacancies.store');
Route::get('vacancies/{vacancy}', [VacancyController::class, 'show'])->name('api.vacancies.show');
Route::patch('vacancies/{vacancy}', [VacancyController::class, 'update'])->name('api.vacancies.update');
Route::delete('vacancies/{vacancy}', [VacancyController::class, 'destroy'])->name('api.vacancies.destroy');

Route::get('applications', [ApplicationController::class, 'index'])->name('applications.index');
Route::post('applications', [ApplicationController::class, 'store'])->name('applications.store');
Route::get('applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
Route::patch('applications/{application}', [ApplicationController::class, 'update'])->name('applications.update');
Route::delete('applications/{application}', [ApplicationController::class, 'destroy'])->name('applications.destroy');

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('me', [AuthController::class, 'me']);
    });
});
