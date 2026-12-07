<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusChanged extends Notification
{
    use Queueable;

    public function __construct(public Application $application) {}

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
        $vacancy = $this->application->vacancy;
        $status = $this->application->status;

        return [
            'kind' => 'application_status',
            'title' => trans('notifications.application_status.title'),
            'application_id' => $this->application->id,
            'vacancy_id' => $vacancy?->id,
            'vacancy_title' => $vacancy?->title,
            'company_name' => $vacancy?->company?->name,
            'status' => $status->value,
            'status_label' => $status->label(),
            'message' => trans('notifications.application_status.database_message', [
                'status' => $status->label(),
                'vacancy' => $vacancy?->title ?? trans('notifications.application_status.unknown_vacancy'),
            ]),
            'action_label' => trans('notifications.application_status.mail_action'),
            'url' => route('applicant.dashboard').'#applications',
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $vacancy = $this->application->vacancy;
        $status = $this->application->status;

        return (new MailMessage)
            ->subject(trans('notifications.application_status.mail_subject', [
                'vacancy' => $vacancy?->title ?? trans('notifications.application_status.unknown_vacancy'),
            ]))
            ->greeting(trans('notifications.application_status.mail_greeting', ['name' => $notifiable->name]))
            ->line(trans('notifications.application_status.mail_line', [
                'status' => $status->label(),
                'vacancy' => $vacancy?->title ?? trans('notifications.application_status.unknown_vacancy'),
                'company' => $vacancy?->company?->name ?? '',
            ]))
            ->action(trans('notifications.application_status.mail_action'), route('applicant.dashboard').'#applications')
            ->line(trans('notifications.application_status.mail_footer'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
