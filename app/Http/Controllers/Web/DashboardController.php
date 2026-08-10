<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ApplicationService;
use App\Services\CompanyService;
use App\Services\ResumeService;
use App\Services\VacancyService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected ApplicationService $applicationService,
        protected VacancyService $vacancyService,
        protected ResumeService $resumeService,
        protected CompanyService $companyService,
    ) {}

    public function applicant(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $resume = $this->resumeService->firstForUser($user);
        $applications = $this->applicationService->forApplicant($user);

        return view('applicant.dashboard', [
            'resume' => $resume,
            'completion' => $resume ? $this->resumeService->completionRate($resume) : 0,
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

        $company = $this->companyService->forUser($user);
        $applications = $this->applicationService->forEmployer($user);
        $vacancies = $company ? $this->vacancyService->forCompany($company) : collect();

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
}
