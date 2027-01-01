<?php

namespace App\Notifications;

use App\Models\TeacherRequest;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TrainingFeeAgreedNotification extends Notification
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
     * @return array<string, int|string>
     */
    public function toArray(object $notifiable): array
    {
        $isTeacher = $notifiable->role === 'teacher';

        return [
            'teacher_request_id' => $this->teacherRequest->getKey(),
            'notification_type' => 'training_fee_agreed',
            'title' => 'Training fee agreed',
            'message' => 'The agreed monthly training fee is '.number_format((float) $this->teacherRequest->agreed_monthly_fee, 2).' MMK.',
            'url' => $isTeacher
                ? route('teacher.parent.requests', [], false)
                : route('parent.teacher_requests.matches', $this->teacherRequest, false),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $isTeacher = $notifiable->role === 'teacher';
        $message = (new MailMessage)
            ->subject('Training fee agreed on HomeSayar')
            ->greeting('Hello '.$notifiable->name)
            ->line('The agreed monthly training fee is '.number_format((float) $this->teacherRequest->agreed_monthly_fee, 2).' MMK.');

        if ($this->teacherRequest->fee_negotiation_notes) {
            $message->line('Admin note: '.$this->teacherRequest->fee_negotiation_notes);
        }

        return $message->action(
            'View training request',
            $isTeacher
                ? route('teacher.parent.requests')
                : route('parent.teacher_requests.matches', $this->teacherRequest),
        );
    }
}
