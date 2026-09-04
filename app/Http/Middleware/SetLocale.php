<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const COOKIE = 'locale';

    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = config('app.supported_locales');
        $requestedLocale = $request->route('locale');

        if ($requestedLocale === null && ! $request->is('api/*')) {
            $requestedLocale = $request->cookie(self::COOKIE);
        }

        $locale = $requestedLocale === null
            ? $request->getPreferredLanguage($supportedLocales)
            : $this->supportedOrFallback((string) $requestedLocale, $supportedLocales);

        app()->setLocale($locale ?? config('app.fallback_locale'));

        $response = $next($request);
        $response->headers->set('Content-Language', app()->getLocale());

        if ($request->is('api/*')) {
            $response->headers->set('Vary', 'Accept-Language', false);
        }

        if ($request->route('locale') !== null) {
            $response->headers->setCookie(cookie(
                self::COOKIE,
                app()->getLocale(),
                60 * 24 * 365,
                '/',
                null,
                $request->isSecure(),
                true,
                false,
                'lax',
            ));
        }

        return $response;
    }

    /**
     * @param  array<int, string>  $supportedLocales
     */
    private function supportedOrFallback(string $locale, array $supportedLocales): string
    {
        $locale = strtolower(str_replace('_', '-', $locale));
        $locale = explode('-', $locale, 2)[0];

        return in_array($locale, $supportedLocales, true)
            ? $locale
            : config('app.fallback_locale');
    }
}
