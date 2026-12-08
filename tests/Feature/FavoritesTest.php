<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoritesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_favorites(): void
    {
        $this->get(route('favorites.index'))->assertRedirect(route('login'));
        $this->get(route('favorites.saved'))->assertRedirect(route('login'));
    }

    public function test_applicant_can_toggle_a_vacancy_in_and_out_of_favorites(): void
    {
        $user = User::factory()->applicant()->create();
        $vacancy = Vacancy::factory()->create(['is_active' => true, 'title' => 'Saved Laravel Role']);

        $this->actingAs($user, 'api')
            ->post(route('favorites.toggle', $vacancy))
            ->assertRedirect();

        $this->assertDatabaseHas('favorites', [
            'user_id' => $user->id,
            'vacancy_id' => $vacancy->id,
        ]);

        $this->actingAs($user, 'api')
            ->get(route('favorites.index'))
            ->assertOk()
            ->assertSee('Saved Laravel Role');

        $this->actingAs($user, 'api')
            ->post(route('favorites.toggle', $vacancy))
            ->assertRedirect();

        $this->assertDatabaseMissing('favorites', [
            'user_id' => $user->id,
            'vacancy_id' => $vacancy->id,
        ]);
    }

    public function test_saved_route_renders_the_favorites_page(): void
    {
        $user = User::factory()->applicant()->create();
        $vacancy = Vacancy::factory()->create(['is_active' => true, 'title' => 'Alias Saved Role']);

        $this->actingAs($user, 'api')->post(route('favorites.toggle', $vacancy));

        $this->actingAs($user, 'api')
            ->get(route('favorites.saved'))
            ->assertOk()
            ->assertSee('Alias Saved Role');
    }

    public function test_employers_cannot_use_favorites(): void
    {
        $employer = User::factory()->employer()->create();
        $vacancy = Vacancy::factory()->create(['is_active' => true]);

        $this->actingAs($employer, 'api')
            ->post(route('favorites.toggle', $vacancy))
            ->assertForbidden();

        $this->actingAs($employer, 'api')
            ->get(route('favorites.index'))
            ->assertForbidden();
    }

    public function test_favorites_page_only_shows_the_current_users_vacancies(): void
    {
        $user = User::factory()->applicant()->create();
        $other = User::factory()->applicant()->create();
        $own = Vacancy::factory()->create(['is_active' => true, 'title' => 'Own Favourite']);
        $foreign = Vacancy::factory()->create(['is_active' => true, 'title' => 'Foreign Favourite']);

        $this->actingAs($user, 'api')->post(route('favorites.toggle', $own));
        $this->actingAs($other, 'api')->post(route('favorites.toggle', $foreign));

        $this->actingAs($user, 'api')
            ->get(route('favorites.index'))
            ->assertOk()
            ->assertSee('Own Favourite')
            ->assertDontSee('Foreign Favourite');
    }
}
