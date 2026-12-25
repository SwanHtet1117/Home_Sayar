<?php

namespace App\Notifications;

use App\Models\TeacherRequest;
use Illuminate\Notifications\Notification;

class TeacherRequestApprovedNotification extends Notification
{
    public function __construct(
        private readonly TeacherRequest $teacherRequest,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, string>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Teacher request approved',
            'message' => 'Your '.$this->teacherRequest->subject.' request was approved. You can now view matching teachers.',
            'url' => route('parent.teacher_requests.matches', $this->teacherRequest, false),
        ];
    }
}
