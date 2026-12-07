<?php

namespace Tests\Feature;

use App\Enums\VacancySource;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HhRssImportTest extends TestCase
{
    use RefreshDatabase;

    private string $feedXml = '';

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake(fn () => Http::response($this->feedXml, 200, ['Content-Type' => 'application/rss+xml']));
    }

    public function test_rss_import_creates_read_only_external_vacancies(): void
    {
        $this->fakeFeed($this->rss('123', 'Data Science Intern', 'Acme', 'Алматы', 'от 100 000 до 200 000 ₸'));

        $this->artisan('vacancies:import-hh-rss', ['--limit' => 10])
            ->assertSuccessful();

        $vacancy = Vacancy::query()->firstOrFail();

        $this->assertSame(VacancySource::Hh, $vacancy->source);
        $this->assertTrue($vacancy->isExternal());
        $this->assertNull($vacancy->company_id);
        $this->assertSame('123', $vacancy->external_id);
        $this->assertSame('https://hh.kz/vacancy/123', $vacancy->external_url);
        $this->assertSame('Acme', $vacancy->external_company_name);
        $this->assertSame('Алматы', $vacancy->location);
        $this->assertSame(100000, $vacancy->salary_from);
        $this->assertSame(200000, $vacancy->salary_to);
        $this->assertTrue($vacancy->isInternship());

        $this->get(route('vacancies.show', $vacancy))
            ->assertOk()
            ->assertSee(__('vacancies.open_on_hh'))
            ->assertSee('Acme');

        Vacancy::factory()->create([
            'title' => 'Local Manual Role',
            'is_active' => true,
        ]);

        $this->get(route('vacancies.index', ['source' => 'hh']))
            ->assertOk()
            ->assertSee('Data Science Intern')
            ->assertDontSee('Local Manual Role');

        $this->get(route('vacancies.index'))
            ->assertOk()
            ->assertSee('Data Science Intern');
    }

    public function test_external_vacancy_cannot_accept_local_applications(): void
    {
        $this->fakeFeed($this->rss('124', 'PHP Developer', 'Acme', 'Астана', 'не указан'));

        $this->artisan('vacancies:import-hh-rss', ['--limit' => 10])->assertSuccessful();

        $vacancy = Vacancy::query()->firstOrFail();
        $applicant = User::factory()->applicant()->create();

        $this->actingAs($applicant, 'api')
            ->post(route('applications.store', $vacancy))
            ->assertNotFound();

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_reimport_updates_instead_of_duplicating(): void
    {
        $this->fakeFeed($this->rss('125', 'Backend Developer', 'Acme', 'Алматы', 'не указан'));

        $this->artisan('vacancies:import-hh-rss', ['--limit' => 10])->assertSuccessful();
        $this->artisan('vacancies:import-hh-rss', ['--limit' => 10])->assertSuccessful();

        $this->assertDatabaseCount('vacancies', 1);
    }

    public function test_prune_archives_vacancies_missing_from_the_new_feed(): void
    {
        $this->fakeFeed($this->rss('126', 'Old Vacancy', 'Acme', 'Алматы', 'не указан'));
        $this->artisan('vacancies:import-hh-rss', ['--limit' => 10])->assertSuccessful();

        $old = Vacancy::query()->firstOrFail();

        $this->fakeFeed($this->rss('127', 'New Vacancy', 'Acme', 'Алматы', 'не указан'));
        $this->artisan('vacancies:import-hh-rss', ['--limit' => 10, '--prune' => true])->assertSuccessful();

        $this->assertFalse($old->fresh()->is_active);
        $this->assertTrue(Vacancy::query()->where('external_id', '127')->firstOrFail()->is_active);
    }

    private function fakeFeed(string $xml): void
    {
        $this->feedXml = $xml;
    }

    private function rss(string $id, string $title, string $company, string $region, string $salary): string
    {
        return <<<XML
<?xml version="1.0" encoding="utf-8"?>
<rss version="2.0">
  <channel>
    <title>HeadHunter Vacancy</title>
    <link>https://hh.kz</link>
    <item>
      <title>{$title}</title>
      <link>https://hh.kz/vacancy/{$id}</link>
      <guid>https://hh.kz/vacancy/{$id}</guid>
      <pubDate>2026-12-07T10:00:00+03:00</pubDate>
      <description><![CDATA[<p>Вакансия компании: {$company}</p> <p>Создана: 07.12.2026</p> <p>Регион: {$region}</p> <p>Предполагаемый уровень месячного дохода: {$salary}</p>]]></description>
    </item>
  </channel>
</rss>
XML;
    }
}
