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
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResumeController extends Controller
{
    public function __construct(protected ResumeService $resumeService) {}

    public function create(Request $request): View|RedirectResponse
    {
        $resume = $this->resumeService->findResumeForUser($request->user());

        if ($resume) {
            return redirect()->route('resumes.edit', $resume);
        }

        return view('resumes.create');
    }

    public function store(StoreResumeRequest $request): RedirectResponse
    {
        $resume = $this->resumeService->findResumeForUser($request->user());

        if ($resume) {
            return redirect()->route('resumes.edit', $resume);
        }

        $resume = $this->resumeService->createResumeForUser($request->user(), $request->validated());

        return redirect()
            ->route('resumes.edit', $resume)
            ->with('status', trans('resumes.created'));
    }

    public function edit(Resume $resume): View
    {
        $this->authorize('update', $resume);

        return view('resumes.edit', ['resume' => $resume]);
    }

    public function update(UpdateResumeRequest $request, Resume $resume): RedirectResponse
    {
        $this->authorize('update', $resume);

        $this->resumeService->updateResume($resume, $request->validated());

        return redirect()
            ->route('applicant.dashboard')
            ->with('status', trans('resumes.updated'));
    }

    public function downloadFile(Resume $resume): StreamedResponse
    {
        $this->authorize('downloadFile', $resume);

        abort_unless($resume->has_file, Response::HTTP_NOT_FOUND, trans('resumes.file_missing'));

        return $this->resumeService->downloadResumeFile($resume);
    }
}
