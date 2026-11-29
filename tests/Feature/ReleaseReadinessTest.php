<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Company;
use App\Models\Resume;
use App\Models\User;
use App\Models\Vacancy;
use Database\Seeders\DemoCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReleaseReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_a_vacancy_with_applications_is_blocked_in_both_transports(): void
    {
        $application = Application::factory()->create();
        $vacancy = $application->vacancy;
        $this->actingAs($vacancy->company->user, 'api')
            ->delete(route('employer.vacancies.destroy', $vacancy))->assertSessionHas('error');
        $this->deleteJson('/api/vacancies/'.$vacancy->id)->assertStatus(409);
        $this->assertNotSoftDeleted($vacancy);
        $this->assertDatabaseHas('applications', ['id' => $application->id]);
    }

    public function test_vacancy_without_applications_can_be_deleted(): void
    {
        $vacancy = Vacancy::factory()->create();
        $this->actingAs($vacancy->company->user, 'api')->delete(route('employer.vacancies.destroy', $vacancy))->assertSessionHas('success');
        $this->assertSoftDeleted($vacancy);
    }

    public function test_archive_preserves_applicant_access_but_disables_applications(): void
    {
        $application = Application::factory()->create();
        $vacancy = $application->vacancy;
        $this->actingAs($vacancy->company->user, 'api')->patch(route('employer.vacancies.archive', $vacancy))->assertRedirect();
        $this->assertFalse($vacancy->fresh()->is_active);
        $this->actingAs($application->user, 'api')->get(route('vacancies.show', $vacancy))
            ->assertOk()->assertSee(__('release.closed'))->assertDontSee('data-open-apply-modal', false);
        $this->post(route('applications.store', $vacancy))->assertNotFound();
        $this->actingAs(User::factory()->create(), 'api')->patch(route('employer.vacancies.activate', $vacancy))->assertForbidden();
        $this->actingAs($vacancy->company->user, 'api')->patch(route('employer.vacancies.activate', $vacancy))->assertRedirect();
        $this->assertTrue($vacancy->fresh()->is_active);
    }

    public function test_public_company_page_only_lists_active_own_vacancies(): void
    {
        $company = Company::factory()->create();
        Vacancy::factory()->for($company)->create(['title' => 'Visible position', 'is_active' => true]);
        Vacancy::factory()->for($company)->create(['title' => 'Archived position', 'is_active' => false]);
        Vacancy::factory()->create(['title' => 'Other company position', 'is_active' => true]);
        $this->get(route('companies.show', $company))->assertOk()->assertSee($company->name)
            ->assertSee('Visible position')->assertDontSee('Archived position')->assertDontSee('Other company position');
        $this->actingAs($company->user, 'api')->get(route('employer.dashboard'))->assertOk()
            ->assertSee(route('profile.edit').'#company', false)->assertDontSee(__('messages.editing_soon'));
    }

    public function test_slug_urls_are_unique_stable_and_legacy_links_redirect(): void
    {
        $a = Vacancy::factory()->create(['title' => 'Software Engineer', 'is_active' => true]);
        $b = Vacancy::factory()->create(['title' => 'Software Engineer', 'is_active' => true]);
        $this->assertNotSame($a->slug, $b->slug);
        $this->get('/vacancies/'.$a->id)->assertStatus(301)->assertRedirect(route('vacancies.show', $a));
        $this->get(route('vacancies.show', $a))->assertOk()->assertSee('name="description"', false);
        $oldSlug = $a->slug;
        $a->update(['title' => 'Renamed']);
        $this->assertSame($oldSlug, $a->fresh()->slug);
        $this->getJson('/api/vacancies/'.$a->id)->assertOk();
    }

    public function test_homepage_uses_database_content_and_real_statistics(): void
    {
        $vacancy = Vacancy::factory()->create(['title' => 'Real homepage vacancy', 'is_active' => true]);
        $this->get('/')->assertOk()->assertSee($vacancy->title)->assertSee(route('vacancies.show', $vacancy), false)
            ->assertDontSee('1 200+')->assertDontSee('8 000+')->assertDontSee('href="#"', false)
            ->assertViewHas('platformStats', fn ($stats) => $stats['vacancies'] === 1 && $stats['companies'] === 1);
        $this->get('/help')->assertOk();
        $this->get('/contacts')->assertOk();
        $this->get('/employers')->assertOk()->assertDontSee('Скоро на платформе');
    }

    public function test_cleanup_is_preview_first_and_does_not_delete_applications(): void
    {
        $application = Application::factory()->create();
        $application->vacancy->update(['title' => 'Апр', 'is_active' => true]);
        $this->artisan('demo:cleanup')->assertSuccessful();
        $this->assertTrue($application->vacancy->fresh()->is_active);
        $this->artisan('demo:cleanup', ['--apply' => true])->assertSuccessful();
        $this->assertFalse($application->vacancy->fresh()->is_active);
        $this->assertDatabaseHas('applications', ['id' => $application->id]);
    }

    public function test_demo_catalog_is_idempotent_and_supports_top_five_matching(): void
    {
        $this->seed(DemoCatalogSeeder::class);
        $this->seed(DemoCatalogSeeder::class);
        $this->assertDatabaseCount('vacancies', 8);
        $user = User::factory()->applicant()->create();
        Resume::factory()->for($user)->create(['skills' => ['PHP', 'Laravel', 'MySQL', 'Docker', 'React']]);
        $this->actingAs($user, 'api')->get(route('applicant.dashboard'))->assertOk()
            ->assertViewHas('recommendations', fn ($matches) => $matches->count() === 5);
    }
}
