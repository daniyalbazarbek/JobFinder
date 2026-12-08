<?php

namespace App\Http\Controllers\Web;

use App\Enums\EmploymentType;
use App\Enums\OpportunityType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Vacancy\SearchVacanciesRequest;
use App\Http\Requests\Web\StoreVacancyRequest;
use App\Http\Requests\Web\UpdateVacancyRequest;
use App\Models\User;
use App\Models\Vacancy;
use App\Services\ApplicationService;
use App\Services\CompanyService;
use App\Services\FavoriteService;
use App\Services\ResumeService;
use App\Services\VacancyRecommendationService;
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
        protected VacancyRecommendationService $recommendationService,
        protected FavoriteService $favoriteService,
    ) {}

    public function index(SearchVacanciesRequest $request): View
    {
        return $this->catalog($request, $request->validated());
    }

    public function internships(SearchVacanciesRequest $request): View
    {
        $filters = $request->validated();
        $filters['opportunity_type'] = OpportunityType::Internship->value;

        return $this->catalog($request, $filters);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function catalog(SearchVacanciesRequest $request, array $filters): View
    {
        $user = $request->user('api');

        return view('vacancies.index', [
            'vacancies' => $this->vacancyService
                ->paginatePublicVacancies($filters)
                ->withQueryString(),
            'filters' => [
                'q' => $filters['q'] ?? '',
                'location' => $filters['location'] ?? '',
                'employment_type' => $filters['employment_type'] ?? '',
                'opportunity_type' => $filters['opportunity_type'] ?? '',
                'source' => $filters['source'] ?? '',
                'salary_min' => $filters['salary_min'] ?? '',
                'salary_max' => $filters['salary_max'] ?? '',
            ],
            'employmentTypes' => EmploymentType::cases(),
            'isInternshipCatalog' => ($filters['opportunity_type'] ?? '') === OpportunityType::Internship->value,
            'favoriteVacancyIds' => $user !== null && $user->isApplicant()
                ? $this->favoriteService->favoriteVacancyIds($user)
                : [],
        ]);
    }

    public function recommended(Request $request): View
    {
        $user = $request->user();

        return view('vacancies.recommended', [
            'recommendations' => $this->recommendationService->recommendForUser($user),
            'favoriteVacancyIds' => $this->favoriteService->favoriteVacancyIds($user),
            'resume' => $this->resumeService->findResumeForUser($user),
        ]);
    }

    public function show(Request $request, Vacancy $vacancy): View|RedirectResponse
    {
        /** @var User|null $user */
        $user = $request->user('api');

        $application = $user !== null && $user->isApplicant()
            ? $this->applicationService->findApplicationForUserAndVacancy($user, $vacancy)
            : null;

        abort_unless(
            $vacancy->is_active || ($user !== null && ($user->can('view', $vacancy)
                || $application !== null)),
            404,
        );

        if ($request->path() !== 'jobs/'.$vacancy->slug) {
            return redirect()->route('vacancies.show', $vacancy, 301);
        }

        return view('vacancies.show', [
            'vacancy' => $this->vacancyService->getPublicVacancy($vacancy),
            'hasApplied' => $application !== null,
            'application' => $application,
            'userResume' => $user !== null ? $this->resumeService->findResumeForUser($user) : null,
            'isFavorite' => $user !== null && $user->isApplicant()
                ? $this->favoriteService->isFavorite($user, $vacancy)
                : false,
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

        if (! $this->vacancyService->deleteVacancy($vacancy)) {
            return back()->with('error', trans('release.vacancy_delete_blocked'));
        }

        return redirect()->route('employer.dashboard')
            ->with('success', trans('vacancies.deleted'));
    }

    public function archive(Vacancy $vacancy): RedirectResponse
    {
        $this->authorize('update', $vacancy);
        $this->vacancyService->setVacancyAvailability($vacancy, false);

        return back()->with('success', trans('release.archived'));
    }

    public function activate(Vacancy $vacancy): RedirectResponse
    {
        $this->authorize('update', $vacancy);
        $this->vacancyService->setVacancyAvailability($vacancy, true);

        return back()->with('success', trans('vacancies.updated'));
    }
}
