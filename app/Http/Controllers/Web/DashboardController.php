<?php

namespace App\Http\Controllers\Web;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ApplicationService;
use App\Services\CompanyService;
use App\Services\ConversationService;
use App\Services\FavoriteService;
use App\Services\ResumeService;
use App\Services\VacancyRecommendationService;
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
        protected VacancyRecommendationService $recommendationService,
        protected FavoriteService $favoriteService,
        protected ConversationService $conversationService,
    ) {}

    public function applicant(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $resume = $this->resumeService->findResumeForUser($user);
        $applications = $this->applicationService->getApplicationsForApplicant($user);

        return view('applicant.dashboard', [
            'resume' => $resume,
            'completion' => $resume ? $this->resumeService->calculateResumeCompletion($resume) : 0,
            'applications' => $applications,
            'pendingCount' => $applications->where('status', ApplicationStatus::Pending)->count(),
            'acceptedCount' => $applications->where('status', ApplicationStatus::Accepted)->count(),
            'rejectedCount' => $applications->where('status', ApplicationStatus::Rejected)->count(),
            'recommendations' => $this->recommendationService->recommendForUser($user, 5),
            'favoriteVacancyIds' => $this->favoriteService->favoriteVacancyIds($user),
            'conversations' => $this->conversationService->getConversationsFor($user)->keyBy('application_id'),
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
            'companyCompletion' => $company ? $this->companyService->calculateProfileCompletion($company) : 0,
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
