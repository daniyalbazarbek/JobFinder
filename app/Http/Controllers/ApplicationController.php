<?php

namespace App\Http\Controllers;

use App\Http\Requests\Application\StoreApplicationRequest;
use App\Http\Requests\Application\UpdateApplicationRequest;
use App\Http\Resources\ApplicationResource;
use App\Services\ApplicationService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;

class ApplicationController extends Controller
{
    public function __construct(protected ApplicationService $applicationService)
    {
    }

    public function index(): AnonymousResourceCollection
    {
        return ApplicationResource::collection($this->applicationService->all());
    }

    public function store(StoreApplicationRequest $request): JsonResponse
    {
        $application = $this->applicationService->create($request->validated());

        return (new ApplicationResource($application))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): ApplicationResource
    {
        return new ApplicationResource($this->applicationService->find($id));
    }

    public function update(UpdateApplicationRequest $request, int $id): ApplicationResource
    {
        return new ApplicationResource($this->applicationService->update($id, $request->validated()));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->applicationService->delete($id);

        return response()->json(null, 204);
    }
}
