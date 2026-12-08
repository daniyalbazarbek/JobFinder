<?php

namespace App\Providers;

use App\Repositories\Eloquent\ApplicationRepository;
use App\Repositories\Eloquent\CompanyRepository;
use App\Repositories\Eloquent\ConversationRepository;
use App\Repositories\Eloquent\FavoriteRepository;
use App\Repositories\Eloquent\InvitationRepository;
use App\Repositories\Eloquent\MessageRepository;
use App\Repositories\Eloquent\NotificationRepository;
use App\Repositories\Eloquent\PlatformRepository;
use App\Repositories\Eloquent\ResumeRepository;
use App\Repositories\Eloquent\ResumeSectionRepository;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\Eloquent\VacancyRepository;
use App\Repositories\Interfaces\ApplicationRepositoryInterface;
use App\Repositories\Interfaces\AuthRepositoryInterface;
use App\Repositories\Interfaces\CompanyRepositoryInterface;
use App\Repositories\Interfaces\ConversationRepositoryInterface;
use App\Repositories\Interfaces\FavoriteRepositoryInterface;
use App\Repositories\Interfaces\InvitationRepositoryInterface;
use App\Repositories\Interfaces\MessageRepositoryInterface;
use App\Repositories\Interfaces\NotificationRepositoryInterface;
use App\Repositories\Interfaces\PlatformRepositoryInterface;
use App\Repositories\Interfaces\ResumeRepositoryInterface;
use App\Repositories\Interfaces\ResumeSectionRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\VacancyRepositoryInterface;
use App\Repositories\Jwt\JwtAuthRepository;
use App\Services\ConversationService;
use App\Services\NotificationService;
use App\Services\PlatformStatsService;
use App\Services\VacancyService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PlatformRepositoryInterface::class, PlatformRepository::class);
        $this->app->bind(ResumeSectionRepositoryInterface::class, ResumeSectionRepository::class);
        $this->app->bind(AuthRepositoryInterface::class, JwtAuthRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(CompanyRepositoryInterface::class, CompanyRepository::class);
        $this->app->bind(ResumeRepositoryInterface::class, ResumeRepository::class);
        $this->app->bind(VacancyRepositoryInterface::class, VacancyRepository::class);
        $this->app->bind(ApplicationRepositoryInterface::class, ApplicationRepository::class);
        $this->app->bind(FavoriteRepositoryInterface::class, FavoriteRepository::class);
        $this->app->bind(NotificationRepositoryInterface::class, NotificationRepository::class);
        $this->app->bind(ConversationRepositoryInterface::class, ConversationRepository::class);
        $this->app->bind(MessageRepositoryInterface::class, MessageRepository::class);
        $this->app->bind(InvitationRepositoryInterface::class, InvitationRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['welcome', 'auth.login'], function ($view) {
            $view->with('platformStats', app(PlatformStatsService::class)->statistics());
        });
        View::composer('welcome', function ($view) {
            $view->with('homeVacancies', app(VacancyService::class)->getLatestVacancies(3));
            $view->with('homeInternships', app(VacancyService::class)->getLatestInternships(3));
        });
        View::composer('layouts.app', function ($view) {
            $user = auth('api')->user();

            $view->with(
                'unreadNotificationsCount',
                $user !== null ? app(NotificationService::class)->unreadCountFor($user) : 0,
            );

            $view->with(
                'unreadMessagesCount',
                $user !== null ? app(ConversationService::class)->unreadCountFor($user) : 0,
            );
        });

        RateLimiter::for('resume-autofill', fn (Request $request) => [
            Limit::perMinute(3)->by('resume-ai-minute:'.$request->user('api')->id),
            Limit::perDay(20)->by('resume-ai-day:'.$request->user('api')->id),
        ]);

        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)
            ->by('login:'.mb_strtolower((string) $request->input('email')).'|'.$request->ip()));

        RateLimiter::for('register', fn (Request $request) => Limit::perMinute(5)
            ->by('register:'.$request->ip()));

        RateLimiter::for('assistant', function (Request $request) {
            $key = $request->user('api')?->getAuthIdentifier() ?? $request->ip();

            return [
                Limit::perMinute(20)->by('assistant:'.$key),
                Limit::perDay(300)->by('assistant:'.$key),
            ];
        });
    }
}
