<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Booking;

class NewBookingNotification extends Notification
{
    use Queueable;

    public $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('طلب حجز جديد لقاعتك: ' . $this->booking->hall->name)
            ->greeting('مرحباً ' . $notifiable->name . '،')
            ->line('لقد تلقيت طلب حجز جديد لقاعتك (' . $this->booking->hall->name . ') من قبل العميل: ' . $this->booking->user->name)
            ->line('تفاصيل الحجز:')
            // ملاحظة: تأكد إن اسم عمود التاريخ عندك بالداتا بيز هو date أو غيره حسب ما أنت مسميه
            ->line('التاريخ: ' . $this->booking->date) 
            ->action('عرض الحجوزات', url('/owner/bookings'))
            ->line('يرجى الدخول للوحة التحكم لتأكيد أو رفض الحجز.');
    }
}