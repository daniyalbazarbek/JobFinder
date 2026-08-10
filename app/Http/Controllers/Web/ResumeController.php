<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\StoreResumeRequest;
use App\Services\ResumeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ResumeController extends Controller
{
    public function __construct(protected ResumeService $resumeService) {}

    public function create(): View
    {
        return view('resumes.create');
    }

    public function store(StoreResumeRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['user_id'] = $request->user()->getAuthIdentifier();
        $data['skills'] = $this->normalizeSkills($data['skills'] ?? null);
        $data['experience_years'] = $data['experience_years'] ?? 0;
        $data['currency'] = $data['currency'] ?? 'KZT';
        $data['is_active'] = true;

        $this->resumeService->create($data);

        return redirect()
            ->route('applicant.dashboard')
            ->with('status', 'Резюме успешно сохранено.');
    }

    private function normalizeSkills(?string $skills): array
    {
        if ($skills === null || trim($skills) === '') {
            return [];
        }

        return array_values(array_unique(array_filter(array_map(
            fn (string $skill) => trim($skill),
            explode(',', $skills),
        ))));
    }
}
