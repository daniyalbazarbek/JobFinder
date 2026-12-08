<?php

namespace App\Services\Assistant;

use App\Models\Vacancy;
use App\Repositories\Interfaces\VacancyRepositoryInterface;
use Illuminate\Support\Str;

class VacancyContextBuilder
{
    public function __construct(protected VacancyRepositoryInterface $vacancyRepository) {}

    /**
     * Build a compact, AI-friendly snapshot of the public catalog.
     *
     * @return array<int, array<string, mixed>>
     */
    public function build(?Vacancy $currentVacancy = null, int $limit = 10): array
    {
        $vacancies = [];

        if ($currentVacancy !== null && $currentVacancy->is_active) {
            $vacancies[] = $currentVacancy;
        }

        foreach ($this->vacancyRepository->getLatestVacancies($limit) as $vacancy) {
            if (collect($vacancies)->contains('id', $vacancy->id)) {
                continue;
            }

            $vacancies[] = $vacancy;

            if (count($vacancies) >= $limit) {
                break;
            }
        }

        return array_map(fn (Vacancy $vacancy) => $this->format($vacancy), $vacancies);
    }

    /**
     * @return array<string, mixed>
     */
    private function format(Vacancy $vacancy): array
    {
        return [
            'id' => $vacancy->id,
            'title' => $vacancy->title,
            'company' => $vacancy->displayCompanyName(),
            'location' => $vacancy->location,
            'employment_type' => $vacancy->employment_type?->label(),
            'salary' => $this->formatSalary($vacancy),
            'description' => $vacancy->description
                ? Str::limit(strip_tags($vacancy->description), 200)
                : null,
            'url' => route('vacancies.show', $vacancy),
        ];
    }

    private function formatSalary(Vacancy $vacancy): ?string
    {
        $currency = $vacancy->currency ?: 'KZT';
        $from = $vacancy->salary_from !== null
            ? number_format($vacancy->salary_from, 0, '.', ' ')
            : null;
        $to = $vacancy->salary_to !== null
            ? number_format($vacancy->salary_to, 0, '.', ' ')
            : null;

        return match (true) {
            $from !== null && $to !== null => "{$from} – {$to} {$currency}",
            $from !== null => "from {$from} {$currency}",
            $to !== null => "up to {$to} {$currency}",
            default => null,
        };
    }
}
