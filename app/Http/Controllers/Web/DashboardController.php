<?php

namespace App\Http\Controllers\Web;

use App\Enums\ApplicationStatus;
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

        $resume = $this->resumeService->findResumeForUser($user);
        $applications = $this->applicationService->getApplicationsForApplicant($user);
        $latestVacancies = $this->vacancyService->getLatestVacancies(2);

        return view('applicant.dashboard', [
            'resume' => $resume,
            'completion' => $resume ? $this->resumeService->calculateResumeCompletion($resume) : 0,
            'applications' => $applications,
            'pendingCount' => $applications->where('status', ApplicationStatus::Pending)->count(),
            'acceptedCount' => $applications->where('status', ApplicationStatus::Accepted)->count(),
            'rejectedCount' => $applications->where('status', ApplicationStatus::Rejected)->count(),
            'latestVacancies' => $latestVacancies,
        ]);
    }

    public function employer(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $company = $this->companyService->findCompanyForUser($user);
        $applications = $this->applicationService->getApplicationsForEmployer($user);

        return view('employer.dashboard', [
            'company' => $company,
            'vacancies' => $company ? $this->vacancyService->getVacanciesForCompany($company) : collect(),
            'applications' => $applications,
            'applicationsCount' => $applications->count(),
            'pendingCount' => $applications->where('status', ApplicationStatus::Pending)->count(),
            'reviewedCount' => $applications->where('status', ApplicationStatus::Reviewed)->count(),
            'acceptedCount' => $applications->where('status', ApplicationStatus::Accepted)->count(),
            'rejectedCount' => $applications->where('status', ApplicationStatus::Rejected)->count(),
            'recentApplications' => $applications->take(3),
        ]);
    }
}
