<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Assistant\AskAssistantRequest;
use App\Models\Vacancy;
use App\Services\Assistant\AssistantService;
use App\Services\Assistant\AssistantUnavailableException;
use Illuminate\Http\JsonResponse;

class AssistantController extends Controller
{
    public function __construct(protected AssistantService $assistantService) {}

    public function ask(AskAssistantRequest $request): JsonResponse
    {
        $data = $request->validated();

        $vacancy = isset($data['vacancy_id'])
            ? Vacancy::query()->with('company')->find($data['vacancy_id'])
            : null;

        try {
            $answer = $this->assistantService->answer(
                $data['message'],
                $data['history'] ?? [],
                $vacancy,
                $request->user('api'),
            );
        } catch (AssistantUnavailableException) {
            return response()->json([
                'message' => trans('assistant.unavailable'),
            ], 503);
        }

        return response()->json($answer);
    }
}
