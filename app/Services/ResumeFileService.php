<?php

namespace App\Services;

use App\Models\Resume;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Owns the physical storage of resume files: disk selection, directory layout,
 * replacement and streaming. Keeping it out of ResumeService keeps the domain
 * service free of filesystem and HTTP response concerns.
 */
class ResumeFileService
{
    public const DIRECTORY = 'resumes';

    /**
     * Persist an uploaded file and return the columns to write on the model.
     *
     * @return array{file_path: string, file_name: string}
     */
    public function store(UploadedFile $file): array
    {
        $path = $file->store(self::DIRECTORY, config('filesystems.default'));

        if ($path === false) {
            throw new RuntimeException(trans('resumes.file_store_failed'));
        }

        return [
            'file_path' => $path,
            'file_name' => $this->sanitizeName($file->getClientOriginalName()),
        ];
    }

    public function delete(?string $path): void
    {
        if (filled($path)) {
            $this->disk()->delete($path);
        }
    }

    public function download(Resume $resume): StreamedResponse
    {
        return $this->disk()->download($resume->file_path, $resume->file_name);
    }

    private function disk(): Filesystem
    {
        return Storage::disk(config('filesystems.default'));
    }

    /**
     * Keep the original name readable when the file is downloaded.
     */
    private function sanitizeName(string $name): string
    {
        $name = basename(str_replace('\\', '/', $name));

        return Str::limit($name !== '' ? $name : 'resume.pdf', 200, '');
    }
}
