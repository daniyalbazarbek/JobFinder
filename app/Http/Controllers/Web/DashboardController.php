<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use App\Models\User;
use App\Services\ApplicationService;
use App\Services\VacancyService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected ApplicationService $applicationService,
        protected VacancyService $vacancyService,
    ) {}

    public function applicant(Request $request): View
    {
        $user = $request->user();

        $applications = $this->applicationService->forApplicant($user);

        return view('applicant.dashboard', [
            'resume' => $user->resumes()->first(),
            'completion' => $this->completion($user->resumes()->first()),
            'applications' => $applications,
            'pendingCount' => $applications->where('status->value', 'pending')->count(),
            'acceptedCount' => $applications->where('status->value', 'accepted')->count(),
            'rejectedCount' => $applications->where('status->value', 'rejected')->count(),
        ]);
    }

    public function employer(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $company = $user->company;
        $applications = $this->applicationService->forEmployer($user);
        $vacancies = $company
            ? $company->vacancies()->withCount('applications')->latest()->get()
            : collect();

        return view('employer.dashboard', [
            'company' => $company,
            'vacancies' => $vacancies,
            'applications' => $applications,
            'applicationsCount' => $applications->count(),
            'pendingCount' => $applications->where('status->value', 'pending')->count(),
            'acceptedCount' => $applications->where('status->value', 'accepted')->count(),
            'recentApplications' => $applications->take(3),
        ]);
    }

    private function completion(?Resume $resume): int
    {
        if ($resume === null) {
            return 0;
        }

        $checks = [
            $resume->summary,
            $resume->phone,
            $resume->city,
            $resume->experience_years > 0,
            $resume->education,
            ! empty($resume->skills),
            $resume->expected_salary,
        ];

        $filled = collect($checks)->filter()->count();

        return (int) round($filled / count($checks) * 100);
    }
}
