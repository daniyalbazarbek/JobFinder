<?php

namespace Tests\Feature;

use App\Models\Resume;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_save_an_academic_profile_in_the_resume(): void
    {
        $applicant = User::factory()->applicant()->create();

        $this->actingAs($applicant, 'api')
            ->post(route('resumes.store'), [
                'title' => 'Data Science Intern',
                'university' => 'Назарбаев Университет',
                'faculty' => 'Школа инженерии',
                'study_program' => 'Computer Science',
                'study_year' => 3,
                'graduation_year' => 2028,
                'gpa' => 3.75,
                'academic_interests' => 'машинное обучение, веб-разработка',
                'languages' => 'Русский, Английский',
                'availability' => '20 часов в неделю',
                'open_to_offers' => '1',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $resume = Resume::query()->where('user_id', $applicant->id)->firstOrFail();

        $this->assertSame('Назарбаев Университет', $resume->university);
        $this->assertSame('Computer Science', $resume->study_program);
        $this->assertSame(3, $resume->study_year);
        $this->assertSame(2028, $resume->graduation_year);
        $this->assertSame(['машинное обучение', 'веб-разработка'], $resume->academic_interests);
        $this->assertSame(['Русский', 'Английский'], $resume->languages);
        $this->assertSame('20 часов в неделю', $resume->availability);
        $this->assertTrue($resume->open_to_offers);
    }

    public function test_academic_profile_is_optional_for_regular_applicants(): void
    {
        $applicant = User::factory()->applicant()->create();

        $this->actingAs($applicant, 'api')
            ->post(route('resumes.store'), ['title' => 'Backend Developer'])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $resume = Resume::query()->where('user_id', $applicant->id)->firstOrFail();

        $this->assertNull($resume->university);
        $this->assertSame([], $resume->academic_interests);
        $this->assertFalse($resume->open_to_offers);
    }

    public function test_academic_profile_values_are_validated(): void
    {
        $applicant = User::factory()->applicant()->create();

        $this->actingAs($applicant, 'api')
            ->post(route('resumes.store'), [
                'title' => 'Student',
                'study_year' => 9,
                'gpa' => 6,
            ])
            ->assertSessionHasErrors(['study_year', 'gpa']);
    }
}
