<?php

namespace App\Repositories\Jwt;

use App\Models\User;
use App\Repositories\Interfaces\AuthRepositoryInterface;
use Illuminate\Contracts\Auth\Authenticatable;

class JwtAuthRepository implements AuthRepositoryInterface
{
    public function attempt(array $credentials): ?string
    {
        return auth('api')->attempt($credentials) ?: null;
    }

    public function login(User $user): string
    {
        return auth('api')->login($user);
    }

    public function user(): ?Authenticatable
    {
        return auth('api')->user();
    }

    public function logout(): void
    {
        auth('api')->logout();
    }

    public function refresh(): string
    {
        return auth('api')->refresh();
    }

    public function ttl(): int
    {
        return auth('api')->factory()->getTTL() * 60;
    }
}
