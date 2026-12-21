<?php

namespace App\Notifications;

use App\Models\ProblemRequest;
use Illuminate\Notifications\Notification;

class ProblemRequestSubmitted extends Notification
{
    public function __construct(public ProblemRequest $problemRequest) {}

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
            'title' => 'Problem request received',
            'message' => "Your problem request {$this->problemRequest->request_number} was received by IT.",
            'request_number' => $this->problemRequest->request_number,
            'status' => $this->problemRequest->status,
            'type' => 'problem_request_submitted',
        ];
    }
}
