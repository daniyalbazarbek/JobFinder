<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Http\Requests\Resume\StoreResumeRequest;
use App\Http\Requests\Resume\UpdateResumeRequest;
use App\Http\Resources\ResumeResource;
use App\Models\Resume;
use App\Services\ResumeService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ResumeController extends Controller
{
    public function __construct(protected ResumeService $resumeService)
    {
    }

    public function index(): AnonymousResourceCollection
    {
        return ResumeResource::collection($this->resumeService->all());
    }

    public function store(StoreResumeRequest $request): JsonResponse
    {
        $resume = $this->resumeService->create($request->validated());

        return (new ResumeResource($resume))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Resume $resume): ResumeResource
    {
        return new ResumeResource($this->resumeService->show($resume));
    }

    public function update(UpdateResumeRequest $request, Resume $resume): ResumeResource
    {
        return new ResumeResource($this->resumeService->update($resume, $request->validated()));
    }

    public function destroy(Resume $resume): JsonResponse
    {
        $this->resumeService->delete($resume);

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
