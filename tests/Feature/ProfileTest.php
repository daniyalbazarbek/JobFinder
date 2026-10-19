<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_or_update_profiles(): void
    {
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
        $this->patch(route('profile.update'), [])->assertRedirect(route('login'));
        $this->put(route('profile.password'), [])->assertRedirect(route('login'));
        $this->patch(route('profile.company'), [])->assertRedirect(route('login'));
    }

    public function test_applicant_profile_has_personal_forms_and_links_but_no_company_form(): void
    {
        $user = User::factory()->applicant()->create();

        $this->actingAs($user, 'api')->get(route('profile.edit'))
            ->assertOk()
            ->assertSee($user->email)
            ->assertSee(route('profile.update'))
            ->assertSee(route('profile.password'))
            ->assertSee(route('applicant.dashboard').'#resumes')
            ->assertSee(route('applicant.dashboard').'#applications')
            ->assertDontSee(route('profile.company'));
    }

    public function test_employer_profile_shows_only_their_company(): void
    {
        $user = User::factory()->employer()->create();
        $company = Company::factory()->for($user)->create(['name' => 'Own company']);
        Company::factory()->create(['name' => 'Other company']);

        $this->actingAs($user, 'api')->get(route('profile.edit'))
            ->assertOk()->assertSee($company->name)
            ->assertSee(route('profile.company'))
            ->assertDontSee('Other company');
    }

    public function test_both_roles_can_update_only_their_personal_details(): void
    {
        $other = User::factory()->create();

        foreach (UserRole::cases() as $role) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user, 'api')->patch(route('profile.update'), [
                'name' => 'Updated name',
                'email' => $role->value.'@example.com',
                'phone' => '+77001234567',
                'avatar_url' => 'https://example.com/avatar.png',
                'id' => $other->id,
                'role' => $role === UserRole::Applicant ? 'employer' : 'applicant',
                'password' => 'injected-password',
            ])->assertRedirect(route('profile.edit'))->assertSessionHasNoErrors();

            $user->refresh();
            $this->assertSame('Updated name', $user->name);
            $this->assertSame($role, $user->role);
            $this->assertNull($user->email_verified_at);
            $this->assertTrue(Hash::check('password', $user->password));
            $this->assertSame('+77001234567', $user->phone);
            $this->assertSame('https://example.com/avatar.png', $user->avatar_url);
        }

        $this->assertSame($other->name, $other->fresh()->name);
    }

    public function test_unchanged_email_preserves_verification_and_optional_fields_can_be_cleared(): void
    {
        $user = User::factory()->create();
        $verifiedAt = $user->email_verified_at;

        $this->actingAs($user, 'api')->patch(route('profile.update'), [
            'name' => $user->name, 'email' => $user->email, 'phone' => '', 'avatar_url' => '',
        ])->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertEquals($verifiedAt, $user->email_verified_at);
        $this->assertNull($user->phone);
        $this->assertNull($user->avatar_url);
    }

    public function test_invalid_personal_data_is_rejected_without_changes(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user, 'api')->from(route('profile.edit'))->patch(route('profile.update'), [
            'name' => '', 'email' => $other->email, 'avatar_url' => 'javascript:alert(1)',
            'phone' => str_repeat('1', 21),
        ])->assertRedirect(route('profile.edit'))->assertSessionHasErrors(['name', 'email', 'avatar_url', 'phone']);

        $this->assertSame($user->email, $user->fresh()->email);
    }

    public function test_both_roles_can_change_password_with_current_password(): void
    {
        foreach (UserRole::cases() as $role) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user, 'api')->put(route('profile.password'), [
                'current_password' => 'password',
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ])->assertRedirect(route('profile.edit'))->assertSessionHasNoErrors();

            $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
        }
    }

    public function test_wrong_current_password_and_invalid_new_password_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'api')->put(route('profile.password'), [
            'current_password' => 'wrong-password',
            'password' => 'short', 'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['current_password', 'password']);

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_password_confirmation_is_required_and_passwords_are_not_flashed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'api')->put(route('profile.password'), [
            'current_password' => 'password', 'password' => 'new-password-123',
        ])->assertSessionHasErrors('password')
            ->assertSessionMissing('_old_input.current_password')
            ->assertSessionMissing('_old_input.password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_employer_can_update_own_company_without_changing_ownership(): void
    {
        $user = User::factory()->employer()->create();
        $own = Company::factory()->for($user)->create();
        $other = Company::factory()->create();

        $this->actingAs($user, 'api')->patch(route('profile.company'), ['company' => [
            'name' => 'Updated company', 'description' => 'New description',
            'website' => 'https://example.com', 'location' => 'Almaty',
            'logo_url' => 'https://example.com/logo.png', 'id' => $other->id,
            'user_id' => $other->user_id,
        ]])->assertRedirect(route('profile.edit'))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('companies', [
            'id' => $own->id, 'user_id' => $user->id, 'name' => 'Updated company',
            'location' => 'Almaty', 'website' => 'https://example.com',
        ]);
        $this->assertSame($other->name, $other->fresh()->name);
    }

    public function test_employer_without_company_can_create_it_from_profile(): void
    {
        $user = User::factory()->employer()->create();

        $this->actingAs($user, 'api')->get(route('profile.edit'))->assertOk();
        $this->patch(route('profile.company'), ['company' => ['name' => 'New company']])
            ->assertRedirect(route('profile.edit'))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('companies', ['user_id' => $user->id, 'name' => 'New company']);
        $this->assertDatabaseCount('companies', 1);
    }

    public function test_applicant_cannot_update_company(): void
    {
        $user = User::factory()->applicant()->create();

        $this->actingAs($user, 'api')->patch(route('profile.company'), ['company' => ['name' => 'Unauthorized']])
            ->assertForbidden();

        $this->assertDatabaseCount('companies', 0);
    }

    public function test_invalid_company_data_is_rejected(): void
    {
        $user = User::factory()->employer()->create();

        $this->actingAs($user, 'api')->patch(route('profile.company'), ['company' => [
            'name' => '', 'website' => 'not-a-url', 'logo_url' => 'javascript:alert(1)',
        ]])->assertSessionHasErrors(['company.name', 'company.website', 'company.logo_url']);

        $this->assertDatabaseCount('companies', 0);
    }

    public function test_profile_is_translated_in_all_supported_languages(): void
    {
        $user = User::factory()->employer()->create();

        foreach (['ru' => 'Мой профиль', 'kk' => 'Менің профилім', 'en' => 'My profile'] as $locale => $title) {
            $this->actingAs($user, 'api')->withHeader('Accept-Language', $locale)
                ->get(route('profile.edit'))->assertOk()->assertSee($title)->assertDontSee('profile.company');
        }
    }
}
