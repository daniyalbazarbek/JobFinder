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
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function __construct(
        protected ApplicationService $applicationService,
        protected ResumeService $resumeService,
        protected ConversationService $conversationService,
    ) {}

    public function store(StoreApplicationRequest $request, Vacancy $vacancy): RedirectResponse
    {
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

        return view('employer.applications.index', [
            'applications' => $this->applicationService->getApplicationsForEmployer($user),
            'conversations' => $this->conversationService->getConversationsFor($user)->keyBy('application_id'),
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
