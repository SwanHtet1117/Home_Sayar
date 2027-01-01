<?php

namespace App\Notifications;

use App\Models\TeacherRequest;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TeacherRequestSelectedNotification extends Notification
{
    public function __construct(
        private readonly TeacherRequest $teacherRequest,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * @return array<string, string>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'teacher_request_id' => $this->teacherRequest->getKey(),
            'notification_type' => 'teacher_request_selected',
            'title' => 'New teacher request',
            'message' => 'A parent selected you for '.$this->teacherRequest->subject.' tutoring.',
            'url' => route('teacher.parent.requests', [], false),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('A parent selected you on HomeSayar')
            ->greeting('Hello '.$notifiable->name)
            ->line('A parent selected you for a teaching request.')
            ->line('Subject: '.$this->teacherRequest->subject)
            ->line('Class: '.$this->teacherRequest->class)
            ->line('Teaching mode: '.($this->teacherRequest->teaching_mode === 'online' ? 'Online' : 'On-site'))
            ->action('View request', route('teacher.parent.requests'))
            ->line('Sign in to HomeSayar to accept or decline this request.');
    }
}
