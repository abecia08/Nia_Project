<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class RequestStatusUpdated extends Notification
{
    public function __construct(
        public string $requestNumber,
        public string $status,
    )
    {
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the database representation of the notification.
     *
     * @return array<string, string>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Request status updated',
            'message' => "Request {$this->requestNumber} is now {$this->statusLabel()}.",
            'request_number' => $this->requestNumber,
            'status' => $this->status,
        ];
    }

    private function statusLabel(): string
    {
        return match ($this->status) {
            'open' => 'Open',
            'progress' => 'In progress',
            'resolved' => 'Resolved',
            default => ucfirst($this->status),
        };
    }
}
