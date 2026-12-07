<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Interfaces\NotificationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Notifications\DatabaseNotification;

class NotificationRepository implements NotificationRepositoryInterface
{
    public function unreadCountFor(User $user): int
    {
        return $this->queryFor($user)->whereNull('read_at')->count();
    }

    public function getForUser(User $user, int $perPage = 20, bool $unreadOnly = false): LengthAwarePaginator
    {
        $query = $this->queryFor($user);

        if ($unreadOnly) {
            $query->whereNull('read_at');
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * @return Collection<int, DatabaseNotification>
     */
    public function getRecentFor(User $user, int $limit = 5): Collection
    {
        return $this->queryFor($user)->latest()->limit($limit)->get();
    }

    public function findForUser(User $user, string $notificationId): ?DatabaseNotification
    {
        return $this->queryFor($user)->whereKey($notificationId)->first();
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

    /**
     * @return Builder<DatabaseNotification>
     */
    private function queryFor(User $user): Builder
    {
        return DatabaseNotification::query()
            ->where('notifiable_type', $user->getMorphClass())
            ->where('notifiable_id', $user->id);
    }
}
