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
use App\Services\ResumeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function __construct(
        protected ApplicationService $applicationService,
        protected ResumeService $resumeService,
    ) {}

    public function store(StoreApplicationRequest $request, Vacancy $vacancy): RedirectResponse
    {
        abort_unless($vacancy->is_active, 404);

        /** @var User $user */
        $user = $request->user();

        if (! $this->resumeService->userHasResume($user)) {
            return back()->with('error', 'Сначала создайте резюме.');
        }

        if ($this->applicationService->hasUserAppliedToVacancy($user, $vacancy)) {
            return back()->with('status', 'Вы уже откликнулись на эту вакансию.');
        }

        $application = $this->applicationService->submitApplication(
            $user,
            $vacancy,
            $request->validated()['cover_letter'] ?? null,
        );

        if ($application === null) {
            return back()->with('error', 'Не удалось отправить отклик.');
        }

        return back()->with('status', 'Отклик отправлен.');
    }

    public function index(Request $request): View
    {
        return view('employer.applications.index', [
            'applications' => $this->applicationService->getApplicationsForEmployer($request->user()),
        ]);
    }

    public function updateStatus(UpdateApplicationStatusRequest $request, Application $application): RedirectResponse
    {
        $this->authorize('updateStatus', $application);

        $this->applicationService->updateApplicationStatus(
            $application,
            $request->enum('status', ApplicationStatus::class),
        );

        return back()->with('status', 'Статус отклика обновлён.');
    }
}
