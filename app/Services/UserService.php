<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Arr;

class UserService extends BaseService
{
    public function __construct(UserRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function getUserDetails(User $user): User
    {
        return $user;
    }

    public function updateProfile(User $user, array $data): User
    {
        $data = Arr::only($data, ['name', 'email', 'phone', 'avatar_url', 'password']);

        if (isset($data['email']) && $data['email'] !== $user->email) {
            $user->email_verified_at = null;
        }

        return $this->repository->update($user, $data);
    }

    public function changePassword(User $user, string $password): User
    {
        return $this->repository->update($user, ['password' => $password]);
    }
}
