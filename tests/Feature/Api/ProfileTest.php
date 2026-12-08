<?php

namespace Tests\Feature\Api;

use App\Enums\UserRole;
use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_profile_update_preserves_role_and_resets_email_verification(): void
    {
        $user = User::factory()->applicant()->create();

        $this->actingAs($user, 'api')->patchJson('/api/auth/profile', [
            'name' => 'API name', 'email' => 'updated@example.com', 'role' => 'employer',
        ])->assertOk()->assertJsonPath('data.name', 'API name')->assertJsonPath('data.role', 'applicant');

        $this->assertSame(UserRole::Applicant, $user->fresh()->role);
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_api_password_change_requires_current_password_and_confirmation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'api')->patchJson('/api/auth/profile', [
            'password' => 'new-password-123',
        ])->assertUnprocessable()->assertJsonValidationErrors(['current_password', 'password']);

        $this->assertTrue(Hash::check('password', $user->fresh()->password));

        $this->patchJson('/api/auth/profile', [
            'current_password' => 'password', 'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertOk();

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
    }

    public function test_api_company_update_cannot_transfer_ownership_or_change_another_company(): void
    {
        $user = User::factory()->employer()->create();
        $own = Company::factory()->for($user)->create();
        $other = Company::factory()->create();

        $this->actingAs($user, 'api')->patchJson(route('api.companies.update', $own), [
            'name' => 'Updated', 'user_id' => $other->user_id,
        ])->assertOk();

        $this->assertSame($user->id, $own->fresh()->user_id);

        $this->patchJson(route('api.companies.update', $other), ['name' => 'Not allowed'])
            ->assertForbidden();
        $this->assertSame($other->name, $other->fresh()->name);
    }
}
