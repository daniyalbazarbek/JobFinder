<?php

namespace App\Notifications;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewChatMessage extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Conversation $conversation,
        public Message $message,
        public User $sender,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if ($notifiable->email_notifications_enabled ?? true) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        $vacancy = $this->conversation->application?->vacancy;

        return [
            'kind' => 'chat_message',
            'title' => trans('notifications.new_message.title'),
            'conversation_id' => $this->conversation->id,
            'application_id' => $this->conversation->application_id,
            'sender_id' => $this->sender->id,
            'sender_name' => $this->sender->name,
            'vacancy_id' => $vacancy?->id,
            'vacancy_title' => $vacancy?->title,
            'company_name' => $vacancy?->company?->name,
            'message' => trans('notifications.new_message.database_message', [
                'name' => $this->sender->name,
                'vacancy' => $vacancy?->title ?? trans('notifications.application_status.unknown_vacancy'),
            ]),
            'preview' => Str::limit($this->message->body, 120),
            'action_label' => trans('notifications.new_message.mail_action'),
            'url' => route('conversations.show', $this->conversation),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $vacancy = $this->conversation->application?->vacancy;
        $vacancyTitle = $vacancy?->title ?? trans('notifications.application_status.unknown_vacancy');

        return (new MailMessage)
            ->subject(trans('notifications.new_message.mail_subject', [
                'name' => $this->sender->name,
                'vacancy' => $vacancyTitle,
            ]))
            ->greeting(trans('notifications.new_message.mail_greeting', ['name' => $notifiable->name]))
            ->line(trans('notifications.new_message.mail_line', [
                'name' => $this->sender->name,
                'vacancy' => $vacancyTitle,
            ]))
            ->line(Str::limit($this->message->body, 300))
            ->action(
                trans('notifications.new_message.mail_action'),
                route('conversations.show', $this->conversation),
            )
            ->line(trans('notifications.new_message.mail_footer'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
