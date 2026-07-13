<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Http\Requests\Vacancy\StoreVacancyRequest;
use App\Http\Requests\Vacancy\UpdateVacancyRequest;
use App\Http\Resources\VacancyResource;
use App\Models\Vacancy;
use App\Services\VacancyService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class VacancyController extends Controller
{
    public function __construct(protected VacancyService $vacancyService)
    {
    }

    public function index(): AnonymousResourceCollection
    {
        return VacancyResource::collection($this->vacancyService->all());
    }

    public function store(StoreVacancyRequest $request): JsonResponse
    {
        $vacancy = $this->vacancyService->create($request->validated());

        return (new VacancyResource($vacancy))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Vacancy $vacancy): VacancyResource
    {
        return new VacancyResource($this->vacancyService->show($vacancy));
    }

    public function update(UpdateVacancyRequest $request, Vacancy $vacancy): VacancyResource
    {
        return new VacancyResource($this->vacancyService->update($vacancy, $request->validated()));
    }

    public function destroy(Vacancy $vacancy): JsonResponse
    {
        $this->vacancyService->delete($vacancy);

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
