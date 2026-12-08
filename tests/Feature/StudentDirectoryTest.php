<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Resume;
use App\Models\User;
use App\Models\Vacancy;
use App\Notifications\InvitationReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class StudentDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_open_student_profiles_are_listed(): void
    {
        $employer = User::factory()->employer()->create();
        Company::factory()->for($employer)->create();

        $open = User::factory()->applicant()->create(['name' => 'Open Student']);
        Resume::factory()->for($open)->studentProfile()->create(['open_to_offers' => true, 'is_active' => true]);

        $closed = User::factory()->applicant()->create(['name' => 'Closed Student']);
        Resume::factory()->for($closed)->studentProfile()->create(['open_to_offers' => false, 'is_active' => true]);

        $this->actingAs($employer, 'api')
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('Open Student')
            ->assertDontSee('Closed Student');
    }

    public function test_applicants_cannot_open_the_student_directory(): void
    {
        $applicant = User::factory()->applicant()->create();

        $this->actingAs($applicant, 'api')
            ->get(route('students.index'))
            ->assertForbidden();
    }

    public function test_head_hunter_can_invite_a_student_and_student_is_notified(): void
    {
        Notification::fake();

        [$employer, $vacancy, $resume, $student] = $this->openStudent();

        $this->actingAs($employer, 'api')
            ->post(route('students.invite', $resume), [
                'vacancy_id' => $vacancy->id,
                'message' => 'We would love to invite you.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('invitations', [
            'vacancy_id' => $vacancy->id,
            'student_id' => $student->id,
            'head_hunter_id' => $employer->id,
        ]);

        Notification::assertSentTo($student, InvitationReceived::class);
    }

    public function test_duplicate_invitation_is_not_created_or_notified_twice(): void
    {
        Notification::fake();

        [$employer, $vacancy, $resume, $student] = $this->openStudent();

        $this->actingAs($employer, 'api')
            ->post(route('students.invite', $resume), ['vacancy_id' => $vacancy->id]);

        $this->actingAs($employer, 'api')
            ->post(route('students.invite', $resume), ['vacancy_id' => $vacancy->id]);

        $this->assertDatabaseCount('invitations', 1);
        Notification::assertSentToTimes($student, InvitationReceived::class, 1);
    }

    public function test_head_hunter_cannot_invite_to_another_companys_vacancy(): void
    {
        [$employer, , $resume] = $this->openStudent();
        $foreignVacancy = Vacancy::factory()->create(['is_active' => true]);

        $this->actingAs($employer, 'api')
            ->post(route('students.invite', $resume), ['vacancy_id' => $foreignVacancy->id])
            ->assertForbidden();

        $this->assertDatabaseCount('invitations', 0);
    }

    public function test_student_who_is_not_open_to_offers_cannot_be_invited(): void
    {
        [$employer, $vacancy] = $this->openStudent();
        $student = User::factory()->applicant()->create();
        $resume = Resume::factory()->for($student)->create(['open_to_offers' => false, 'is_active' => true]);

        $this->actingAs($employer, 'api')
            ->post(route('students.invite', $resume), ['vacancy_id' => $vacancy->id])
            ->assertNotFound();
    }

    /**
     * @return array{0: User, 1: Vacancy, 2: Resume, 3: User}
     */
    private function openStudent(): array
    {
        $employer = User::factory()->employer()->create();
        $company = Company::factory()->for($employer)->create();
        $vacancy = Vacancy::factory()->for($company)->internship()->create(['is_active' => true]);
        $student = User::factory()->applicant()->create();
        $resume = Resume::factory()->for($student)->studentProfile()->create(['open_to_offers' => true, 'is_active' => true]);

        return [$employer, $vacancy, $resume, $student];
    }
}
