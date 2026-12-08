<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\NotificationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Notifications\DatabaseNotification;

class NotificationService
{
    public function __construct(protected NotificationRepositoryInterface $repository) {}

    public function unreadCountFor(User $user): int
    {
        return $this->repository->unreadCountFor($user);
    }

    public function getNotificationsFor(User $user, int $perPage = 20, bool $unreadOnly = false): LengthAwarePaginator
    {
        return $this->repository->getForUser($user, $perPage, $unreadOnly);
    }

    /**
     * @return Collection<int, DatabaseNotification>
     */
    public function getRecentFor(User $user, int $limit = 5): Collection
    {
        return $this->repository->getRecentFor($user, $limit);
    }

    public function findForUser(User $user, string $notificationId): ?DatabaseNotification
    {
        return $this->repository->findForUser($user, $notificationId);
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
