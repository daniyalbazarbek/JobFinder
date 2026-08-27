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
        return new CompanyCollection($this->companyService->all());
    }

    /**
     * Create a company.
     */
    public function store(StoreCompanyRequest $request): CompanyResource
    {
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

        return new CompanyResource($this->companyService->update($company, $request->validated()));
    }

    /**
     * Delete a company (owner only).
     */
    public function destroy(Company $company): JsonResponse
    {
        $this->authorize('delete', $company);

        $this->companyService->delete($company);

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
