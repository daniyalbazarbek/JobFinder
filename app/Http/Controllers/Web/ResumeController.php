<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\StoreResumeRequest;
use App\Http\Requests\Web\UpdateResumeRequest;
use App\Models\Resume;
use App\Services\ResumeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResumeController extends Controller
{
    public function __construct(protected ResumeService $resumeService) {}

    public function create(Request $request): View|RedirectResponse
    {
        $resume = $request->user()->resumes()->first();

        if ($resume) {
            return redirect()->route('resumes.edit', $resume);
        }

        return view('resumes.create');
    }

    public function store(StoreResumeRequest $request): RedirectResponse
    {
        $resume = $request->user()->resumes()->first();

        if ($resume) {
            return redirect()->route('resumes.edit', $resume);
        }

        $data = $request->validated();

        $data['user_id'] = $request->user()->getAuthIdentifier();
        $data['skills'] = $this->normalizeSkills($data['skills'] ?? null);
        $data['experience_years'] = $data['experience_years'] ?? 0;
        $data['currency'] = $data['currency'] ?? 'KZT';
        $data['is_active'] = true;

        $resume = $this->resumeService->create($data);

        return redirect()
            ->route('resumes.edit', $resume)
            ->with('status', 'Резюме создано.');
    }

    public function edit(Request $request, Resume $resume): View
    {
        abort_unless($resume->user_id === $request->user()->getAuthIdentifier(), 403);

        return view('resumes.edit', ['resume' => $resume]);
    }

    public function update(UpdateResumeRequest $request, Resume $resume): RedirectResponse
    {
        abort_unless($resume->user_id === $request->user()->getAuthIdentifier(), 403);

        $data = $request->validated();

        $data['skills'] = $this->normalizeSkills($data['skills'] ?? null);
        $data['experience_years'] = $data['experience_years'] ?? 0;
        $data['currency'] = $data['currency'] ?? 'KZT';

        $this->resumeService->update($resume, $data);

        return redirect()
            ->route('applicant.dashboard')
            ->with('status', 'Резюме обновлено.');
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
