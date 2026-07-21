<?php

namespace App\Http\Middleware;

use App\Http\Controllers\Web\AuthController;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UseJwtCookie
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->bearerToken() && $token = $request->cookie(AuthController::TOKEN_COOKIE)) {
            $request->headers->set('Authorization', "Bearer {$token}");
        }

        return $next($request);
    }
}
