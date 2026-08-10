<?php

namespace App\Http\Controllers\Web;

use App\Enums\EmploymentType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\StoreVacancyRequest;
use App\Models\Company;
use App\Models\User;
use App\Models\Vacancy;
use App\Services\ApplicationService;
use App\Services\VacancyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VacancyController extends Controller
{
    public function __construct(
        protected VacancyService $vacancyService,
        protected ApplicationService $applicationService,
    ) {}

    public function index(): View
    {
        return view('vacancies.index', [
            'vacancies' => $this->vacancyService->catalog(),
        ]);
    }

    public function show(Request $request, Vacancy $vacancy): View
    {
        /** @var User|null $user */
        $user = $request->user('api');

        return view('vacancies.show', [
            'vacancy' => $this->vacancyService->showPublic($vacancy),
            'hasApplied' => $user !== null && $this->applicationService->hasApplied($user, $vacancy),
            'userResume' => $user?->resumes()->first(),
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        $company = $this->companyFor($request);

        if ($company === null) {
            return redirect()->route('employer.dashboard')
                ->with('error', 'Сначала создайте профиль компании.');
        }

        return view('employer.vacancies.create', [
            'company' => $company,
            'employmentTypes' => EmploymentType::cases(),
        ]);
    }

    public function store(StoreVacancyRequest $request): RedirectResponse
    {
        $company = $this->companyFor($request);

        if ($company === null) {
            return redirect()->route('employer.dashboard')
                ->with('error', 'Сначала создайте профиль компании.');
        }

        $vacancy = $this->vacancyService->create([
            ...$request->validated(),
            'company_id' => $company->id,
            'currency' => 'KZT',
            'is_active' => true,
        ]);

        return redirect()->route('vacancies.show', $vacancy)
            ->with('success', 'Вакансия опубликована.');
    }

    private function companyFor(Request $request): ?Company
    {
        /** @var User $user */
        $user = $request->user('api');

        return $user->company;
    }
}
