<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vacancy\StoreVacancyRequest;
use App\Http\Requests\Vacancy\UpdateVacancyRequest;
use App\Http\Resources\VacancyCollection;
use App\Http\Resources\VacancyResource;
use App\Models\Vacancy;
use App\Services\VacancyService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class VacancyController extends Controller
{
    public function __construct(protected VacancyService $vacancyService) {}

    public function index(): VacancyCollection
    {
        return new VacancyCollection($this->vacancyService->all());
    }

    public function store(StoreVacancyRequest $request): VacancyResource
    {
        $vacancy = $this->vacancyService->create($request->validated());

        return new VacancyResource($vacancy);
    }

    public function show(Vacancy $vacancy): VacancyResource
    {
        return new VacancyResource($this->vacancyService->show($vacancy));
    }

    public function update(UpdateVacancyRequest $request, Vacancy $vacancy): VacancyResource
    {
        $this->authorize('update', $vacancy);

        return new VacancyResource($this->vacancyService->update($vacancy, $request->validated()));
    }

    public function destroy(Vacancy $vacancy): JsonResponse
    {
        $this->authorize('delete', $vacancy);

        $this->vacancyService->delete($vacancy);

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
