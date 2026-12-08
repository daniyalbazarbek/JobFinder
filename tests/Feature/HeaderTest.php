<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeaderTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_header_shows_primary_navigation_and_auth_actions(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('vacancies.index'), false)
            ->assertSee(route('companies.index'), false)
            ->assertSee(route('employers.index'), false)
            ->assertSee(__('auth.login'))
            ->assertSee(__('auth.register'))
            ->assertDontSee(__('auth.logout'));
    }

    public function test_applicant_header_shows_resume_cta_and_account_menu(): void
    {
        $applicant = User::factory()->applicant()->create();

        $this->actingAs($applicant, 'api')
            ->get(route('applicant.dashboard'))
            ->assertOk()
            ->assertSee(route('resumes.create'), false)
            ->assertSee(route('favorites.index'), false)
            ->assertSee(__('applications.mine'))
            ->assertSee(__('auth.logout'));
    }

    public function test_employer_header_shows_vacancy_cta_and_hides_favorites(): void
    {
        $employer = User::factory()->employer()->create();

        $this->actingAs($employer, 'api')
            ->get(route('employer.dashboard'))
            ->assertOk()
            ->assertSee(route('employer.vacancies.create'), false)
            ->assertSee(__('chat.employer_open'))
            ->assertDontSee(route('favorites.index'), false);
    }

    public function test_language_switcher_contains_all_supported_locales(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('locale.switch', ['locale' => 'ru']), false)
            ->assertSee(route('locale.switch', ['locale' => 'kk']), false)
            ->assertSee(route('locale.switch', ['locale' => 'en']), false);
    }
}
