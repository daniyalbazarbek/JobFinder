<?php

namespace App\Repositories\Eloquent;

use App\Models\Favorite;
use App\Models\User;
use App\Models\Vacancy;
use App\Repositories\Interfaces\FavoriteRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class FavoriteRepository extends BaseRepository implements FavoriteRepositoryInterface
{
    public function __construct(Favorite $favorite)
    {
        parent::__construct($favorite);
    }

    public function isFavorite(User $user, Vacancy $vacancy): bool
    {
        return $this->model
            ->newQuery()
            ->where('user_id', $user->id)
            ->where('vacancy_id', $vacancy->id)
            ->exists();
    }

    public function favoriteVacancyIds(User $user): array
    {
        return $this->model
            ->newQuery()
            ->where('user_id', $user->id)
            ->pluck('vacancy_id')
            ->map(fn ($id): int => (int) $id)
            ->all();
    }

    public function getFavoritesForUser(User $user): Collection
    {
        return $this->model
            ->newQuery()
            ->with(['vacancy.company'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();
    }

    public function createFavorite(User $user, Vacancy $vacancy): Favorite
    {
        return $this->model->newQuery()->create([
            'user_id' => $user->id,
            'vacancy_id' => $vacancy->id,
        ]);
    }

    public function deleteFavorite(User $user, Vacancy $vacancy): bool
    {
        return $this->model
            ->newQuery()
            ->where('user_id', $user->id)
            ->where('vacancy_id', $vacancy->id)
            ->delete() > 0;
    }
}
