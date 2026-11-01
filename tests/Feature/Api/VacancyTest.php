<?php

namespace Tests\Feature\Api;

use App\Enums\EmploymentType;
use App\Models\Company;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VacancyTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_vacancy_is_publicly_available(): void
    {
        $vacancy = Vacancy::factory()->create(['is_active' => true]);

        $this->getJson("/api/vacancies/{$vacancy->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $vacancy->id);
    }

    public function test_inactive_vacancy_is_not_publicly_available(): void
    {
        $vacancy = Vacancy::factory()->create(['is_active' => false]);

        $this->getJson("/api/vacancies/{$vacancy->id}")
            ->assertNotFound();
    }

    public function test_catalog_supports_search_and_filter_parameters(): void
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
            'title' => 'Inactive Matching Role',
            'description' => 'Laravel and PHP.',
            'location' => 'Астана',
            'employment_type' => EmploymentType::FullTime,
            'salary_from' => 600000,
            'salary_to' => 800000,
            'is_active' => false,
        ]);

        $this->getJson('/api/vacancies?'.http_build_query([
            'q' => 'Laravel',
            'location' => 'Астана',
            'employment_type' => EmploymentType::FullTime->value,
            'salary_min' => 500000,
        ]))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Matching Laravel Role');
    }

    public function test_catalog_rejects_invalid_filters(): void
    {
        $this->getJson('/api/vacancies?employment_type=not-a-type&salary_min=-1')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['employment_type', 'salary_min']);
    }

    public function test_catalog_supports_salary_range_filter(): void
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

        $this->getJson('/api/vacancies?salary_min=400000&salary_max=600000')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson('/api/vacancies?salary_max=600000')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_catalog_rejects_salary_range_with_maximum_below_minimum(): void
    {
        $this->getJson('/api/vacancies?salary_min=700000&salary_max=300000')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['salary_max']);
    }

    public function test_owner_can_update_a_vacancy(): void
    {
        [$owner, $company, $vacancy] = $this->employerWithVacancy();
        $otherCompany = Company::factory()->create();

        $this->actingAs($owner, 'api')
            ->patchJson("/api/vacancies/{$vacancy->id}", [
                'company_id' => $otherCompany->id,
                'title' => 'Senior Backend Developer',
                'employment_type' => EmploymentType::Contract->value,
                'is_active' => false,
            ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Senior Backend Developer')
            ->assertJsonPath('data.company_id', $company->id)
            ->assertJsonPath('data.employment_type', EmploymentType::Contract->value)
            ->assertJsonPath('data.is_active', false);

        $this->assertSame($company->id, $vacancy->fresh()->company_id);
    }

    public function test_non_owner_cannot_update_or_delete_a_vacancy(): void
    {
        [, , $vacancy] = $this->employerWithVacancy();
        $intruder = User::factory()->employer()->create();
        Company::factory()->for($intruder)->create();

        $this->actingAs($intruder, 'api')
            ->patchJson("/api/vacancies/{$vacancy->id}", ['title' => 'Hijacked'])
            ->assertForbidden();

        $this->actingAs($intruder, 'api')
            ->deleteJson("/api/vacancies/{$vacancy->id}")
            ->assertForbidden();

        $this->assertNotSoftDeleted($vacancy);
    }

    public function test_owner_can_soft_delete_a_vacancy(): void
    {
        [$owner, , $vacancy] = $this->employerWithVacancy();

        $this->actingAs($owner, 'api')
            ->deleteJson("/api/vacancies/{$vacancy->id}")
            ->assertNoContent();

        $this->assertSoftDeleted('vacancies', ['id' => $vacancy->id]);

        $this->getJson("/api/vacancies/{$vacancy->id}")->assertNotFound();
        $this->getJson('/api/vacancies')->assertOk()->assertJsonCount(0, 'data');
    }

    /**
     * @return array{0: User, 1: Company, 2: Vacancy}
     */
    private function employerWithVacancy(): array
    {
        $owner = User::factory()->employer()->create();
        $company = Company::factory()->for($owner)->create();
        $vacancy = Vacancy::factory()->for($company)->create(['is_active' => true]);

        return [$owner, $company, $vacancy];
    }
}
