<?php

namespace App\Http\Controllers;

use App\Http\Requests\Company\StoreCompanyRequest;
use App\Http\Requests\Company\UpdateCompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Services\CompanyService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class CompanyController extends Controller
{
    public function __construct(protected CompanyService $companyService)
    {
    }

    public function index(): AnonymousResourceCollection
    {
        return CompanyResource::collection($this->companyService->all());
    }

    public function store(StoreCompanyRequest $request): JsonResponse
    {
        $company = $this->companyService->create($request->validated());

        return (new CompanyResource($company))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(int $id): CompanyResource
    {
        return new CompanyResource($this->companyService->find($id));
    }

    public function update(UpdateCompanyRequest $request, int $id): CompanyResource
    {
        return new CompanyResource($this->companyService->update($id, $request->validated()));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->companyService->delete($id);

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
