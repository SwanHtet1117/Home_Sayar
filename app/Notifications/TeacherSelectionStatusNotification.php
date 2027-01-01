<?php

namespace App\Notifications;

use App\Models\TeacherRequest;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TeacherSelectionStatusNotification extends Notification
{
    public function __construct(
        private readonly TeacherRequest $teacherRequest,
        private readonly string $teacherName,
        public readonly string $responseStatus,
        private readonly ?string $teacherPhone = null,
        private readonly ?string $teacherEmail = null,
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
        $message = match ($this->responseStatus) {
            'pending' => 'Your selected teacher has been notified and is awaiting a response.',
            'accepted' => $this->teacherName.' accepted your request.',
            'declined' => $this->teacherName.' declined your request.',
            default => 'Your teacher request status has changed.',
        };
        if ($this->responseStatus === 'accepted' && $this->teacherRequest->training_code) {
            $message .= ' Your request process is completed. Training code: '
                .$this->teacherRequest->training_code.'.';
        }
        if ($this->responseStatus === 'declined' && $this->teacherRequest->teacher_decline_comment) {
            $message .= ' Comment: '.$this->teacherRequest->teacher_decline_comment;
        }

        return [
            'teacher_request_id' => $this->teacherRequest->getKey(),
            'notification_type' => 'teacher_selection_status',
            'response_status' => $this->responseStatus,
            'title' => 'Teacher request update',
            'message' => $message,
            'url' => route('parent.teacher_requests.matches', $this->teacherRequest, false),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject('Your HomeSayar teacher request update')
            ->greeting('Hello '.$notifiable->name)
            ->line('Your selected teacher is '.$this->teacherName.'.');

        if ($this->responseStatus === 'pending') {
            return $message
                ->line('The teacher has been notified and your selection is awaiting a response.')
                ->action('View your matches', route('parent.teacher_requests.matches', $this->teacherRequest));
        }

        $message->line('The teacher '.($this->responseStatus === 'accepted' ? 'accepted' : 'declined').' your request.');

        if ($this->responseStatus === 'accepted') {
            if ($this->teacherRequest->training_code) {
                $message->line('Your request process is completed.')
                    ->line('Training code: '.$this->teacherRequest->training_code);
            }
            if ($this->teacherPhone) {
                $message->line('Teacher phone: '.$this->teacherPhone);
            }
            if ($this->teacherEmail) {
                $message->line('Teacher email: '.$this->teacherEmail);
            }
        }
        if ($this->responseStatus === 'declined' && $this->teacherRequest->teacher_decline_comment) {
            $message->line('Teacher comment: '.$this->teacherRequest->teacher_decline_comment);
        }

        return $message->action('View your matches', route('parent.teacher_requests.matches', $this->teacherRequest));
    }
}
