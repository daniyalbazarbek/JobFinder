<?php

namespace App\Services;

use App\Repositories\Interfaces\AuthRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\DB;

class AuthService
{
    public function __construct(
        protected AuthRepositoryInterface $repository,
        protected UserRepositoryInterface $users,
    ) {}

    public function register(array $data, ?string $companyName = null): array
    {
        $user = DB::transaction(function () use ($data, $companyName) {
            $user = $this->users->create($data);

            if ($companyName !== null) {
                $user->company()->create(['name' => $companyName]);
            }

            return $user;
        });

        event(new Registered($user));

        return [
            'user' => $user,
            ...$this->tokenData($this->repository->login($user)),
        ];
    }

    public function login(array $credentials): ?array
    {
        $token = $this->repository->attempt($credentials);

        return $token === null ? null : $this->tokenData($token);
    }

    public function user(): ?Authenticatable
    {
        return $this->repository->user();
    }

    public function logout(): void
    {
        $this->repository->logout();
    }

    public function refresh(): array
    {
        return $this->tokenData($this->repository->refresh());
    }

    private function tokenData(string $token): array
    {
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $this->repository->ttl(),
        ];
    }
}
