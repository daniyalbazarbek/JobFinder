<?php

namespace App\Repositories\Eloquent;

use App\Enums\UserRole;
use App\Models\Company;
use App\Models\User;
use App\Models\Vacancy;
use App\Repositories\Interfaces\PlatformRepositoryInterface;

class PlatformRepository implements PlatformRepositoryInterface
{
    public function statistics(): array
    {
        return [
            'vacancies' => Vacancy::query()->where('is_active', true)->count(),
            'companies' => Company::query()->count(),
            'applicants' => User::query()->where('role', UserRole::Applicant)->count(),
        ];
    }
}
