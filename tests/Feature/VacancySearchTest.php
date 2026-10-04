<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VacancySearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_search_form_submits_search_and_location_to_the_catalog(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('action="'.route('vacancies.index').'"', false)
            ->assertSee('name="q"', false)
            ->assertSee('name="location"', false);
    }

    public function test_search_finds_active_vacancies_by_title_company_and_description(): void
    {
        $company = Company::factory()->create(['name' => 'Acme Engineering']);

        Vacancy::factory()->for($company)->create([
            'title' => 'Platform Engineer',
            'description' => 'Build services with Kubernetes and Go.',
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'Unrelated Accountant',
            'description' => 'Financial reporting.',
            'is_active' => true,
        ]);

        $this->get('/vacancies?q=Platform')
            ->assertOk()
            ->assertSee('Platform Engineer')
            ->assertDontSee('Unrelated Accountant');

        $this->get('/vacancies?q=Acme')
            ->assertOk()
            ->assertSee('Platform Engineer')
            ->assertDontSee('Unrelated Accountant');

        $this->get('/vacancies?q=Kubernetes')
            ->assertOk()
            ->assertSee('Platform Engineer')
            ->assertDontSee('Unrelated Accountant');
    }

    public function test_location_filter_can_be_combined_with_search(): void
    {
        Vacancy::factory()->create([
            'title' => 'Laravel Developer Astana',
            'description' => 'PHP and Laravel.',
            'location' => 'Астана',
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'Laravel Developer Almaty',
            'description' => 'PHP and Laravel.',
            'location' => 'Алматы',
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'Designer Astana',
            'description' => 'Product design.',
            'location' => 'Астана',
            'is_active' => true,
        ]);

        $this->get('/vacancies?q=Laravel&location='.urlencode('Астана'))
            ->assertOk()
            ->assertSee('Laravel Developer Astana')
            ->assertDontSee('Laravel Developer Almaty')
            ->assertDontSee('Designer Astana');
    }

    public function test_search_never_returns_inactive_vacancies(): void
    {
        Vacancy::factory()->create([
            'title' => 'Visible Search Result',
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'Hidden Search Result',
            'is_active' => false,
        ]);

        $this->get('/vacancies?q=Search Result')
            ->assertOk()
            ->assertSee('Visible Search Result')
            ->assertDontSee('Hidden Search Result');
    }

    public function test_search_request_trims_filter_values(): void
    {
        Vacancy::factory()->create([
            'title' => 'Trimmed Search Result',
            'location' => 'Astana',
            'is_active' => true,
        ]);

        $response = $this->get('/vacancies?'.http_build_query([
            'q' => '  Trimmed  ',
            'location' => '  Astana  ',
        ]));

        $response
            ->assertOk()
            ->assertSee('Trimmed Search Result');
        $this->assertSame('Trimmed', $response->viewData('filters')['q']);
        $this->assertSame('Astana', $response->viewData('filters')['location']);
    }

    public function test_search_rejects_invalid_filter_values(): void
    {
        $this->from('/')
            ->get('/vacancies?'.http_build_query(['q' => str_repeat('x', 256)]))
            ->assertRedirect('/')
            ->assertSessionHasErrors('q');

        $this->from('/')
            ->get('/vacancies?'.http_build_query(['location' => ['Astana']]))
            ->assertRedirect('/')
            ->assertSessionHasErrors('location');
    }

    public function test_search_parameters_are_preserved_in_pagination_links(): void
    {
        Vacancy::factory()->count(13)->create([
            'title' => 'Developer Position',
            'location' => 'Astana',
            'is_active' => true,
        ]);

        $response = $this->get('/vacancies?q=Developer&location=Astana');

        $response->assertOk();

        $nextPageUrl = $response->viewData('vacancies')->nextPageUrl();

        $this->assertNotNull($nextPageUrl);
        $this->assertStringContainsString('q=Developer', $nextPageUrl);
        $this->assertStringContainsString('location=Astana', $nextPageUrl);
    }
}
