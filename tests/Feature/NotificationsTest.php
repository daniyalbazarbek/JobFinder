<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Company;
use App\Models\Resume;
use App\Models\User;
use App\Models\Vacancy;
use App\Notifications\ApplicationStatusChanged;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_the_notification_center(): void
    {
        $this->get(route('notifications.index'))->assertRedirect(route('login'));
    }

    public function test_status_change_creates_an_in_app_notification_and_renders_it(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();

        $this->actingAs($employer, 'api')
            ->patch(route('employer.applications.status', $application), [
                'status' => ApplicationStatus::Accepted->value,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $applicant->id,
            'notifiable_type' => $applicant->getMorphClass(),
        ]);

        $this->actingAs($applicant, 'api')
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('data-notification-id', false)
            ->assertSee($application->vacancy->title)
            ->assertSee(ApplicationStatus::Accepted->label());
    }

    public function test_setting_the_same_status_does_not_create_a_duplicate_notification(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer(ApplicationStatus::Pending);

        $this->actingAs($employer, 'api')
            ->patch(route('employer.applications.status', $application), [
                'status' => ApplicationStatus::Pending->value,
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_notification_can_be_marked_as_read(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();

        $this->actingAs($employer, 'api')
            ->patch(route('employer.applications.status', $application), [
                'status' => ApplicationStatus::Rejected->value,
            ]);

        $notificationId = $applicant->notifications()->firstOrFail()->id;

        $this->actingAs($applicant, 'api')
            ->patch(route('notifications.read', $notificationId))
            ->assertRedirect()
            ->assertSessionHas('success', trans('notifications.marked_read'));

        $this->assertDatabaseMissing('notifications', [
            'id' => $notificationId,
            'read_at' => null,
        ]);
    }

    public function test_all_notifications_can_be_marked_as_read(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();

        $this->actingAs($employer, 'api')
            ->patch(route('employer.applications.status', $application), [
                'status' => ApplicationStatus::Reviewed->value,
            ]);

        $this->actingAs($applicant, 'api')
            ->post(route('notifications.read-all'))
            ->assertRedirect()
            ->assertSessionHas('success', trans('notifications.marked_all_read'));

        $this->assertSame(0, $applicant->unreadNotifications()->count());
    }

    public function test_another_users_notification_cannot_be_marked_as_read(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();
        $other = User::factory()->applicant()->create();

        $this->actingAs($employer, 'api')
            ->patch(route('employer.applications.status', $application), [
                'status' => ApplicationStatus::Reviewed->value,
            ]);

        $notificationId = $applicant->notifications()->firstOrFail()->id;

        $this->actingAs($other, 'api')
            ->patch(route('notifications.read', $notificationId))
            ->assertNotFound();
    }

    public function test_notifications_can_be_filtered_by_unread_status(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();

        $this->actingAs($employer, 'api')
            ->patch(route('employer.applications.status', $application), [
                'status' => ApplicationStatus::Reviewed->value,
            ]);

        $this->actingAs($employer, 'api')
            ->patch(route('employer.applications.status', $application), [
                'status' => ApplicationStatus::Accepted->value,
            ]);

        $first = $applicant->notifications()->oldest()->firstOrFail();
        $applicant->notifications()->whereKey($first->id)->update(['read_at' => now()]);

        $response = $this->actingAs($applicant, 'api')
            ->get(route('notifications.index', ['filter' => 'unread']))
            ->assertOk();

        $this->assertSame(1, substr_count($response->getContent(), 'data-notification-id'));
    }

    public function test_recent_notifications_endpoint_returns_unread_count_and_items(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();

        $this->actingAs($employer, 'api')
            ->patch(route('employer.applications.status', $application), [
                'status' => ApplicationStatus::Accepted->value,
            ]);

        $this->actingAs($applicant, 'api')
            ->getJson(route('notifications.recent'))
            ->assertOk()
            ->assertJsonPath('unread_count', 1)
            ->assertJsonPath('notifications.0.kind', 'application_status')
            ->assertJsonPath('notifications.0.read', false);
    }

    public function test_unread_count_endpoint_returns_the_number(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();

        $this->actingAs($employer, 'api')
            ->patch(route('employer.applications.status', $application), [
                'status' => ApplicationStatus::Accepted->value,
            ]);

        $this->actingAs($applicant, 'api')
            ->getJson(route('notifications.unread-count'))
            ->assertOk()
            ->assertJsonPath('count', 1);
    }

    public function test_opening_a_notification_marks_it_read_and_redirects_to_its_url(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();

        $this->actingAs($employer, 'api')
            ->patch(route('employer.applications.status', $application), [
                'status' => ApplicationStatus::Accepted->value,
            ]);

        $notification = $applicant->notifications()->firstOrFail();

        $this->actingAs($applicant, 'api')
            ->get(route('notifications.open', $notification->id))
            ->assertRedirect(route('applicant.dashboard').'#applications');

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_employer_can_manage_email_notification_preferences(): void
    {
        $employer = User::factory()->employer()->create(['email_notifications_enabled' => true]);

        $this->actingAs($employer, 'api')
            ->patch(route('profile.notifications'), ['email_notifications_enabled' => '0'])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasNoErrors();

        $this->assertFalse($employer->fresh()->email_notifications_enabled);
    }

    public function test_unread_badge_is_rendered_in_the_layout(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();

        $this->actingAs($employer, 'api')
            ->patch(route('employer.applications.status', $application), [
                'status' => ApplicationStatus::Accepted->value,
            ]);

        $this->actingAs($applicant, 'api')
            ->get(route('applicant.dashboard'))
            ->assertOk()
            ->assertSee('data-unread-count', false);
    }

    public function test_email_notification_is_sent_when_the_preference_is_enabled(): void
    {
        Notification::fake();

        [$employer, $applicant, $application] = $this->applicationForEmployer();

        $this->actingAs($employer, 'api')
            ->patch(route('employer.applications.status', $application), [
                'status' => ApplicationStatus::Accepted->value,
            ]);

        Notification::assertSentTo(
            $applicant,
            ApplicationStatusChanged::class,
            fn (ApplicationStatusChanged $notification, array $channels): bool => in_array('database', $channels, true)
                && in_array('mail', $channels, true),
        );
    }

    public function test_email_notification_is_not_sent_when_the_preference_is_disabled(): void
    {
        Notification::fake();

        $applicant = User::factory()->applicant()->create([
            'email_notifications_enabled' => false,
        ]);
        [$employer, , $application] = $this->applicationForEmployer(applicant: $applicant);

        $this->actingAs($employer, 'api')
            ->patch(route('employer.applications.status', $application), [
                'status' => ApplicationStatus::Accepted->value,
            ]);

        Notification::assertSentTo(
            $applicant,
            ApplicationStatusChanged::class,
            fn (ApplicationStatusChanged $notification, array $channels): bool => $channels === ['database'],
        );
    }

    public function test_applicant_can_manage_email_notification_preferences(): void
    {
        $applicant = User::factory()->applicant()->create([
            'email_notifications_enabled' => true,
        ]);

        $this->actingAs($applicant, 'api')
            ->patch(route('profile.notifications'), ['email_notifications_enabled' => '0'])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasNoErrors();

        $this->assertFalse($applicant->fresh()->email_notifications_enabled);

        $this->actingAs($applicant, 'api')
            ->patch(route('profile.notifications'), ['email_notifications_enabled' => '1'])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasNoErrors();

        $this->assertTrue($applicant->fresh()->email_notifications_enabled);
    }

    /**
     * @return array{0: User, 1: User, 2: Application}
     */
    private function applicationForEmployer(
        ApplicationStatus $status = ApplicationStatus::Pending,
        ?User $applicant = null,
    ): array {
        $employer = User::factory()->employer()->create();
        $company = Company::factory()->for($employer)->create();
        $vacancy = Vacancy::factory()->for($company)->create(['is_active' => true]);
        $applicant ??= User::factory()->applicant()->create();
        $resume = Resume::factory()->for($applicant)->create();

        $application = Application::factory()->create([
            'vacancy_id' => $vacancy->id,
            'user_id' => $applicant->id,
            'resume_id' => $resume->id,
            'status' => $status,
        ]);

        return [$employer, $applicant, $application];
    }
}
