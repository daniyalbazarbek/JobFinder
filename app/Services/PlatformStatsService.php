<?php

namespace App\Services;

use App\Repositories\Interfaces\PlatformRepositoryInterface;

class PlatformStatsService
{
    public function __construct(private PlatformRepositoryInterface $repository) {}

    public function statistics(): array
    {
        return $this->repository->statistics();
    }
}
