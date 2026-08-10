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
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function __construct(protected ApplicationService $applicationService) {}

    public function store(StoreApplicationRequest $request, Vacancy $vacancy): RedirectResponse
    {
        abort_unless($vacancy->is_active, 404);

        /** @var User $user */
        $user = $request->user();

        if ($user->resumes()->doesntExist()) {
            return back()->with('error', 'Сначала создайте резюме.');
        }

        if ($this->applicationService->hasApplied($user, $vacancy)) {
            return back()->with('status', 'Вы уже откликнулись на эту вакансию.');
        }

        $application = $this->applicationService->apply(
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
        /** @var User $user */
        $user = $request->user();

        return view('employer.applications.index', [
            'applications' => $this->applicationService->forEmployer($user),
        ]);
    }

    public function updateStatus(UpdateApplicationStatusRequest $request, Application $application): RedirectResponse
    {
        $this->authorizeApplication($request, $application);

        $this->applicationService->updateStatus(
            $application,
            $request->enum('status', ApplicationStatus::class),
        );

        return back()->with('status', 'Статус отклика обновлён.');
    }

    private function authorizeApplication(Request $request, Application $application): void
    {
        abort_unless(
            $application->vacancy->company->user_id === $request->user()->getAuthIdentifier(),
            403,
        );
    }
}
