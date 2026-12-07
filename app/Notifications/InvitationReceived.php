<?php

namespace App\Notifications;

use App\Models\Invitation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvitationReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Invitation $invitation) {}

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
        $vacancy = $this->invitation->vacancy;
        $company = $vacancy?->company;
        $headHunter = $this->invitation->headHunter;

        return [
            'kind' => 'invitation',
            'title' => trans('notifications.internship_invitation.title'),
            'invitation_id' => $this->invitation->id,
            'vacancy_id' => $vacancy?->id,
            'vacancy_title' => $vacancy?->title,
            'company_name' => $company?->name,
            'head_hunter_name' => $headHunter?->name,
            'message' => trans('notifications.internship_invitation.database_message', [
                'name' => $headHunter?->name ?? trans('notifications.internship_invitation.recruiter'),
                'vacancy' => $vacancy?->title ?? trans('notifications.application_status.unknown_vacancy'),
            ]),
            'preview' => $this->invitation->message,
            'action_label' => trans('notifications.internship_invitation.mail_action'),
            'url' => $vacancy ? route('vacancies.show', $vacancy) : route('vacancies.index'),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $vacancy = $this->invitation->vacancy;
        $vacancyTitle = $vacancy?->title ?? trans('notifications.application_status.unknown_vacancy');

        $message = (new MailMessage)
            ->subject(trans('notifications.internship_invitation.mail_subject', ['vacancy' => $vacancyTitle]))
            ->greeting(trans('notifications.internship_invitation.mail_greeting', ['name' => $notifiable->name]))
            ->line(trans('notifications.internship_invitation.mail_line', [
                'name' => $this->invitation->headHunter?->name ?? trans('notifications.internship_invitation.recruiter'),
                'vacancy' => $vacancyTitle,
            ]));

        if ($this->invitation->message) {
            $message->line($this->invitation->message);
        }

        return $message
            ->action(trans('notifications.internship_invitation.mail_action'), $vacancy ? route('vacancies.show', $vacancy) : route('vacancies.index'))
            ->line(trans('notifications.internship_invitation.mail_footer'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
