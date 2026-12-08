<?php

namespace App\Services\Hh;

use App\Enums\EmploymentType;
use App\Enums\OpportunityType;
use App\Enums\VacancySource;
use App\Models\Vacancy;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class HhRssVacancyImporter
{
    public function __construct(protected HhRssClient $client) {}

    /**
     * @return array{created: int, updated: int, skipped: int, archived: int}
     */
    public function import(int $limit = 200, bool $prune = false): array
    {
        $limit = max(1, $limit);
        $seen = [];
        $created = 0;
        $updated = 0;
        $skipped = 0;

        foreach ((array) config('services.hh_rss.queries', []) as $query) {
            if (count($seen) >= $limit) {
                break;
            }

            try {
                $items = $this->client->fetch($query);
            } catch (Throwable $exception) {
                Log::warning('HH RSS query failed', [
                    'query' => $query,
                    'error' => $exception->getMessage(),
                ]);

                continue;
            }

            foreach ($items as $item) {
                if (count($seen) >= $limit) {
                    break 2;
                }

                $externalId = $this->externalId($item['link']);

                if ($externalId === null || isset($seen[$externalId])) {
                    $skipped++;

                    continue;
                }

                $seen[$externalId] = true;
                $vacancy = Vacancy::query()->updateOrCreate(
                    [
                        'source' => VacancySource::Hh->value,
                        'external_id' => $externalId,
                    ],
                    $this->mapItem($item),
                );

                $vacancy->wasRecentlyCreated ? $created++ : $updated++;
            }
        }

        $archived = 0;

        if ($prune) {
            $archived = Vacancy::query()
                ->where('source', VacancySource::Hh->value)
                ->whereNotIn('external_id', array_keys($seen))
                ->where('is_active', true)
                ->update(['is_active' => false]);
        }

        return compact('created', 'updated', 'skipped', 'archived');
    }

    private function externalId(string $link): ?string
    {
        if (preg_match('#/vacancy/(\d+)#', $link, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }

    /**
     * @param  array{title: string, link: string, guid: string, pubDate: string, description: string}  $item
     * @return array<string, mixed>
     */
    private function mapItem(array $item): array
    {
        $plain = trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode($item['description']))) ?? '');
        $company = $this->field($plain, 'Вакансия компании:');
        $region = $this->field($plain, 'Регион:');
        $salaryText = $this->field($plain, 'Предполагаемый уровень месячного дохода:');
        [$salaryFrom, $salaryTo] = $this->salary($salaryText);
        $isInternship = preg_match('/(стаж|интерн|intern|trainee)/iu', $item['title'].' '.$plain) === 1;

        $descriptionParts = array_filter([
            $company ? 'Компания: '.$company : null,
            $region ? 'Регион: '.$region : null,
            $salaryText ? 'Доход: '.$salaryText : null,
        ]);

        return [
            'company_id' => null,
            'title' => Str::limit($item['title'], 255, ''),
            'description' => implode("\n", $descriptionParts),
            'salary_from' => $salaryFrom,
            'salary_to' => $salaryTo,
            'currency' => 'KZT',
            'employment_type' => $isInternship ? EmploymentType::Internship->value : EmploymentType::FullTime->value,
            'opportunity_type' => $isInternship ? OpportunityType::Internship->value : OpportunityType::Job->value,
            'location' => $region ? Str::limit($region, 255, '') : null,
            'is_active' => true,
            'is_external' => true,
            'external_url' => $item['link'],
            'external_company_name' => $company ? Str::limit($company, 255, '') : null,
            'external_company_logo' => null,
            'source_published_at' => $this->publishedAt($item['pubDate']),
            'imported_at' => now(),
            'raw_payload' => [
                'title' => $item['title'],
                'link' => $item['link'],
                'guid' => $item['guid'],
                'pubDate' => $item['pubDate'],
                'description' => $plain,
            ],
        ];
    }

    private function field(string $text, string $label): ?string
    {
        if (preg_match('/'.preg_quote($label, '/').'\s*(.*?)(?=\s+(?:Создана|Регион|Предполагаемый)|$)/u', $text, $matches) === 1) {
            return trim($matches[1]) ?: null;
        }

        return null;
    }

    /**
     * @return array{0: int|null, 1: int|null}
     */
    private function salary(?string $salaryText): array
    {
        if ($salaryText === null || preg_match('/не указан/iu', $salaryText) === 1) {
            return [null, null];
        }

        preg_match_all('/\d[\d\s]*\d|\d/u', $salaryText, $matches);

        $numbers = array_values(array_filter(array_map(
            fn (string $value): int => (int) preg_replace('/\D+/', '', $value),
            $matches[0] ?? [],
        )));

        if ($numbers === []) {
            return [null, null];
        }

        if (count($numbers) === 1) {
            if (preg_match('/до/iu', $salaryText) === 1 && preg_match('/от/iu', $salaryText) !== 1) {
                return [null, $numbers[0]];
            }

            return [$numbers[0], null];
        }

        return [$numbers[0], $numbers[1]];
    }

    private function publishedAt(string $date): ?Carbon
    {
        try {
            return Carbon::parse($date);
        } catch (Throwable) {
            return null;
        }
    }
}
