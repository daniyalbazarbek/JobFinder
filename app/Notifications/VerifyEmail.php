<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmail extends \Illuminate\Auth\Notifications\VerifyEmail
{
    protected function buildMailMessage($url)
    {
        return (new MailMessage)
            ->subject(__('release.verify_subject'))
            ->line(__('release.verify_line'))
            ->action(__('release.verify_action'), $url);
    }
}
