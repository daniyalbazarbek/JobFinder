<?php

namespace App\Services;

use App\Models\Resume;
use App\Models\User;
use App\Models\Vacancy;
use App\Repositories\Interfaces\ResumeRepositoryInterface;
use App\Repositories\Interfaces\VacancyRepositoryInterface;
use App\Services\Recommendations\VacancyMatch;
use Illuminate\Support\Collection;

class VacancyRecommendationService
{
    public function __construct(
        protected VacancyRepositoryInterface $vacancies,
        protected ResumeRepositoryInterface $resumes,
    ) {}

    /**
     * Rank active vacancies for the applicant's resume. A vacancy is only
     * recommended when at least one resume skill appears in it, which keeps
     * unrelated or empty test vacancies out of the list.
     *
     * @return Collection<int, VacancyMatch>
     */
    public function recommendForUser(User $user, ?int $limit = null): Collection
    {
        $resume = $this->resumes->findResumeForUser($user);

        if ($resume === null || empty($resume->skills)) {
            return collect();
        }

        $skills = $this->normalizeSkills($resume->skills);

        if ($skills === []) {
            return collect();
        }

        $matches = $this->vacancies->getActiveVacancies([])
            ->map(fn (Vacancy $vacancy): ?VacancyMatch => $this->matchVacancy($resume, $vacancy, $skills))
            ->filter()
            ->sort(function (VacancyMatch $left, VacancyMatch $right): int {
                return ($right->score <=> $left->score)
                    ?: ($right->vacancy->created_at <=> $left->vacancy->created_at);
            })
            ->values();

        return $limit !== null ? $matches->take($limit) : $matches;
    }

    /**
     * @param  array<int, string>  $skills
     */
    private function matchVacancy(Resume $resume, Vacancy $vacancy, array $skills): ?VacancyMatch
    {
        $haystack = mb_strtolower(trim(($vacancy->title ?? '').' '.($vacancy->description ?? '')));

        $matchedSkills = array_values(array_filter(
            $skills,
            fn (string $skill): bool => preg_match('/(?<![\p{L}\p{N}])'.preg_quote(mb_strtolower($skill), '/').'(?![\p{L}\p{N}])/u', $haystack) === 1,
        ));

        if ($matchedSkills === []) {
            return null;
        }

        $skillPoints = 70 * count($matchedSkills) / count($skills);
        $cityMatches = $this->cityMatches($resume, $vacancy);
        $titleMatches = $this->titleMatches($resume, $vacancy);

        $score = (int) min(100, round(
            $skillPoints
            + ($cityMatches ? 20 : 0)
            + ($titleMatches ? 10 : 0),
        ));

        return new VacancyMatch($vacancy, $score, $matchedSkills, $cityMatches);
    }

    private function cityMatches(Resume $resume, Vacancy $vacancy): bool
    {
        $city = trim((string) $resume->city);
        $location = trim((string) $vacancy->location);

        if ($city === '' || $location === '') {
            return false;
        }

        return mb_stripos($location, $city) !== false || mb_stripos($city, $location) !== false;
    }

    private function titleMatches(Resume $resume, Vacancy $vacancy): bool
    {
        $titleWords = collect(preg_split('/[^\p{L}\p{N}+#.]+/u', mb_strtolower((string) $resume->title)) ?: [])
            ->filter(fn (string $word): bool => mb_strlen($word) >= 3)
            ->reject(fn (string $word): bool => in_array($word, ['and', 'the', 'for', 'with', 'developer', 'разработчик'], true));

        $vacancyTitle = mb_strtolower((string) $vacancy->title);

        return $titleWords->contains(fn (string $word): bool => mb_strpos($vacancyTitle, $word) !== false);
    }

    /**
     * @param  array<int, string>  $skills
     * @return array<int, string>
     */
    private function normalizeSkills(array $skills): array
    {
        return collect($skills)
            ->map(fn ($skill): string => trim((string) $skill))
            ->filter()
            ->unique(fn (string $skill): string => mb_strtolower($skill))
            ->values()
            ->all();
    }
}
