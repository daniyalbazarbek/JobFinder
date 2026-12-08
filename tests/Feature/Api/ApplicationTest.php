<?php

namespace Tests\Feature\Api;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Company;
use App\Models\Resume;
use App\Models\User;
use App\Models\Vacancy;
use App\Notifications\ApplicationStatusChanged;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_applicant_cannot_override_application_ownership_or_initial_status(): void
    {
        $applicant = User::factory()->applicant()->create();
        $resume = Resume::factory()->for($applicant)->create();
        $otherApplicant = User::factory()->applicant()->create();
        $otherResume = Resume::factory()->for($otherApplicant)->create();
        $vacancy = Vacancy::factory()->create(['is_active' => true]);

        $response = $this->actingAs($applicant, 'api')->postJson('/api/applications', [
            'vacancy_id' => $vacancy->id,
            'user_id' => $otherApplicant->id,
            'resume_id' => $otherResume->id,
            'status' => ApplicationStatus::Accepted->value,
            'cover_letter' => 'I am interested in this vacancy.',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.user_id', $applicant->id)
            ->assertJsonPath('data.resume_id', $resume->id)
            ->assertJsonPath('data.status', ApplicationStatus::Pending->value);

        $this->assertDatabaseHas('applications', [
            'vacancy_id' => $vacancy->id,
            'user_id' => $applicant->id,
            'resume_id' => $resume->id,
            'status' => ApplicationStatus::Pending->value,
        ]);
        $this->assertDatabaseMissing('applications', [
            'user_id' => $otherApplicant->id,
        ]);
    }

    public function test_applicant_without_resume_cannot_apply(): void
    {
        $applicant = User::factory()->applicant()->create();
        $vacancy = Vacancy::factory()->create(['is_active' => true]);

        $this->actingAs($applicant, 'api')
            ->postJson('/api/applications', ['vacancy_id' => $vacancy->id])
            ->assertUnprocessable();

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_applicant_cannot_apply_twice_to_the_same_vacancy(): void
    {
        $applicant = User::factory()->applicant()->create();
        Resume::factory()->for($applicant)->create();
        $vacancy = Vacancy::factory()->create(['is_active' => true]);

        $this->actingAs($applicant, 'api')
            ->postJson('/api/applications', ['vacancy_id' => $vacancy->id])
            ->assertCreated();

        $this->actingAs($applicant, 'api')
            ->postJson('/api/applications', ['vacancy_id' => $vacancy->id])
            ->assertUnprocessable();

        $this->assertDatabaseCount('applications', 1);
    }

    public function test_applicant_cannot_apply_to_an_inactive_vacancy(): void
    {
        $applicant = User::factory()->applicant()->create();
        Resume::factory()->for($applicant)->create();
        $vacancy = Vacancy::factory()->create(['is_active' => false]);

        $this->actingAs($applicant, 'api')
            ->postJson('/api/applications', ['vacancy_id' => $vacancy->id])
            ->assertNotFound();

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_employer_sees_only_their_company_applications(): void
    {
        [$employer, , , , , $ownApplication] = $this->applicationForEmployer();
        [, , , , , $foreignApplication] = $this->applicationForEmployer();

        $response = $this->actingAs($employer, 'api')->getJson('/api/applications');

        $response->assertOk();

        $ids = collect($response->json('data'))->pluck('id')->all();

        $this->assertSame([$ownApplication->id], $ids);
        $this->assertNotContains($foreignApplication->id, $ids);
    }

    public function test_employer_cannot_show_a_foreign_application(): void
    {
        [$employer] = $this->applicationForEmployer();
        [, , , , , $foreignApplication] = $this->applicationForEmployer();

        $this->actingAs($employer, 'api')
            ->getJson('/api/applications/'.$foreignApplication->id)
            ->assertForbidden();
    }

    public function test_employer_can_update_only_the_status_over_the_api(): void
    {
        Notification::fake();

        [$employer, , $vacancy, $applicant, $resume, $application] = $this->applicationForEmployer();
        $otherVacancy = Vacancy::factory()->create();
        $otherApplicant = User::factory()->applicant()->create();
        $otherResume = Resume::factory()->for($otherApplicant)->create();

        $this->actingAs($employer, 'api')
            ->patchJson('/api/applications/'.$application->id, [
                'status' => ApplicationStatus::Accepted->value,
                'user_id' => $otherApplicant->id,
                'resume_id' => $otherResume->id,
                'vacancy_id' => $otherVacancy->id,
                'cover_letter' => 'Overwritten',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', ApplicationStatus::Accepted->value)
            ->assertJsonPath('data.user_id', $applicant->id)
            ->assertJsonPath('data.resume_id', $resume->id)
            ->assertJsonPath('data.vacancy_id', $vacancy->id);

        $application->refresh();

        $this->assertSame($applicant->id, $application->user_id);
        $this->assertSame($resume->id, $application->resume_id);
        $this->assertSame($vacancy->id, $application->vacancy_id);
        $this->assertSame(ApplicationStatus::Accepted, $application->status);

        Notification::assertSentTo($applicant, ApplicationStatusChanged::class);
    }

    /**
     * @return array{0: User, 1: Company, 2: Vacancy, 3: User, 4: Resume, 5: Application}
     */
    private function applicationForEmployer(): array
    {
        $employer = User::factory()->employer()->create();
        $company = Company::factory()->for($employer)->create();
        $vacancy = Vacancy::factory()->for($company)->create(['is_active' => true]);
        $applicant = User::factory()->applicant()->create();
        $resume = Resume::factory()->for($applicant)->create();

        $application = Application::factory()->create([
            'vacancy_id' => $vacancy->id,
            'user_id' => $applicant->id,
            'resume_id' => $resume->id,
            'status' => ApplicationStatus::Pending,
        ]);

        return [$employer, $company, $vacancy, $applicant, $resume, $application];
    }
}
