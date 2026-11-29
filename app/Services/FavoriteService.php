<?php

namespace App\Services;

use App\Models\User;
use App\Models\Vacancy;
use App\Repositories\Interfaces\FavoriteRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class FavoriteService
{
    public function __construct(protected FavoriteRepositoryInterface $repository) {}

    public function toggleFavorite(User $user, Vacancy $vacancy): bool
    {
        if ($this->repository->isFavorite($user, $vacancy)) {
            $this->repository->deleteFavorite($user, $vacancy);

            return false;
        }

        $this->repository->createFavorite($user, $vacancy);

        return true;
    }

    public function isFavorite(User $user, Vacancy $vacancy): bool
    {
        return $this->repository->isFavorite($user, $vacancy);
    }

    public function favoriteVacancyIds(User $user): array
    {
        return $this->repository->favoriteVacancyIds($user);
    }

    public function getFavoriteVacancies(User $user): Collection
    {
        return $this->repository->getFavoritesForUser($user);
    }
}
