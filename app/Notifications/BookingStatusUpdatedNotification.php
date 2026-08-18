<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Booking;

class BookingStatusUpdatedNotification extends Notification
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
        $statusAr = $this->booking->status === 'confirmed' ? 'تأكيد' : 'رفض';
        $color = $this->booking->status === 'confirmed' ? 'success' : 'error';

        return (new MailMessage)
            ->subject('تحديث حالة حجزك لقاعة: ' . $this->booking->hall->name)
            ->greeting('مرحباً ' . $notifiable->name . '،')
            ->line('نود إعلامك بأنه تم ' . $statusAr . ' طلب حجزك لقاعة: ' . $this->booking->hall->name)
            ->line('حالة الحجز الحالية: ' . ($this->booking->status === 'confirmed' ? 'مؤكد ✅' : 'مرفوض ❌'))
            ->action('عرض حجوزاتي', url('/dashboard'))
            ->line('شكراً لاستخدامك نظامنا لحجز القاعات!');
    }
}