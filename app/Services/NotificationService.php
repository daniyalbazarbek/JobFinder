<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\NotificationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NotificationService
{
    public function __construct(protected NotificationRepositoryInterface $repository) {}

    public function unreadCountFor(User $user): int
    {
        return $this->repository->unreadCountFor($user);
    }

    public function getNotificationsFor(User $user, int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->getForUser($user, $perPage);
    }

    public function existsForUser(User $user, string $notificationId): bool
    {
        return $this->repository->existsForUser($user, $notificationId);
    }

    public function markAsRead(User $user, string $notificationId): bool
    {
        return $this->repository->markAsRead($user, $notificationId);
    }

    public function markAllAsRead(User $user): int
    {
        return $this->repository->markAllAsRead($user);
    }
}
