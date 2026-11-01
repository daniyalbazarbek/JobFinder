<?php

namespace App\Http\Controllers\Web;

use App\Enums\EmploymentType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Vacancy\SearchVacanciesRequest;
use App\Http\Requests\Web\StoreVacancyRequest;
use App\Http\Requests\Web\UpdateVacancyRequest;
use App\Models\User;
use App\Models\Vacancy;
use App\Services\ApplicationService;
use App\Services\CompanyService;
use App\Services\ResumeService;
use App\Services\VacancyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VacancyController extends Controller
{
    public function __construct(
        protected VacancyService $vacancyService,
        protected ApplicationService $applicationService,
        protected ResumeService $resumeService,
        protected CompanyService $companyService,
    ) {}

    public function index(SearchVacanciesRequest $request): View
    {
        $filters = $request->validated();

        return view('vacancies.index', [
            'vacancies' => $this->vacancyService
                ->paginatePublicVacancies($filters)
                ->withQueryString(),
            'filters' => [
                'q' => $filters['q'] ?? '',
                'location' => $filters['location'] ?? '',
                'employment_type' => $filters['employment_type'] ?? '',
                'salary_min' => $filters['salary_min'] ?? '',
                'salary_max' => $filters['salary_max'] ?? '',
            ],
            'employmentTypes' => EmploymentType::cases(),
        ]);
    }

    public function show(Request $request, Vacancy $vacancy): View
    {
        /** @var User|null $user */
        $user = $request->user('api');

        abort_unless(
            $vacancy->is_active || ($user !== null && $user->can('view', $vacancy)),
            404,
        );

        return view('vacancies.show', [
            'vacancy' => $this->vacancyService->getPublicVacancy($vacancy),
            'hasApplied' => $user !== null && $this->applicationService->hasUserAppliedToVacancy($user, $vacancy),
            'userResume' => $user !== null ? $this->resumeService->findResumeForUser($user) : null,
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        $company = $this->companyService->findCompanyForUser($request->user());

        if ($company === null) {
            return redirect()->route('employer.dashboard')
                ->with('error', trans('vacancies.company_required'));
        }

        return view('employer.vacancies.create', [
            'company' => $company,
            'employmentTypes' => EmploymentType::cases(),
        ]);
    }

    public function store(StoreVacancyRequest $request): RedirectResponse
    {
        $company = $this->companyService->findCompanyForUser($request->user());

        if ($company === null) {
            return redirect()->route('employer.dashboard')
                ->with('error', trans('vacancies.company_required'));
        }

        $vacancy = $this->vacancyService->createVacancyForCompany($company, $request->validated());

        return redirect()->route('vacancies.show', $vacancy)
            ->with('success', trans('vacancies.published'));
    }

    public function edit(Request $request, Vacancy $vacancy): View|RedirectResponse
    {
        $this->authorize('update', $vacancy);

        $company = $this->companyService->findCompanyForUser($request->user());

        if ($company === null) {
            return redirect()->route('employer.dashboard')
                ->with('error', trans('vacancies.company_required'));
        }

        return view('employer.vacancies.edit', [
            'vacancy' => $vacancy,
            'company' => $company,
            'employmentTypes' => EmploymentType::cases(),
        ]);
    }

    public function update(UpdateVacancyRequest $request, Vacancy $vacancy): RedirectResponse
    {
        $this->authorize('update', $vacancy);

        $this->vacancyService->updateVacancy($vacancy, $request->validated());

        return redirect()->route('employer.dashboard')
            ->with('success', trans('vacancies.updated'));
    }

    public function destroy(Vacancy $vacancy): RedirectResponse
    {
        $this->authorize('delete', $vacancy);

        $this->vacancyService->deleteVacancy($vacancy);

        return redirect()->route('employer.dashboard')
            ->with('success', trans('vacancies.deleted'));
    }
}
