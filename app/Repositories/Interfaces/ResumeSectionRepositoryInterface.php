<?php

namespace App\Repositories\Interfaces;

use App\Models\Resume;

interface ResumeSectionRepositoryInterface
{
    public function syncForResume(Resume $resume, array $sections): void;
}
