<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Interfaces\NotificationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Notifications\DatabaseNotification;

class NotificationRepository implements NotificationRepositoryInterface
{
    public function unreadCountFor(User $user): int
    {
        return $this->queryFor($user)->whereNull('read_at')->count();
    }

    public function getForUser(User $user, int $perPage = 20): LengthAwarePaginator
    {
        return $this->queryFor($user)->latest()->paginate($perPage);
    }

    public function existsForUser(User $user, string $notificationId): bool
    {
        return $this->queryFor($user)->whereKey($notificationId)->exists();
    }

    public function markAsRead(User $user, string $notificationId): bool
    {
        return $this->queryFor($user)
            ->whereKey($notificationId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]) > 0;
    }

    public function markAllAsRead(User $user): int
    {
        return $this->queryFor($user)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    private function queryFor(User $user): Builder
    {
        return DatabaseNotification::query()
            ->where('notifiable_type', $user->getMorphClass())
            ->where('notifiable_id', $user->id);
    }
}
