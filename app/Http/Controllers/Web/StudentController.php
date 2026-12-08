<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\SearchStudentsRequest;
use App\Http\Requests\Web\StoreInvitationRequest;
use App\Models\Resume;
use App\Models\Vacancy;
use App\Services\InvitationService;
use App\Services\ResumeService;
use App\Services\VacancyRecommendationService;
use App\Services\VacancyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __construct(
        protected ResumeService $resumes,
        protected VacancyService $vacancies,
        protected VacancyRecommendationService $recommendations,
        protected InvitationService $invitations,
    ) {}

    public function index(SearchStudentsRequest $request): View|RedirectResponse
    {
        $user = $request->user();
        $company = $user->company;

        if ($company === null) {
            return redirect()
                ->route('profile.edit')
                ->with('error', trans('vacancies.company_required'));
        }

        $filters = $request->validated();
        $vacancyList = $this->vacancies->getActiveVacanciesForCompany($company);
        $selectedVacancy = null;

        if (! empty($filters['vacancy_id'])) {
            $selectedVacancy = $vacancyList->firstWhere('id', (int) $filters['vacancy_id']);

            abort_unless($selectedVacancy !== null, 404);
        }

        $students = $this->resumes->paginateOpenToOffers($filters)->withQueryString();
        $matches = $students->getCollection()->mapWithKeys(
            fn (Resume $resume): array => [
                $resume->id => $selectedVacancy !== null
                    ? $this->recommendations->matchResume($resume, $selectedVacancy)
                    : null,
            ],
        );

        return view('students.index', [
            'students' => $students,
            'matches' => $matches,
            'vacancies' => $vacancyList,
            'selectedVacancy' => $selectedVacancy,
            'filters' => $filters,
        ]);
    }

    public function invite(StoreInvitationRequest $request, Resume $resume): RedirectResponse
    {
        abort_unless($resume->is_active && $resume->open_to_offers, 404);

        /** @var Vacancy $vacancy */
        $vacancy = Vacancy::query()->findOrFail($request->integer('vacancy_id'));

        abort_unless($vacancy->is_active && $resume->user->isApplicant(), 404);

        $this->authorize('update', $vacancy);

        $this->invitations->invite(
            $vacancy,
            $resume->user,
            $request->user(),
            $request->validated('message'),
        );

        return back()->with('success', trans('students.invited'));
    }
}
