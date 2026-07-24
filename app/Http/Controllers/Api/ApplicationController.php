<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Application\StoreApplicationRequest;
use App\Http\Requests\Application\UpdateApplicationRequest;
use App\Http\Resources\ApplicationCollection;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use App\Services\ApplicationService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ApplicationController extends Controller
{
    public function __construct(protected ApplicationService $applicationService)
    {
    }

    /**
     * @return ApplicationCollection
     */
    public function index(): ApplicationCollection
    {
        return new ApplicationCollection($this->applicationService->all());
    }

    public function store(StoreApplicationRequest $request): JsonResponse
    {
        $application = $this->applicationService->create($request->validated());

        return (new ApplicationResource($application))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * @param StoreApplicationRequest $request
     * @return ApplicationResource
     */
    public function storeNew(StoreApplicationRequest $request): ApplicationResource
    {
        return new ApplicationResource($this->applicationService->create($request->validated()));
    }


    public function show(Application $application): ApplicationResource
    {
        return new ApplicationResource($this->applicationService->show($application));
    }

    public function update(UpdateApplicationRequest $request, Application $application): ApplicationResource
    {
        return new ApplicationResource($this->applicationService->update($application, $request->validated()));
    }

    public function destroy(Application $application): JsonResponse
    {
        $this->applicationService->delete($application);

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
