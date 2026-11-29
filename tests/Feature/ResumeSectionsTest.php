<?php

namespace Tests\Feature;

use App\Models\Resume;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResumeSectionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_applicant_can_create_multiple_experience_and_education_entries(): void
    {
        $user = User::factory()->applicant()->create();
        $this->actingAs($user, 'api')->post(route('resumes.store'), $this->payload())
            ->assertSessionHasNoErrors()->assertRedirect();
        $resume = $user->resumes()->firstOrFail();
        $this->assertCount(2, $resume->experiences);
        $this->assertCount(1, $resume->educations);
        $this->assertTrue($resume->experiences->last()->is_current);
        $this->get(route('resumes.edit', $resume))->assertOk()
            ->assertSee('data-entry-template', false)->assertSee('Acme');
    }

    public function test_dates_are_validated_per_entry_and_nothing_is_written_on_error(): void
    {
        $user = User::factory()->applicant()->create();
        $payload = $this->payload();
        $payload['experiences'][0]['end_date'] = '2019-01-01';
        $payload['educations'][0]['start_date'] = 'not-a-date';
        $this->actingAs($user, 'api')->post(route('resumes.store'), $payload)
            ->assertSessionHasErrors(['experiences.0.end_date', 'educations.0.start_date']);
        $this->assertDatabaseCount('resumes', 0);
    }

    public function test_current_entry_cannot_have_an_end_date_and_past_entry_needs_one(): void
    {
        $user = User::factory()->applicant()->create();
        $payload = $this->payload();
        $payload['experiences'][1]['end_date'] = '2024-01-01';
        unset($payload['experiences'][0]['end_date']);
        $this->actingAs($user, 'api')->post(route('resumes.store'), $payload)
            ->assertSessionHasErrors(['experiences.0.end_date', 'experiences.1.end_date']);
    }

    public function test_update_replaces_only_own_entries_and_web_can_clear_all(): void
    {
        $user = User::factory()->applicant()->create();
        $other = Resume::factory()->create();
        $foreign = $other->experiences()->create($this->payload()['experiences'][0]);
        $this->actingAs($user, 'api')->post(route('resumes.store'), $this->payload())->assertSessionHasNoErrors();
        $resume = $user->resumes()->firstOrFail();
        $payload = $this->payload();
        $payload['experiences'][0]['id'] = $foreign->id;
        $payload['experiences'][0]['resume_id'] = $other->id;
        $payload['experiences'][0]['company'] = 'Updated own company';
        $this->put(route('resumes.update', $resume), $payload)->assertSessionHasNoErrors();
        $this->assertSame('Acme', $foreign->fresh()->company);
        $this->assertDatabaseHas('resume_experiences', ['resume_id' => $resume->id, 'company' => 'Updated own company']);
        $this->put(route('resumes.update', $resume), [
            'title' => 'Developer', 'experiences_present' => '1', 'educations_present' => '1',
        ])->assertSessionHasNoErrors();
        $this->assertSame(0, $resume->experiences()->count());
        $this->assertSame(0, $resume->educations()->count());
        $this->assertNotNull($foreign->fresh());
    }

    public function test_api_can_save_sections_and_omitted_sections_are_preserved(): void
    {
        $user = User::factory()->applicant()->create();
        $this->actingAs($user, 'api')->postJson('/api/resumes', $this->payload())
            ->assertCreated()->assertJsonCount(2, 'data.experiences');
        $resume = $user->resumes()->firstOrFail();
        $this->patchJson('/api/resumes/'.$resume->id, ['title' => 'Updated'])
            ->assertOk()->assertJsonCount(2, 'data.experiences');
        $this->patchJson('/api/resumes/'.$resume->id, ['experiences' => []])
            ->assertOk()->assertJsonCount(0, 'data.experiences');
    }

    public function test_cannot_modify_another_applicants_resume(): void
    {
        $user = User::factory()->applicant()->create();
        $other = Resume::factory()->create();
        $this->actingAs($user, 'api')->put(route('resumes.update', $other), $this->payload())->assertForbidden();
    }

    private function payload(): array
    {
        return [
            'title' => 'Developer', 'skills' => 'PHP, Laravel',
            'experiences' => [
                ['company' => 'Acme', 'position' => 'Developer', 'start_date' => '2020-01-01', 'end_date' => '2022-01-01', 'is_current' => '0'],
                ['company' => 'Current Co', 'position' => 'Lead', 'start_date' => '2022-02-01', 'is_current' => '1'],
            ],
            'educations' => [
                ['institution' => 'University', 'degree' => 'Bachelor', 'start_date' => '2015-09-01', 'end_date' => '2019-06-01'],
            ],
        ];
    }
}
