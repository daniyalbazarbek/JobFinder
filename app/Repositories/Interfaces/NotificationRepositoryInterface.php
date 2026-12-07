<?php

namespace App\Repositories\Interfaces;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Notifications\DatabaseNotification;

interface NotificationRepositoryInterface
{
    public function unreadCountFor(User $user): int;

    public function getForUser(User $user, int $perPage = 20, bool $unreadOnly = false): LengthAwarePaginator;

    public function getRecentFor(User $user, int $limit = 5): Collection;

    public function findForUser(User $user, string $notificationId): ?DatabaseNotification;

    public function existsForUser(User $user, string $notificationId): bool;

    public function markAsRead(User $user, string $notificationId): bool;

    public function markAllAsRead(User $user): int;
}
