<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpportunityCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_employer_can_create_an_internship_with_student_details(): void
    {
        $employer = User::factory()->employer()->create();
        Company::factory()->for($employer)->create();

        $this->actingAs($employer, 'api')
            ->post(route('employer.vacancies.store'), [
                'title' => 'Data Science Internship',
                'description' => 'Work with real datasets.',
                'employment_type' => 'full_time',
                'opportunity_type' => 'internship',
                'duration_months' => 6,
                'application_deadline' => now()->addMonth()->toDateString(),
                'stipend' => 150000,
                'required_study_year' => 3,
                'required_study_program' => 'Data Science',
                'seats' => 5,
                'is_remote' => '1',
                'language' => 'Русский',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $vacancy = Vacancy::query()->firstOrFail();

        $this->assertSame('internship', $vacancy->opportunity_type->value);
        $this->assertSame(6, $vacancy->duration_months);
        $this->assertSame(150000, $vacancy->stipend);
        $this->assertSame(3, $vacancy->required_study_year);
        $this->assertSame('Data Science', $vacancy->required_study_program);
        $this->assertTrue($vacancy->is_remote);
    }

    public function test_internship_requires_duration_and_deadline(): void
    {
        $employer = User::factory()->employer()->create();
        Company::factory()->for($employer)->create();

        $this->actingAs($employer, 'api')
            ->post(route('employer.vacancies.store'), [
                'title' => 'Internship',
                'employment_type' => 'full_time',
                'opportunity_type' => 'internship',
            ])
            ->assertSessionHasErrors(['duration_months', 'application_deadline']);

        $this->assertDatabaseCount('vacancies', 0);
    }

    public function test_regular_vacancy_defaults_to_the_job_type_and_clears_internship_fields(): void
    {
        $employer = User::factory()->employer()->create();
        Company::factory()->for($employer)->create();

        $this->actingAs($employer, 'api')
            ->post(route('employer.vacancies.store'), [
                'title' => 'Backend Developer',
                'employment_type' => 'full_time',
                'duration_months' => 3,
                'application_deadline' => now()->addMonth()->toDateString(),
            ])
            ->assertRedirect();

        $vacancy = Vacancy::query()->firstOrFail();

        $this->assertSame('job', $vacancy->opportunity_type->value);
        $this->assertNull($vacancy->duration_months);
        $this->assertNull($vacancy->application_deadline);
    }

    public function test_catalog_can_be_filtered_by_opportunity_type(): void
    {
        $company = Company::factory()->create();

        Vacancy::factory()->for($company)->create([
            'title' => 'Regular Backend Role',
            'is_active' => true,
            'opportunity_type' => 'job',
        ]);

        Vacancy::factory()->for($company)->internship()->create([
            'title' => 'Unique Data Internship',
            'is_active' => true,
        ]);

        $this->get(route('vacancies.index', ['opportunity_type' => 'internship']))
            ->assertOk()
            ->assertSee('Unique Data Internship')
            ->assertDontSee('Regular Backend Role');

        $this->get(route('internships.index'))
            ->assertOk()
            ->assertSee('Unique Data Internship')
            ->assertDontSee('Regular Backend Role');
    }
}
