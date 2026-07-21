<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use App\Services\VacancyService;
use Illuminate\View\View;

class VacancyController extends Controller
{
    public function __construct(protected VacancyService $vacancyService) {}

    public function index(): View
    {
        return view('vacancies.index', [
            'vacancies' => $this->vacancyService->catalog(),
        ]);
    }

    public function show(Vacancy $vacancy): View
    {
        return view('vacancies.show', [
            'vacancy' => $this->vacancyService->showPublic($vacancy),
        ]);
    }
}
