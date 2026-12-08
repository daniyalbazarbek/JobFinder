<?php

namespace Tests\Feature;

use App\Enums\EmploymentType;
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

    public function test_employment_type_filter_returns_only_matching_vacancies(): void
    {
        Vacancy::factory()->create([
            'title' => 'Full Time Role',
            'employment_type' => EmploymentType::FullTime,
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'Internship Role',
            'employment_type' => EmploymentType::Internship,
            'is_active' => true,
        ]);

        $this->get('/vacancies?employment_type=internship')
            ->assertOk()
            ->assertSee('Internship Role')
            ->assertDontSee('Full Time Role');
    }

    public function test_salary_min_filter_matches_salary_ranges_and_open_ended_salaries(): void
    {
        Vacancy::factory()->create([
            'title' => 'Range Above Minimum',
            'salary_from' => 500000,
            'salary_to' => 700000,
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'Open Ended Above Minimum',
            'salary_from' => 650000,
            'salary_to' => null,
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'Below Minimum',
            'salary_from' => 100000,
            'salary_to' => 200000,
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'No Salary Specified',
            'salary_from' => null,
            'salary_to' => null,
            'is_active' => true,
        ]);

        $this->get('/vacancies?salary_min=600000')
            ->assertOk()
            ->assertSee('Range Above Minimum')
            ->assertSee('Open Ended Above Minimum')
            ->assertDontSee('Below Minimum')
            ->assertDontSee('No Salary Specified');
    }

    public function test_all_filters_can_be_combined(): void
    {
        Vacancy::factory()->create([
            'title' => 'Matching Laravel Role',
            'description' => 'Laravel and PHP.',
            'location' => 'Астана',
            'employment_type' => EmploymentType::FullTime,
            'salary_from' => 600000,
            'salary_to' => 800000,
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'Wrong Employment Type',
            'description' => 'Laravel and PHP.',
            'location' => 'Астана',
            'employment_type' => EmploymentType::Contract,
            'salary_from' => 600000,
            'salary_to' => 800000,
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'Wrong Salary',
            'description' => 'Laravel and PHP.',
            'location' => 'Астана',
            'employment_type' => EmploymentType::FullTime,
            'salary_from' => 100000,
            'salary_to' => 200000,
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'Wrong Location',
            'description' => 'Laravel and PHP.',
            'location' => 'Алматы',
            'employment_type' => EmploymentType::FullTime,
            'salary_from' => 600000,
            'salary_to' => 800000,
            'is_active' => true,
        ]);

        $this->get('/vacancies?'.http_build_query([
            'q' => 'Laravel',
            'location' => 'Астана',
            'employment_type' => EmploymentType::FullTime->value,
            'salary_min' => 500000,
        ]))
            ->assertOk()
            ->assertSee('Matching Laravel Role')
            ->assertDontSee('Wrong Employment Type')
            ->assertDontSee('Wrong Salary')
            ->assertDontSee('Wrong Location');
    }

    public function test_search_rejects_invalid_employment_type_and_salary(): void
    {
        $this->from('/vacancies')
            ->get('/vacancies?'.http_build_query([
                'employment_type' => 'not-a-type',
                'salary_min' => -1,
            ]))
            ->assertRedirect('/vacancies')
            ->assertSessionHasErrors(['employment_type', 'salary_min']);
    }

    public function test_all_filters_are_preserved_in_pagination_links(): void
    {
        Vacancy::factory()->count(13)->create([
            'title' => 'Developer Position',
            'location' => 'Astana',
            'employment_type' => EmploymentType::FullTime,
            'salary_from' => 500000,
            'salary_to' => 700000,
            'is_active' => true,
        ]);

        $response = $this->get('/vacancies?'.http_build_query([
            'q' => 'Developer',
            'location' => 'Astana',
            'employment_type' => EmploymentType::FullTime->value,
            'salary_min' => 400000,
            'salary_max' => 900000,
        ]));

        $response->assertOk();

        $nextPageUrl = $response->viewData('vacancies')->nextPageUrl();

        $this->assertNotNull($nextPageUrl);
        $this->assertStringContainsString('q=Developer', $nextPageUrl);
        $this->assertStringContainsString('location=Astana', $nextPageUrl);
        $this->assertStringContainsString('employment_type=full_time', $nextPageUrl);
        $this->assertStringContainsString('salary_min=400000', $nextPageUrl);
        $this->assertStringContainsString('salary_max=900000', $nextPageUrl);
    }

    public function test_salary_max_filter_matches_vacancies_starting_below_the_maximum(): void
    {
        Vacancy::factory()->create([
            'title' => 'Fits Range',
            'salary_from' => 500000,
            'salary_to' => 700000,
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'Open Ended Fits',
            'salary_from' => null,
            'salary_to' => 500000,
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'Too Expensive',
            'salary_from' => 800000,
            'salary_to' => 1000000,
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'No Salary Specified',
            'salary_from' => null,
            'salary_to' => null,
            'is_active' => true,
        ]);

        $this->get('/vacancies?salary_max=600000')
            ->assertOk()
            ->assertSee('Fits Range')
            ->assertSee('Open Ended Fits')
            ->assertDontSee('Too Expensive')
            ->assertDontSee('No Salary Specified');
    }

    public function test_salary_range_filter_uses_overlap_semantics(): void
    {
        Vacancy::factory()->create([
            'title' => 'Overlaps From Below',
            'salary_from' => 300000,
            'salary_to' => 500000,
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'Overlaps From Above',
            'salary_from' => 500000,
            'salary_to' => 700000,
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'Starts Above Range',
            'salary_from' => 650000,
            'salary_to' => null,
            'is_active' => true,
        ]);
        Vacancy::factory()->create([
            'title' => 'Below Range',
            'salary_from' => 100000,
            'salary_to' => 200000,
            'is_active' => true,
        ]);

        $this->get('/vacancies?salary_min=400000&salary_max=600000')
            ->assertOk()
            ->assertSee('Overlaps From Below')
            ->assertSee('Overlaps From Above')
            ->assertDontSee('Starts Above Range')
            ->assertDontSee('Below Range');
    }

    public function test_salary_range_rejects_maximum_below_minimum(): void
    {
        $this->from('/vacancies')
            ->get('/vacancies?'.http_build_query([
                'salary_min' => 700000,
                'salary_max' => 300000,
            ]))
            ->assertRedirect('/vacancies')
            ->assertSessionHasErrors('salary_max');
    }

    public function test_catalog_renders_sidebar_filters_and_mobile_toggle(): void
    {
        $this->get('/vacancies')
            ->assertOk()
            ->assertSee('data-filters-toggle', false)
            ->assertSee('data-filters-panel', false)
            ->assertSee('data-filters-backdrop', false)
            ->assertSee('name="q"', false)
            ->assertSee('name="location"', false)
            ->assertSee('name="employment_type"', false)
            ->assertSee('name="salary_min"', false)
            ->assertSee('name="salary_max"', false)
            ->assertSee(__('vacancies.filters_apply'));
    }

    public function test_active_filters_are_rendered_as_removable_chips(): void
    {
        Vacancy::factory()->create([
            'title' => 'Chip Role',
            'location' => 'Астана',
            'employment_type' => EmploymentType::FullTime,
            'salary_from' => 500000,
            'salary_to' => 700000,
            'is_active' => true,
        ]);

        $this->get('/vacancies?'.http_build_query([
            'q' => 'Chip',
            'location' => 'Астана',
            'employment_type' => EmploymentType::FullTime->value,
            'salary_min' => 400000,
            'salary_max' => 800000,
        ]))
            ->assertOk()
            ->assertSee('aria-label="'.__('vacancies.remove_filter').': Chip"', false)
            ->assertSee('aria-label="'.__('vacancies.remove_filter').': Астана"', false)
            ->assertSee('400 000 – 800 000 ₸');
    }
}
