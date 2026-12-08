<?php

namespace App\Http\Controllers\Web;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\StoreApplicationRequest;
use App\Http\Requests\Web\UpdateApplicationStatusRequest;
use App\Models\Application;
use App\Models\User;
use App\Models\Vacancy;
use App\Services\ApplicationService;
use App\Services\ConversationService;
use App\Services\ResumeService;
use App\Services\VacancyRecommendationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function __construct(
        protected ApplicationService $applicationService,
        protected ResumeService $resumeService,
        protected ConversationService $conversationService,
        protected VacancyRecommendationService $recommendationService,
    ) {}

    public function store(StoreApplicationRequest $request, Vacancy $vacancy): RedirectResponse
    {
        abort_if($vacancy->isExternal(), 404);
        abort_unless($vacancy->is_active, 404);

        /** @var User $user */
        $user = $request->user();

        if (! $this->resumeService->userHasResume($user)) {
            return back()->with('error', trans('applications.resume_required'));
        }

        if ($this->applicationService->hasUserAppliedToVacancy($user, $vacancy)) {
            return back()->with('status', trans('applications.duplicate'));
        }

        $application = $this->applicationService->submitApplication(
            $user,
            $vacancy,
            $request->validated()['cover_letter'] ?? null,
        );

        if ($application === null) {
            return back()->with('error', trans('applications.submit_failed'));
        }

        return back()->with('status', trans('applications.submitted'));
    }

    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $applications = $this->applicationService->getApplicationsForEmployer($user);

        return view('employer.applications.index', [
            'applications' => $applications,
            'conversations' => $this->conversationService->getConversationsFor($user)->keyBy('application_id'),
            'matches' => $applications->mapWithKeys(fn ($application) => [
                $application->id => $application->resume && $application->vacancy
                    ? $this->recommendationService->matchResume($application->resume, $application->vacancy)
                    : null,
            ]),
        ]);
    }

    public function updateStatus(UpdateApplicationStatusRequest $request, Application $application): RedirectResponse
    {
        $this->authorize('updateStatus', $application);

        $this->applicationService->updateApplicationStatus(
            $application,
            $request->enum('status', ApplicationStatus::class),
        );

        return back()->with('status', trans('applications.status_updated'));
    }
}
