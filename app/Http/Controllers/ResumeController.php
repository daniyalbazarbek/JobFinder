<?php

namespace App\Http\Controllers;

use App\Http\Requests\Resume\StoreResumeRequest;
use App\Http\Requests\Resume\UpdateResumeRequest;
use App\Http\Resources\ResumeResource;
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

    public function show(int $id): ResumeResource
    {
        return new ResumeResource($this->resumeService->find($id));
    }

    public function update(UpdateResumeRequest $request, int $id): ResumeResource
    {
        return new ResumeResource($this->resumeService->update($id, $request->validated()));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->resumeService->delete($id);

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
