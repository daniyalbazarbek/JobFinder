<?php

namespace App\Services\Recommendations;

use App\Models\Vacancy;

readonly class VacancyMatch
{
    /**
     * @param  array<int, string>  $matchedSkills
     */
    public function __construct(
        public Vacancy $vacancy,
        public int $score,
        public array $matchedSkills,
        public bool $cityMatches,
    ) {}
}
