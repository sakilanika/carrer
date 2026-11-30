<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TestEmail extends Notification
{
    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Test email from your portfolio admin')
            ->greeting('It works! ✅')
            ->line('Your mail settings are configured correctly. New contact-form inquiries will be emailed to this address.')
            ->action('Open admin panel', url('/admin'));
    }
}
