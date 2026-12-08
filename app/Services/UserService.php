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

        $emailChanged = isset($data['email']) && $data['email'] !== $user->email;
        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $user = $this->repository->update($user, $data);
        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }

        return $user;
    }

    public function changePassword(User $user, string $password): User
    {
        return $this->repository->update($user, ['password' => $password]);
    }

    public function updateNotificationPreferences(User $user, bool $emailNotificationsEnabled): User
    {
        return $this->repository->update($user, [
            'email_notifications_enabled' => $emailNotificationsEnabled,
        ]);
    }
}
