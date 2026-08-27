<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vacancy\StoreVacancyRequest;
use App\Http\Requests\Vacancy\UpdateVacancyRequest;
use App\Http\Resources\VacancyCollection;
use App\Http\Resources\VacancyResource;
use App\Models\Vacancy;
use App\Services\CompanyService;
use App\Services\VacancyService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class VacancyController extends Controller
{
    public function __construct(
        protected VacancyService $vacancyService,
        protected CompanyService $companyService,
    ) {}

    /**
     * List active vacancies (public catalog).
     */
    public function index(): VacancyCollection
    {
        return new VacancyCollection($this->vacancyService->all());
    }

    /**
     * Create a vacancy.
     */
    public function store(StoreVacancyRequest $request): VacancyResource
    {
        $company = $this->companyService->findCompanyForUser($request->user());

        abort_unless($company, Response::HTTP_FORBIDDEN, 'Сначала создайте профиль компании.');

        return new VacancyResource(
            $this->vacancyService->createVacancyForCompany($company, $request->validated())
        );
    }

    /**
     * Show a vacancy (public).
     */
    public function show(Vacancy $vacancy): VacancyResource
    {
        abort_unless($vacancy->is_active, Response::HTTP_NOT_FOUND);

        return new VacancyResource($vacancy->load('company'));
    }

    /**
     * Update a vacancy (owner only).
     */
    public function update(UpdateVacancyRequest $request, Vacancy $vacancy): VacancyResource
    {
        $this->authorize('update', $vacancy);

        return new VacancyResource($this->vacancyService->update($vacancy, $request->validated()));
    }

    /**
     * Delete a vacancy (owner only).
     */
    public function destroy(Vacancy $vacancy): JsonResponse
    {
        $this->authorize('delete', $vacancy);

        $this->vacancyService->delete($vacancy);

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
