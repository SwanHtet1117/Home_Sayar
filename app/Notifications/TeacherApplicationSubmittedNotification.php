<?php

namespace App\Notifications;

use App\Models\TeacherProfile;
use Illuminate\Notifications\Notification;

class TeacherApplicationSubmittedNotification extends Notification
{
    public function __construct(
        private readonly TeacherProfile $teacherProfile,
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
            'title' => 'New teacher application',
            'message' => $this->teacherProfile->name.' submitted a teacher application ('
                .$this->teacherProfile->teacher_code.').',
            'url' => route('admin.teachers.show', $this->teacherProfile, false),
            'teacher_profile_id' => (string) $this->teacherProfile->getKey(),
        ];
    }
}
