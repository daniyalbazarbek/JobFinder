<?php

namespace App\Providers;

use App\Repositories\Eloquent\ApplicationRepository;
use App\Repositories\Eloquent\CompanyRepository;
use App\Repositories\Eloquent\ResumeRepository;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\Eloquent\VacancyRepository;
use App\Repositories\Interfaces\ApplicationRepositoryInterface;
use App\Repositories\Interfaces\AuthRepositoryInterface;
use App\Repositories\Interfaces\CompanyRepositoryInterface;
use App\Repositories\Interfaces\ResumeRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\VacancyRepositoryInterface;
use App\Repositories\Jwt\JwtAuthRepository;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthRepositoryInterface::class, JwtAuthRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(CompanyRepositoryInterface::class, CompanyRepository::class);
        $this->app->bind(ResumeRepositoryInterface::class, ResumeRepository::class);
        $this->app->bind(VacancyRepositoryInterface::class, VacancyRepository::class);
        $this->app->bind(ApplicationRepositoryInterface::class, ApplicationRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('resume-autofill', fn (Request $request) => [
            Limit::perMinute(3)->by('resume-ai-minute:'.$request->user('api')->id),
            Limit::perDay(20)->by('resume-ai-day:'.$request->user('api')->id),
        ]);

        RateLimiter::for('assistant', function (Request $request) {
            $key = $request->user('api')?->getAuthIdentifier() ?? $request->ip();

            return [
                Limit::perMinute(20)->by('assistant:'.$key),
                Limit::perDay(300)->by('assistant:'.$key),
            ];
        });
    }
}
