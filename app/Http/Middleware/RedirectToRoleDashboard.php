<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectToRoleDashboard
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User $user */
        $user = auth('api')->user();

        return match ($user->role) {
            UserRole::Employer => redirect()->route('employer.dashboard'),
            UserRole::Applicant => redirect()->route('applicant.dashboard'),
        };
    }
}
