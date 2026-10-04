<?php

namespace Tests\Feature\Api;

use App\Enums\ApplicationStatus;
use App\Models\Resume;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
