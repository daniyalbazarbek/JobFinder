<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Services\CompanyService;
use App\Services\VacancyService;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function __construct(protected CompanyService $companyService) {}

    public function index(): View
    {
        return view('companies.index', [
            'companies' => $this->companyService->getCompaniesWithVacancyCounts(),
        ]);
    }

    public function show(Company $company, VacancyService $vacancies): View
    {
        return view('companies.show', [
            'company' => $this->companyService->getCompanyDetails($company),
            'vacancies' => $vacancies->getVacanciesForCompany($company)->where('is_active', true),
        ]);
    }
}
