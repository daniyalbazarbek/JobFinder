<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Resume;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecommendationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_skill_based_recommendations_with_match_scores(): void
    {
        $user = User::factory()->applicant()->create();
        Resume::factory()->for($user)->create([
            'title' => 'Backend Developer',
            'skills' => ['PHP', 'Laravel', 'MySQL', 'Docker', 'React'],
            'city' => 'Алматы',
        ]);

        $company = Company::factory()->create();
        $matching = Vacancy::factory()->for($company)->create([
            'title' => 'Laravel Backend Developer',
            'description' => 'PHP, Laravel, MySQL and Docker.',
            'location' => 'Алматы',
            'is_active' => true,
        ]);
        $unrelated = Vacancy::factory()->for($company)->create([
            'title' => 'Апр',
            'description' => 'Тестовые данные без технологий.',
            'location' => 'Алматы',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user, 'api')->get(route('applicant.dashboard'));

        $response
            ->assertOk()
            ->assertSee($matching->title)
            ->assertDontSee($unrelated->title)
            ->assertSee('data-match-score', false)
            ->assertSee('match-score', false)
            ->assertSee('%');

        $recommendations = $response->viewData('recommendations');

        $this->assertCount(1, $recommendations);
        $this->assertSame($matching->id, $recommendations->first()->vacancy->id);
        $this->assertGreaterThan(0, $recommendations->first()->score);
        $this->assertSame(['PHP', 'Laravel', 'MySQL', 'Docker'], $recommendations->first()->matchedSkills);
    }

    public function test_dashboard_limits_recommendations_to_five(): void
    {
        $user = User::factory()->applicant()->create();
        Resume::factory()->for($user)->create([
            'skills' => ['PHP'],
            'city' => 'Алматы',
        ]);

        $company = Company::factory()->create();

        foreach (range(1, 7) as $index) {
            Vacancy::factory()->for($company)->create([
                'title' => "PHP Developer {$index}",
                'description' => 'PHP development.',
                'is_active' => true,
            ]);
        }

        $response = $this->actingAs($user, 'api')->get(route('applicant.dashboard'));

        $response->assertOk();
        $this->assertCount(5, $response->viewData('recommendations'));
    }

    public function test_recommendations_page_shows_all_matches_and_is_linked_from_the_dashboard(): void
    {
        $user = User::factory()->applicant()->create();
        Resume::factory()->for($user)->create([
            'skills' => ['PHP', 'React'],
            'city' => 'Алматы',
        ]);

        $company = Company::factory()->create();

        $first = Vacancy::factory()->for($company)->create([
            'title' => 'PHP Developer',
            'description' => 'PHP and Laravel.',
            'is_active' => true,
        ]);
        $second = Vacancy::factory()->for($company)->create([
            'title' => 'React Developer',
            'description' => 'React and TypeScript.',
            'is_active' => true,
        ]);

        $this->actingAs($user, 'api')
            ->get(route('applicant.dashboard'))
            ->assertOk()
            ->assertSee(route('vacancies.recommended'), false);

        $this->actingAs($user, 'api')
            ->get(route('vacancies.recommended'))
            ->assertOk()
            ->assertSee($first->title)
            ->assertSee($second->title)
            ->assertSee('data-match-score', false)
            ->assertSee('%');
    }

    public function test_resume_without_skills_gets_a_prompt_to_add_them(): void
    {
        $user = User::factory()->applicant()->create();
        Resume::factory()->for($user)->create(['skills' => []]);

        $response = $this->actingAs($user, 'api')->get(route('applicant.dashboard'));

        $response
            ->assertOk()
            ->assertSee(__('recommendations.no_skills'))
            ->assertSee(route('resumes.edit', $user->resumes()->first()), false);

        $this->assertCount(0, $response->viewData('recommendations'));
    }

    public function test_applicant_without_resume_is_prompted_to_create_one(): void
    {
        $user = User::factory()->applicant()->create();

        $this->actingAs($user, 'api')
            ->get(route('applicant.dashboard'))
            ->assertOk()
            ->assertSee(__('recommendations.no_resume'))
            ->assertSee(route('resumes.create'), false);
    }

    public function test_employers_cannot_open_the_recommendations_page(): void
    {
        $employer = User::factory()->employer()->create();

        $this->actingAs($employer, 'api')
            ->get(route('vacancies.recommended'))
            ->assertForbidden();
    }
}
