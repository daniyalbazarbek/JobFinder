<?php

namespace App\Services;

use App\Models\Resume;
use App\Models\User;
use App\Repositories\Interfaces\ResumeRepositoryInterface;
use App\Repositories\Interfaces\ResumeSectionRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResumeService extends BaseService
{
    public function __construct(
        ResumeRepositoryInterface $repository,
        protected ResumeFileService $files,
        protected ResumeSectionRepositoryInterface $sections,
    ) {
        parent::__construct($repository);
    }

    public function getResumeDetails(Resume $resume): Resume
    {
        return $resume;
    }

    public function findResumeForUser(User $user): ?Resume
    {
        return $this->repository->findResumeForUser($user);
    }

    public function userHasResume(User $user): bool
    {
        return $this->repository->resumeExistsForUser($user);
    }

    public function paginateActiveResumes(int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->paginateActive($perPage);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function paginateOpenToOffers(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return $this->repository->paginateOpenToOffers($filters, $perPage);
    }

    public function createResumeForUser(User $user, array $data): Resume
    {
        return DB::transaction(function () use ($user, $data) {
            $sections = Arr::only($data, ['experiences', 'educations']);
            unset($data['experiences'], $data['educations']);
            $file = $this->pullUploadedFile($data);

            $data['user_id'] = $user->id;
            $data['skills'] = $this->normalizeSkills($data['skills'] ?? null);
            $data['academic_interests'] = $this->normalizeList($data['academic_interests'] ?? null);
            $data['languages'] = $this->normalizeList($data['languages'] ?? null);
            $data['open_to_offers'] = (bool) ($data['open_to_offers'] ?? false);
            $data['experience_years'] = $data['experience_years'] ?? 0;
            $data['currency'] = $data['currency'] ?? 'KZT';
            $data['is_active'] = true;

            $resume = $this->repository->create($data);
            $this->sections->syncForResume($resume, $sections);

            return $file ? $this->attachResumeFile($resume, $file) : $resume;
        });
    }

    public function updateResume(Resume $resume, array $data): Resume
    {
        return DB::transaction(function () use ($resume, $data) {
            $sections = Arr::only($data, ['experiences', 'educations']);
            unset($data['experiences'], $data['educations']);
            $file = $this->pullUploadedFile($data);
            $shouldRemoveFile = (bool) ($data['remove_file'] ?? false);

            unset($data['remove_file']);

            if (array_key_exists('skills', $data)) {
                $data['skills'] = $this->normalizeSkills($data['skills']);
            }

            foreach (['academic_interests', 'languages'] as $listField) {
                if (array_key_exists($listField, $data)) {
                    $data[$listField] = $this->normalizeList($data[$listField]);
                }
            }

            if (array_key_exists('open_to_offers', $data)) {
                $data['open_to_offers'] = (bool) $data['open_to_offers'];
            }

            $resume = $this->repository->update($resume, $data);
            $this->sections->syncForResume($resume, $sections);

            if ($file) {
                return $this->attachResumeFile($resume, $file);
            }

            return $shouldRemoveFile ? $this->deleteResumeFile($resume) : $resume;
        });
    }

    /**
     * Store the uploaded file on the resume, replacing and cleaning up any
     * previously stored file. Only the owner may call this, so the previous
     * path always belongs to the same resume.
     */
    public function attachResumeFile(Resume $resume, UploadedFile $file): Resume
    {
        $previousPath = $resume->file_path;

        $resume->forceFill($this->files->store($file))->save();

        if ($previousPath !== $resume->file_path) {
            $this->files->delete($previousPath);
        }

        return $resume;
    }

    public function deleteResumeFile(Resume $resume): Resume
    {
        $previousPath = $resume->file_path;

        $resume->forceFill(['file_path' => null, 'file_name' => null])->save();

        $this->files->delete($previousPath);

        return $resume;
    }

    public function downloadResumeFile(Resume $resume): StreamedResponse
    {
        return $this->files->download($resume);
    }

    public function calculateResumeCompletion(Resume $resume): int
    {
        $checks = [
            $resume->summary,
            $resume->phone,
            $resume->city,
            $resume->experience_years > 0 || $resume->experiences->isNotEmpty(),
            $resume->education || $resume->educations->isNotEmpty(),
            ! empty($resume->skills),
            $resume->expected_salary,
        ];

        $filled = collect($checks)->filter()->count();

        return (int) round($filled / count($checks) * 100);
    }

    /**
     * The uploaded file is never a model attribute, so it must leave the
     * payload before it reaches the repository.
     */
    private function pullUploadedFile(array &$data): ?UploadedFile
    {
        $file = $data['file'] ?? null;

        unset($data['file']);

        return $file instanceof UploadedFile ? $file : null;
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

    /**
     * @return array<int, string>
     */
    private function normalizeList(mixed $value): array
    {
        if (is_array($value)) {
            $items = $value;
        } elseif (is_string($value)) {
            $items = preg_split('/[,;\n]+/u', $value) ?: [];
        } else {
            $items = [];
        }

        return collect($items)
            ->map(fn ($item): string => trim((string) $item))
            ->filter()
            ->unique(fn (string $item): string => mb_strtolower($item))
            ->values()
            ->all();
    }
}
