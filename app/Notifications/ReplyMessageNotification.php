<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReplyMessageNotification extends Notification
{
    use Queueable;

    public $replyMessage;
    public $originalSubject;

    public function __construct($replyMessage, $originalSubject)
    {
        $this->replyMessage = $replyMessage;
        $this->originalSubject = $originalSubject;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('رد على رسالتك: ' . $this->originalSubject)
            ->greeting('أهلاً بك،')
            ->line('نشكرك على تواصلك مع منصة أجارات.')
            ->line('فيما يلي رد الإدارة على رسالتك:')
            ->line($this->replyMessage)
            ->action('زيارة المنصة', url('/'))
            ->salutation('مع تحيات فريق أجارات');
    }
}