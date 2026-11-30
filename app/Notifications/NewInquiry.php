<?php

namespace App\Notifications;

use App\Models\Inquiry;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewInquiry extends Notification
{
    public function __construct(public Inquiry $inquiry)
    {
    }

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $inquiry = $this->inquiry;

        return (new MailMessage)
            ->subject("New project inquiry from {$inquiry->name}")
            ->replyTo($inquiry->email, $inquiry->name)
            ->markdown('mail.new-inquiry', [
                'inquiry' => $inquiry,
                'adminUrl' => url("/admin/inquiries?id={$inquiry->id}"),
                'replyUrl' => 'mailto:'.$inquiry->email.'?subject='.rawurlencode('Re: your '.($inquiry->project_type ?: 'project').' inquiry'),
            ]);
    }
}
