<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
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
}
