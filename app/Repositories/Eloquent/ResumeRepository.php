<?php

namespace App\Repositories\Eloquent;

use App\Models\Resume;
use App\Repositories\Interfaces\ResumeRepositoryInterface;

class ResumeRepository extends BaseRepository implements ResumeRepositoryInterface
{
    public function __construct(Resume $resume)
    {
        parent::__construct($resume);
    }

}
