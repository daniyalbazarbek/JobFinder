<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_sends_a_verification_email(): void
    {
        Notification::fake();
        $this->post('/register', [
            'name' => 'Applicant', 'email' => 'new@example.com', 'password' => 'secret123',
            'password_confirmation' => 'secret123', 'role' => 'applicant', 'terms' => '1',
        ])->assertRedirect();

        $user = User::where('email', 'new@example.com')->firstOrFail();
        $this->assertFalse($user->hasVerifiedEmail());
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_signed_link_works_without_a_jwt_and_can_be_reopened(): void
    {
        $user = User::factory()->unverified()->create();
        $url = $this->verificationUrl($user);
        $this->get($url)->assertRedirect(route('login'));
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->get($url)->assertRedirect(route('login'));
    }

    public function test_invalid_hash_expired_or_tampered_links_are_rejected(): void
    {
        $user = User::factory()->unverified()->create();
        $this->get($this->verificationUrl($user, 'invalid'))->assertForbidden();
        $this->get($this->verificationUrl($user).'&tampered=1')->assertForbidden();
        $expired = URL::temporarySignedRoute('verification.verify', now()->subMinute(), [
            'id' => $user->id, 'hash' => sha1($user->email),
        ]);
        $this->get($expired)->assertForbidden();
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_resend_only_sends_for_unverified_users(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();
        $this->actingAs($user, 'api')->post(route('verification.send'))->assertRedirect();
        Notification::assertSentToTimes($user, VerifyEmail::class, 1);
        $user->markEmailAsVerified();
        $this->post(route('verification.send'))->assertRedirect();
        Notification::assertSentToTimes($user, VerifyEmail::class, 1);
    }

    public function test_changing_email_invalidates_the_old_link_and_sends_a_new_one(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $oldUrl = $this->verificationUrl($user);
        $this->actingAs($user, 'api')->patch(route('profile.update'), [
            'name' => $user->name, 'email' => 'changed@example.com',
        ])->assertSessionHasNoErrors();
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
        Notification::assertSentTo($user, VerifyEmail::class);
        $this->get($oldUrl)->assertForbidden();
    }

    public function test_unverified_user_sees_the_verification_notice_page(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user, 'api')
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertSee($user->email)
            ->assertSee(__('release.verify_notice_heading'));

        $user->markEmailAsVerified();

        $this->actingAs($user, 'api')
            ->get(route('verification.notice'))
            ->assertRedirect(route('dashboard'));
    }

    private function verificationUrl(User $user, ?string $hash = null): string
    {
        return URL::temporarySignedRoute('verification.verify', now()->addHour(), [
            'id' => $user->id, 'hash' => $hash ?? sha1($user->email),
        ]);
    }
}
