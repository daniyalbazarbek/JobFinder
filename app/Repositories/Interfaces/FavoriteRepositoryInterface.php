<?php

namespace App\Repositories\Interfaces;

use App\Models\Favorite;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Database\Eloquent\Collection;

interface FavoriteRepositoryInterface extends BaseRepositoryInterface
{
    public function isFavorite(User $user, Vacancy $vacancy): bool;

    public function favoriteVacancyIds(User $user): array;

    public function getFavoritesForUser(User $user): Collection;

    public function createFavorite(User $user, Vacancy $vacancy): Favorite;

    public function deleteFavorite(User $user, Vacancy $vacancy): bool;
}
