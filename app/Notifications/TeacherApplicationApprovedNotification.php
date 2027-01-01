<?php

namespace App\Notifications;

use App\Models\TeacherProfile;
use Illuminate\Notifications\Notification;

class TeacherApplicationApprovedNotification extends Notification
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
            'title' => 'Teacher application approved',
            'message' => 'Your teacher application ('.$this->teacherProfile->teacher_code
                .') has been approved. Your teacher account is now active.',
            'url' => route('teacher.profile.detail', [], false),
            'teacher_profile_id' => (string) $this->teacherProfile->getKey(),
        ];
    }
}
