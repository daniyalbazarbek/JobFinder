<?php

namespace App\Repositories\Interfaces;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;

interface AuthRepositoryInterface
{
    public function attempt(array $credentials): ?string;

    public function login(User $user): string;

    public function user(): ?Authenticatable;

    public function logout(): void;

    public function refresh(): string;

    public function ttl(): int;
}
