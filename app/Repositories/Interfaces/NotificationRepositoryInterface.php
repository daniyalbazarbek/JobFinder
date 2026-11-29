<?php

namespace App\Repositories\Interfaces;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface NotificationRepositoryInterface
{
    public function unreadCountFor(User $user): int;

    public function getForUser(User $user, int $perPage = 20): LengthAwarePaginator;

    public function existsForUser(User $user, string $notificationId): bool;

    public function markAsRead(User $user, string $notificationId): bool;

    public function markAllAsRead(User $user): int;
}
