<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Resume\StoreResumeRequest;
use App\Http\Requests\Resume\UpdateResumeRequest;
use App\Http\Resources\ResumeCollection;
use App\Http\Resources\ResumeResource;
use App\Models\Resume;
use App\Services\ResumeService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ResumeController extends Controller
{
    public function __construct(protected ResumeService $resumeService) {}

    /**
     * List resumes (employer browse).
     */
    public function index(): ResumeCollection
    {
        return new ResumeCollection($this->resumeService->all());
    }

    /**
     * Create a resume (applicant, one per user).
     */
    public function store(StoreResumeRequest $request): ResumeResource
    {
        $resume = $this->resumeService->findResumeForUser($request->user());

        abort_if($resume, Response::HTTP_UNPROCESSABLE_CONTENT, trans('resumes.already_exists'));

        return new ResumeResource(
            $this->resumeService->createResumeForUser($request->user(), $request->validated())
        );
    }

    /**
     * Show a resume (employer).
     */
    public function show(Resume $resume): ResumeResource
    {
        return new ResumeResource($this->resumeService->getResumeDetails($resume));
    }

    /**
     * Update a resume (owner only).
     */
    public function update(UpdateResumeRequest $request, Resume $resume): ResumeResource
    {
        $this->authorize('update', $resume);

        return new ResumeResource($this->resumeService->update($resume, $request->validated()));
    }

    /**
     * Delete a resume (owner only).
     */
    public function destroy(Resume $resume): JsonResponse
    {
        $this->authorize('delete', $resume);

        $this->resumeService->delete($resume);

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
