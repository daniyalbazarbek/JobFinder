<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\AutofillResumeRequest;
use App\Services\Assistant\AssistantUnavailableException;
use App\Services\ResumeAutofillService;
use Illuminate\Http\JsonResponse;
use RuntimeException;

class ResumeAutofillController extends Controller
{
    public function __invoke(AutofillResumeRequest $request, ResumeAutofillService $service): JsonResponse
    {
        try {
            $fields = $service->extractFields($request->file('file')->getRealPath());
        } catch (AssistantUnavailableException) {
            return response()->json(['message' => __('assistant.unavailable')], 503);
        } catch (RuntimeException $exception) {
            $key = in_array($exception->getMessage(), ['extractor_unavailable', 'pdf_unreadable', 'pdf_no_text', 'ai_invalid'], true)
                ? $exception->getMessage() : 'ai_invalid';

            return response()->json(['message' => __('resume_ai.'.$key)], $key === 'extractor_unavailable' ? 503 : 422);
        }

        return response()->json(['fields' => $fields]);
    }
}
