<?php

namespace App\Notifications;

use App\Models\TeacherRequest;
use Illuminate\Notifications\Notification;

class TeacherRequestSubmittedNotification extends Notification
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
            'title' => 'New parent teacher request',
            'message' => $this->teacherRequest->name.' submitted a request for '.$this->teacherRequest->subject.'.',
            'url' => route('admin.teacher_request_list', [], false),
        ];
    }
}
