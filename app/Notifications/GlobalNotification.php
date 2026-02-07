<?php

namespace App\Notifications;

use App\Enum\NotificationType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;

class GlobalNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public array $data)
    {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', FcmChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        Log::info('we are saving in database');
        return [
            'title_en' => $this->data['title_en'],
            'title_ar' => $this->data['title_ar'],
            'body_en' => $this->data['body_en'],
            'body_ar' => $this->data['body_ar'],
            'action' => $this->data['action'],
            'action_id' => null,
            'notification_center_id' => $this->data['notification_center_id']
        ];
    }

    public function toFcm($notifiable): FcmMessage
    {
        $lang = $notifiable->getPreferredLanguage();
        $message = fcmMessage(
            getLocalizedKey($this->data, 'title', $lang),
            getLocalizedKey($this->data, 'body', $lang),
            $this->data['action']
        );

        Log::info('we are in notification',[$message]);
        return $message;
    }
}
