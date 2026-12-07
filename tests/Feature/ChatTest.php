<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Company;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Resume;
use App\Models\User;
use App\Models\Vacancy;
use App\Notifications\NewChatMessage;
use App\Services\ConversationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_messages(): void
    {
        $this->get(route('conversations.index'))->assertRedirect(route('login'));
    }

    public function test_starting_a_chat_creates_one_conversation_per_application(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();

        $this->actingAs($applicant, 'api')
            ->get(route('conversations.start', $application))
            ->assertRedirect();

        $conversation = Conversation::query()->firstOrFail();

        $this->assertSame($application->id, $conversation->application_id);
        $this->assertSame($applicant->id, $conversation->applicant_id);
        $this->assertSame($employer->id, $conversation->employer_id);

        $this->actingAs($employer, 'api')
            ->get(route('conversations.start', $application))
            ->assertRedirect(route('conversations.show', $conversation));

        $this->assertDatabaseCount('conversations', 1);
    }

    public function test_unrelated_users_cannot_start_a_chat(): void
    {
        [, , $application] = $this->applicationForEmployer();
        $stranger = User::factory()->applicant()->create();

        $this->actingAs($stranger, 'api')
            ->get(route('conversations.start', $application))
            ->assertForbidden();
    }

    public function test_applicant_sees_only_their_conversations(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();
        $conversation = $this->conversationFor($application);
        Message::factory()->for($conversation)->create([
            'sender_id' => $employer->id,
            'body' => 'Your own conversation preview',
        ]);

        [$otherEmployer, $otherApplicant, $otherApplication] = $this->applicationForEmployer();
        $otherConversation = $this->conversationFor($otherApplication);
        Message::factory()->for($otherConversation)->create([
            'sender_id' => $otherEmployer->id,
            'body' => 'A foreign conversation preview',
        ]);

        $this->actingAs($applicant, 'api')
            ->get(route('conversations.index'))
            ->assertOk()
            ->assertSee('Your own conversation preview')
            ->assertDontSee('A foreign conversation preview')
            ->assertDontSee($otherApplicant->name);
    }

    public function test_employer_sees_only_conversations_for_their_company(): void
    {
        [$employer, , $application] = $this->applicationForEmployer();
        $conversation = $this->conversationFor($application);
        Message::factory()->for($conversation)->create([
            'sender_id' => $employer->id,
            'body' => 'Message for the right employer',
        ]);

        [$otherEmployer, , $otherApplication] = $this->applicationForEmployer();
        $otherConversation = $this->conversationFor($otherApplication);
        Message::factory()->for($otherConversation)->create([
            'sender_id' => $otherEmployer->id,
            'body' => 'Message for another employer',
        ]);

        $this->actingAs($employer, 'api')
            ->get(route('conversations.index'))
            ->assertOk()
            ->assertSee('Message for the right employer')
            ->assertDontSee('Message for another employer');
    }

    public function test_a_user_cannot_view_a_foreign_conversation(): void
    {
        [, , $application] = $this->applicationForEmployer();
        $conversation = $this->conversationFor($application);
        $stranger = User::factory()->applicant()->create();

        $this->actingAs($stranger, 'api')
            ->get(route('conversations.show', $conversation))
            ->assertForbidden();
    }

    public function test_a_participant_can_send_a_message_and_the_counterpart_is_notified(): void
    {
        Notification::fake();

        [$employer, $applicant, $application] = $this->applicationForEmployer();
        $conversation = $this->conversationFor($application);

        $this->actingAs($applicant, 'api')
            ->post(route('conversations.store', $conversation), ['body' => 'Hello, I am interested in this role.'])
            ->assertRedirect();

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'sender_id' => $applicant->id,
            'body' => 'Hello, I am interested in this role.',
        ]);

        $this->assertNotNull($conversation->fresh()->last_message_at);

        Notification::assertSentTo($employer, NewChatMessage::class);
        Notification::assertNotSentTo($applicant, NewChatMessage::class);
    }

    public function test_message_body_is_validated(): void
    {
        [, $applicant, $application] = $this->applicationForEmployer();
        $conversation = $this->conversationFor($application);

        $this->actingAs($applicant, 'api')
            ->post(route('conversations.store', $conversation), ['body' => '   '])
            ->assertSessionHasErrors('body');

        $this->actingAs($applicant, 'api')
            ->post(route('conversations.store', $conversation), ['body' => str_repeat('a', 2001)])
            ->assertSessionHasErrors('body');

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_opening_a_conversation_marks_incoming_messages_as_read(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();
        $conversation = $this->conversationFor($application);
        $message = Message::factory()->for($conversation)->create([
            'sender_id' => $employer->id,
            'body' => 'Please reply when you can.',
        ]);

        $service = app(ConversationService::class);

        $this->assertSame(1, $service->unreadCountFor($applicant));

        $this->actingAs($applicant, 'api')
            ->get(route('conversations.show', $conversation))
            ->assertOk()
            ->assertSee('Please reply when you can.');

        $this->assertNotNull($message->fresh()->read_at);
        $this->assertSame(0, $service->unreadCountFor($applicant));
    }

    public function test_inbox_shows_the_last_message_preview_and_unread_badge(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();
        $conversation = $this->conversationFor($application);
        Message::factory()->for($conversation)->create([
            'sender_id' => $employer->id,
            'body' => 'A unique inbox preview message',
        ]);

        $this->actingAs($applicant, 'api')
            ->get(route('conversations.index'))
            ->assertOk()
            ->assertSee('A unique inbox preview message')
            ->assertSee($employer->name);
    }

    public function test_email_notification_is_sent_when_the_preference_is_enabled(): void
    {
        Notification::fake();

        [$employer, $applicant, $application] = $this->applicationForEmployer();
        $conversation = $this->conversationFor($application);

        $this->actingAs($applicant, 'api')
            ->post(route('conversations.store', $conversation), ['body' => 'Hello!']);

        Notification::assertSentTo(
            $employer,
            NewChatMessage::class,
            fn (NewChatMessage $notification, array $channels): bool => in_array('database', $channels, true)
                && in_array('mail', $channels, true),
        );
    }

    public function test_email_notification_is_not_sent_when_the_preference_is_disabled(): void
    {
        Notification::fake();

        $employer = User::factory()->employer()->create(['email_notifications_enabled' => false]);
        [, $applicant, $application] = $this->applicationForEmployer(employer: $employer);
        $conversation = $this->conversationFor($application);

        $this->actingAs($applicant, 'api')
            ->post(route('conversations.store', $conversation), ['body' => 'Hello!']);

        Notification::assertSentTo(
            $employer,
            NewChatMessage::class,
            fn (NewChatMessage $notification, array $channels): bool => $channels === ['database'],
        );
    }

    public function test_a_conversation_about_a_deleted_vacancy_still_opens(): void
    {
        [, $applicant, $application, , $vacancy] = $this->applicationForEmployer();
        $conversation = $this->conversationFor($application);

        $vacancy->delete();

        $this->actingAs($applicant, 'api')
            ->get(route('conversations.show', $conversation))
            ->assertOk()
            ->assertSee($vacancy->title)
            ->assertSee(__('chat.vacancy_deleted'));
    }

    public function test_messages_can_be_sent_and_polled_as_json(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();
        $conversation = $this->conversationFor($application);

        $this->actingAs($applicant, 'api')
            ->postJson(route('conversations.store', $conversation), ['body' => 'JSON message'])
            ->assertOk()
            ->assertJsonPath('message.body', 'JSON message');

        $this->actingAs($employer, 'api')
            ->getJson(route('conversations.feed', $conversation).'?after=0')
            ->assertOk()
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.body', 'JSON message');
    }

    public function test_new_message_notification_is_rendered_in_the_notification_center(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();
        $conversation = $this->conversationFor($application);

        $this->actingAs($applicant, 'api')
            ->post(route('conversations.store', $conversation), ['body' => 'Rendered notification body']);

        $this->actingAs($employer, 'api')
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Rendered notification body')
            ->assertSee(__('notifications.new_message.mail_action'));
    }

    public function test_vacancy_page_offers_a_chat_link_to_an_applicant_who_applied(): void
    {
        [, $applicant, $application, , $vacancy] = $this->applicationForEmployer();
        $this->conversationFor($application);

        $this->actingAs($applicant, 'api')
            ->get(route('vacancies.show', $vacancy))
            ->assertOk()
            ->assertSee(route('conversations.start', $application), false)
            ->assertSee(__('chat.with_employer'));
    }

    public function test_vacancy_page_links_the_owner_employer_to_applications(): void
    {
        [$employer, , , , $vacancy] = $this->applicationForEmployer();

        $this->actingAs($employer, 'api')
            ->get(route('vacancies.show', $vacancy))
            ->assertOk()
            ->assertSee(route('employer.applications.index'), false)
            ->assertSee(__('chat.employer_open'));
    }

    public function test_a_user_cannot_send_a_message_to_a_foreign_conversation(): void
    {
        [, , $application] = $this->applicationForEmployer();
        $conversation = $this->conversationFor($application);
        $stranger = User::factory()->applicant()->create();

        $this->actingAs($stranger, 'api')
            ->post(route('conversations.store', $conversation), ['body' => 'Intrusion'])
            ->assertForbidden();

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_unread_count_endpoint_reflects_read_state(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();
        $conversation = $this->conversationFor($application);

        Message::factory()->for($conversation)->create([
            'sender_id' => $employer->id,
            'body' => 'Unread message',
        ]);

        $this->actingAs($applicant, 'api')
            ->getJson(route('conversations.unread-count'))
            ->assertOk()
            ->assertJsonPath('count', 1);

        $this->actingAs($applicant, 'api')
            ->get(route('conversations.show', $conversation))
            ->assertOk();

        $this->actingAs($applicant, 'api')
            ->getJson(route('conversations.unread-count'))
            ->assertOk()
            ->assertJsonPath('count', 0);
    }

    public function test_older_messages_can_be_loaded_in_pages(): void
    {
        [$employer, $applicant, $application] = $this->applicationForEmployer();
        $conversation = $this->conversationFor($application);

        Message::factory()->for($conversation)->create([
            'sender_id' => $employer->id,
            'body' => 'Very old message',
        ]);

        Message::factory()->count(59)->for($conversation)->create([
            'sender_id' => $employer->id,
        ]);

        $firstLoaded = $conversation->messages()->orderByDesc('id')->skip(49)->firstOrFail();

        $this->actingAs($applicant, 'api')
            ->get(route('conversations.show', $conversation))
            ->assertOk()
            ->assertDontSee('Very old message')
            ->assertSee(__('chat.load_older'));

        $this->actingAs($applicant, 'api')
            ->getJson(route('conversations.history', $conversation).'?before='.$firstLoaded->id)
            ->assertOk()
            ->assertJsonCount(10, 'messages')
            ->assertJsonPath('messages.0.body', 'Very old message')
            ->assertJsonPath('has_more', false);
    }

    /**
     * @return array{0: User, 1: User, 2: Application, 3: Company, 4: Vacancy}
     */
    private function applicationForEmployer(?User $employer = null, ?User $applicant = null): array
    {
        $employer ??= User::factory()->employer()->create();
        $company = Company::factory()->for($employer)->create();
        $vacancy = Vacancy::factory()->for($company)->create(['is_active' => true]);
        $applicant ??= User::factory()->applicant()->create();
        $resume = Resume::factory()->for($applicant)->create();

        $application = Application::factory()->create([
            'vacancy_id' => $vacancy->id,
            'user_id' => $applicant->id,
            'resume_id' => $resume->id,
        ]);

        return [$employer, $applicant, $application, $company, $vacancy];
    }

    private function conversationFor(Application $application): Conversation
    {
        $application->loadMissing(['user', 'vacancy.company']);

        return Conversation::factory()->create([
            'application_id' => $application->id,
            'applicant_id' => $application->user_id,
            'employer_id' => $application->vacancy->company->user_id,
        ]);
    }
}
