<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use App\Services\FavoriteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function __construct(protected FavoriteService $favorites) {}

    public function index(Request $request): View
    {
        return view('favorites.index', [
            'favorites' => $this->favorites->getFavoriteVacancies($request->user()),
        ]);
    }

    public function toggle(Request $request, Vacancy $vacancy): RedirectResponse
    {
        $isFavorite = $this->favorites->toggleFavorite($request->user(), $vacancy);

        return back()->with(
            'status',
            $isFavorite ? trans('favorites.added') : trans('favorites.removed'),
        );
    }
}
