<?php

namespace App\Notifications;

use App\Models\ProblemRequest;
use Illuminate\Notifications\Notification;

class NewProblemRequestReceived extends Notification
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
        $request = $this->problemRequest;

        return [
            'title' => 'New employee request received',
            'message' => "{$request->requester} submitted {$request->request_number}: {$request->issue}",
            'request_number' => $request->request_number,
            'status' => $request->status,
        ];
    }
}
