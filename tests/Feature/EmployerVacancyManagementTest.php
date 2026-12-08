<?php

namespace Tests\Feature;

use App\Enums\EmploymentType;
use App\Models\Application;
use App\Models\Company;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployerVacancyManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: User, 1: Company, 2: Vacancy}
     */
    private function employerWithVacancy(): array
    {
        $user = User::factory()->employer()->create();
        $company = Company::factory()->for($user)->create();
        $vacancy = Vacancy::factory()->for($company)->create([
            'title' => 'Backend Developer',
            'description' => 'Build APIs with Laravel.',
            'employment_type' => EmploymentType::FullTime,
            'location' => 'Алматы',
            'salary_from' => 400000,
            'salary_to' => 600000,
            'is_active' => true,
        ]);

        return [$user, $company, $vacancy];
    }

    public function test_guests_cannot_manage_vacancies(): void
    {
        $vacancy = Vacancy::factory()->create();

        $this->get(route('employer.vacancies.edit', $vacancy))->assertRedirect(route('login'));
        $this->put(route('employer.vacancies.update', $vacancy), [])->assertRedirect(route('login'));
        $this->delete(route('employer.vacancies.destroy', $vacancy))->assertRedirect(route('login'));
    }

    public function test_applicants_cannot_manage_vacancies(): void
    {
        $vacancy = Vacancy::factory()->create();
        $applicant = User::factory()->applicant()->create();

        $this->actingAs($applicant, 'api')
            ->get(route('employer.vacancies.edit', $vacancy))
            ->assertForbidden();

        $this->actingAs($applicant, 'api')
            ->put(route('employer.vacancies.update', $vacancy), ['title' => 'Hijacked'])
            ->assertForbidden();

        $this->actingAs($applicant, 'api')
            ->delete(route('employer.vacancies.destroy', $vacancy))
            ->assertForbidden();
    }

    public function test_employers_cannot_manage_another_employers_vacancy(): void
    {
        $vacancy = Vacancy::factory()->create();
        $intruder = User::factory()->employer()->create();
        Company::factory()->for($intruder)->create();

        $this->actingAs($intruder, 'api')
            ->get(route('employer.vacancies.edit', $vacancy))
            ->assertForbidden();

        $this->actingAs($intruder, 'api')
            ->put(route('employer.vacancies.update', $vacancy), [
                'title' => 'Hijacked',
                'employment_type' => EmploymentType::FullTime->value,
            ])
            ->assertForbidden();

        $this->actingAs($intruder, 'api')
            ->delete(route('employer.vacancies.destroy', $vacancy))
            ->assertForbidden();

        $this->assertNotSoftDeleted($vacancy);
        $this->assertNotSame('Hijacked', $vacancy->fresh()->title);
    }

    public function test_employer_can_open_the_edit_form_with_existing_values(): void
    {
        [$user, , $vacancy] = $this->employerWithVacancy();

        $this->actingAs($user, 'api')
            ->get(route('employer.vacancies.edit', $vacancy))
            ->assertOk()
            ->assertSee(route('employer.vacancies.update', $vacancy), false)
            ->assertSee(route('employer.vacancies.destroy', $vacancy), false)
            ->assertSee('value="Backend Developer"', false)
            ->assertSee('value="400000"', false)
            ->assertSee('value="Алматы"', false);
    }

    public function test_employer_dashboard_shows_management_actions(): void
    {
        [$user, , $vacancy] = $this->employerWithVacancy();

        $this->actingAs($user, 'api')
            ->get(route('employer.dashboard'))
            ->assertOk()
            ->assertSee(route('employer.vacancies.edit', $vacancy), false)
            ->assertSee(route('employer.vacancies.destroy', $vacancy), false);
    }

    public function test_employer_can_update_a_vacancy_without_changing_its_company(): void
    {
        [$user, $company, $vacancy] = $this->employerWithVacancy();
        $otherCompany = Company::factory()->create();

        $this->actingAs($user, 'api')
            ->put(route('employer.vacancies.update', $vacancy), [
                'company_id' => $otherCompany->id,
                'title' => 'Senior Backend Developer',
                'description' => 'Lead API development.',
                'employment_type' => EmploymentType::Contract->value,
                'location' => 'Астана',
                'salary_from' => 700000,
                'salary_to' => 900000,
                'is_active' => '1',
            ])
            ->assertRedirect(route('employer.dashboard'))
            ->assertSessionHas('success');

        $vacancy->refresh();

        $this->assertSame('Senior Backend Developer', $vacancy->title);
        $this->assertSame('Lead API development.', $vacancy->description);
        $this->assertSame(EmploymentType::Contract, $vacancy->employment_type);
        $this->assertSame('Астана', $vacancy->location);
        $this->assertSame(700000, $vacancy->salary_from);
        $this->assertSame(900000, $vacancy->salary_to);
        $this->assertTrue($vacancy->is_active);
        $this->assertSame($company->id, $vacancy->company_id);
    }

    public function test_employer_can_deactivate_a_vacancy(): void
    {
        [$user, , $vacancy] = $this->employerWithVacancy();

        $this->actingAs($user, 'api')
            ->put(route('employer.vacancies.update', $vacancy), [
                'title' => $vacancy->title,
                'employment_type' => $vacancy->employment_type->value,
                'is_active' => '0',
            ])
            ->assertRedirect(route('employer.dashboard'));

        $this->assertFalse($vacancy->fresh()->is_active);
    }

    public function test_update_validates_salary_range_and_employment_type(): void
    {
        [$user, , $vacancy] = $this->employerWithVacancy();

        $this->actingAs($user, 'api')
            ->from(route('employer.vacancies.edit', $vacancy))
            ->put(route('employer.vacancies.update', $vacancy), [
                'title' => 'Updated title',
                'employment_type' => 'not-a-type',
                'salary_from' => 900000,
                'salary_to' => 100000,
            ])
            ->assertRedirect(route('employer.vacancies.edit', $vacancy))
            ->assertSessionHasErrors(['employment_type', 'salary_to']);

        $this->assertNotSame('Updated title', $vacancy->fresh()->title);
    }

    public function test_employer_must_archive_a_vacancy_with_applications_instead_of_deleting_it(): void
    {
        [$user, , $vacancy] = $this->employerWithVacancy();
        $application = Application::factory()->for($vacancy)->create();

        $this->actingAs($user, 'api')
            ->from(route('employer.dashboard'))
            ->delete(route('employer.vacancies.destroy', $vacancy))
            ->assertRedirect(route('employer.dashboard'))
            ->assertSessionHas('error');

        $this->assertNotSoftDeleted('vacancies', ['id' => $vacancy->id]);
        $this->assertDatabaseHas('applications', ['id' => $application->id]);
        $this->assertNotNull(Vacancy::find($vacancy->id));

        $this->actingAs($user, 'api')
            ->patch(route('employer.vacancies.archive', $vacancy))
            ->assertRedirect();

        $this->get(route('vacancies.index'))
            ->assertOk()
            ->assertDontSee('Backend Developer');

        $this->actingAs($user, 'api')
            ->get(route('employer.applications.index'))
            ->assertOk()
            ->assertSee('Backend Developer');
    }

    public function test_only_the_owner_can_preview_an_inactive_vacancy(): void
    {
        [$user, , $vacancy] = $this->employerWithVacancy();
        $vacancy->update(['is_active' => false]);

        $this->get(route('vacancies.show', $vacancy))->assertNotFound();

        $this->actingAs($user, 'api')
            ->get(route('vacancies.show', $vacancy))
            ->assertOk()
            ->assertSee($vacancy->title);
    }
}
