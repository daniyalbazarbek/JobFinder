<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmail extends BaseVerifyEmail implements ShouldQueue
{
    use Queueable;

    public function toMail($notifiable): MailMessage
    {
        $url = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject(__('release.verify_subject'))
            ->greeting(__('release.verify_greeting', ['name' => $notifiable->name]))
            ->line(__('release.verify_line'))
            ->action(__('release.verify_action'), $url)
            ->line(__('release.verify_expiry'))
            ->line(__('release.verify_ignore'))
            ->salutation(__('release.verify_footer'));
    }
}
