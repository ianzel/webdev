<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TaskAssignedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public int $taskId,
        public string $title,
        public string $due
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type' => 'task_assigned',
            'title' => 'New task assigned',
            'message' => "Task: {$this->title} (Due: {$this->due})",
            'task_id' => $this->taskId,
            'url' => route('volunteer.tasks'),
        ];
    }
}
