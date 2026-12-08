<?php

namespace App\Http\Controllers\Api;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Application\StoreApplicationRequest;
use App\Http\Requests\Application\UpdateApplicationRequest;
use App\Http\Resources\ApplicationCollection;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use App\Models\Vacancy;
use App\Services\ApplicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplicationController extends Controller
{
    public function __construct(protected ApplicationService $applicationService) {}

    /**
     * List applications for the employer's vacancies.
     */
    public function index(Request $request): ApplicationCollection
    {
        return new ApplicationCollection(
            $this->applicationService->getApplicationsForEmployer($request->user())
        );
    }

    /**
     * Apply to a vacancy with an optional cover letter.
     */
    public function store(StoreApplicationRequest $request): ApplicationResource|JsonResponse
    {
        $vacancy = Vacancy::query()->findOrFail($request->integer('vacancy_id'));

        abort_if($vacancy->isExternal(), Response::HTTP_NOT_FOUND);
        abort_unless($vacancy->is_active, Response::HTTP_NOT_FOUND);

        $application = $this->applicationService->submitApplication(
            $request->user(),
            $vacancy,
            $request->validated('cover_letter'),
        );

        if ($application === null) {
            return response()->json(
                ['message' => trans('applications.submit_failed')],
                Response::HTTP_UNPROCESSABLE_ENTITY,
            );
        }

        return new ApplicationResource($this->applicationService->getApplicationDetails($application));
    }

    /**
     * Show an application.
     */
    public function show(Application $application): ApplicationResource
    {
        $this->authorize('view', $application);

        return new ApplicationResource($application);
    }

    /**
     * Update an application status.
     */
    public function update(UpdateApplicationRequest $request, Application $application): ApplicationResource
    {
        $this->authorize('updateStatus', $application);

        return new ApplicationResource(
            $this->applicationService->updateApplicationStatus(
                $application,
                $request->enum('status', ApplicationStatus::class),
            )
        );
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
