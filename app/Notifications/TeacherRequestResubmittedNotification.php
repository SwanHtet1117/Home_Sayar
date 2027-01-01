<?php

namespace App\Notifications;

use App\Models\TeacherRequest;
use App\Models\User;
use Illuminate\Notifications\Notification;

class TeacherRequestResubmittedNotification extends Notification
{
    public function __construct(
        private readonly TeacherRequest $teacherRequest,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $isAdmin = $notifiable instanceof User && $notifiable->role === 'admin';
        $isTeacher = $notifiable instanceof User && $notifiable->role === 'teacher';

        return [
            'title' => 'Training request resubmitted',
            'message' => $this->teacherRequest->name.' resubmitted an updated request for '
                .$this->teacherRequest->subject.'.',
            'url' => $isAdmin
                ? route('admin.teacher_request_list', [], false)
                : ($isTeacher ? route('teacher.parent.requests', [], false) : route('parent.teacher_requests.matches', $this->teacherRequest, false)),
            'teacher_request_id' => (string) $this->teacherRequest->getKey(),
        ];
    }
}
