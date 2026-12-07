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
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResumeController extends Controller
{
    public function __construct(protected ResumeService $resumeService) {}

    /**
     * List resumes (employer browse).
     */
    public function index(): ResumeCollection
    {
        return new ResumeCollection($this->resumeService->paginateActiveResumes());
    }

    /**
     * Create a resume (applicant, one per user).
     */
    public function store(StoreResumeRequest $request): ResumeResource
    {
        $resume = $this->resumeService->findResumeForUser($request->user());

        abort_if($resume, Response::HTTP_UNPROCESSABLE_ENTITY, trans('resumes.already_exists'));

        return new ResumeResource(
            $this->resumeService->createResumeForUser($request->user(), $request->validated())
        );
    }

    /**
     * Show a resume (employer).
     */
    public function show(Resume $resume): ResumeResource
    {
        abort_unless($resume->is_active, Response::HTTP_NOT_FOUND);

        return new ResumeResource($this->resumeService->getResumeDetails($resume));
    }

    /**
     * Update a resume (owner only).
     */
    public function update(UpdateResumeRequest $request, Resume $resume): ResumeResource
    {
        $this->authorize('update', $resume);

        return new ResumeResource($this->resumeService->updateResume($resume, $request->validated()));
    }

    /**
     * Download the stored resume PDF (owner or employer).
     */
    public function downloadFile(Resume $resume): StreamedResponse
    {
        $this->authorize('downloadFile', $resume);

        abort_unless($resume->has_file, Response::HTTP_NOT_FOUND, trans('resumes.file_missing'));

        return $this->resumeService->downloadResumeFile($resume);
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
