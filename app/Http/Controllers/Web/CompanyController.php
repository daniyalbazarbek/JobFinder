<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\CompanyService;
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
}
