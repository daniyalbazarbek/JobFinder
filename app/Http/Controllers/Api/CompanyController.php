<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Company\StoreCompanyRequest;
use App\Http\Requests\Company\UpdateCompanyRequest;
use App\Http\Resources\CompanyCollection;
use App\Http\Resources\CompanyResource;
use App\Models\Company;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class CompanyController extends Controller
{
    public function __construct(protected CompanyService $companyService) {}

    /**
     * List companies (public catalog).
     */
    public function index(): CompanyCollection
    {
        return new CompanyCollection($this->companyService->paginateCompaniesWithVacancyCounts());
    }

    /**
     * Create a company.
     */
    public function store(StoreCompanyRequest $request): CompanyResource|JsonResponse
    {
        if ($this->companyService->findCompanyForUser($request->user()) !== null) {
            return response()->json(
                ['message' => trans('companies.already_exists')],
                Response::HTTP_UNPROCESSABLE_ENTITY,
            );
        }

        return new CompanyResource(
            $this->companyService->createForUser($request->user(), $request->validated())
        );
    }

    /**
     * Show a company (public).
     */
    public function show(Company $company): CompanyResource
    {
        return new CompanyResource($this->companyService->getCompanyDetails($company));
    }

    /**
     * Update a company (owner only).
     */
    public function update(UpdateCompanyRequest $request, Company $company): CompanyResource
    {
        $this->authorize('update', $company);

        return new CompanyResource($this->companyService->updateCompanyDetails($company, $request->validated()));
    }

    /**
     * Delete a company (owner only).
     */
    public function destroy(Company $company): JsonResponse
    {
        $this->authorize('delete', $company);

        $name = $company->name;
        $this->companyService->delete($company);

        return response()->json([
            'message' => trans('messages.deleted', ['name' => $name]),
        ]);
    }
}
