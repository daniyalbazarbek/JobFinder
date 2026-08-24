<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Application\StoreApplicationRequest;
use App\Http\Requests\Application\UpdateApplicationRequest;
use App\Http\Resources\ApplicationCollection;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use App\Models\User;
use App\Models\Vacancy;
use App\Services\ApplicationService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ApplicationController extends Controller
{
    public function __construct(protected ApplicationService $applicationService) {}

    /**
     * List applications for the employer's vacancies.
     */
    public function index(): ApplicationCollection
    {
        return new ApplicationCollection($this->applicationService->all());
    }

    /**
     * Apply to a vacancy with an optional cover letter.
     */
    public function store(StoreApplicationRequest $request): ApplicationResource|JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $vacancy = Vacancy::query()->findOrFail($request->integer('vacancy_id'));

        abort_unless($vacancy->is_active, Response::HTTP_NOT_FOUND);

        $application = $this->applicationService->apply(
            $user,
            $vacancy,
            $request->validated('cover_letter'),
        );

        if ($application === null) {
            return response()->json(
                ['message' => 'A resume is required and duplicate applications are not allowed.'],
                Response::HTTP_UNPROCESSABLE_ENTITY,
            );
        }

        return new ApplicationResource($application);
    }

    /**
     * Show an application.
     */
    public function show(Application $application): ApplicationResource
    {
        return new ApplicationResource($this->applicationService->show($application));
    }

    /**
     * Update an application (change status).
     */
    public function update(UpdateApplicationRequest $request, Application $application): ApplicationResource
    {
        $this->authorize('updateStatus', $application);

        return new ApplicationResource($this->applicationService->update($application, $request->validated()));
    }

    /**
     * Delete an application.
     */
    public function destroy(Application $application): JsonResponse
    {
        $this->authorize('delete', $application);

        $this->applicationService->delete($application);

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
