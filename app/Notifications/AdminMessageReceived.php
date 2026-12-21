<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class AdminMessageReceived extends Notification
{
    public function __construct(
        public string $subject,
        public string $message,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, string>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->subject,
            'message' => $this->message,
            'type' => 'admin_message',
        ];
    }
}
