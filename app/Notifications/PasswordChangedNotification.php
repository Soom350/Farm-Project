<?php

namespace App\Notifications;

use App\Support\AuthMail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordChangedNotification extends Notification
{
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return AuthMail::html(
            $notifiable,
            'site.auth.mail.password_changed_subject',
            'site.auth.mail.password_changed_intro',
            null,
            null,
            ['site.auth.mail.password_changed_ignore'],
        );
    }
}
