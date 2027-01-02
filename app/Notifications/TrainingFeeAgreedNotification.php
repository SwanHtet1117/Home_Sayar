<?php

namespace App\Notifications;

use App\Models\TeacherRequest;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TrainingFeeAgreedNotification extends Notification
{
    private ?string $trainingName = null;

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
        $trainingName = $this->trainingName();
        $feeMessage = 'The admin set the monthly training fee for '.$trainingName.' to '.number_format((float) $this->teacherRequest->agreed_monthly_fee, 2).' MMK.';
        $feeMessage .= $isTeacher ? ' It is awaiting parent approval.' : ' Please review and approve this fee.';

        return [
            'teacher_request_id' => $this->teacherRequest->getKey(),
            'notification_type' => 'training_fee_agreed',
            'title' => ($isTeacher ? 'Monthly fee awaiting parent approval: ' : 'Monthly fee requires your approval: ').$trainingName,
            'message' => $feeMessage,
            'url' => $isTeacher
                ? route('teacher.parent.requests', [], false)
                : route('parent.dashboard', [], false),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $isTeacher = $notifiable->role === 'teacher';
        $trainingName = $this->trainingName();
        $feeMessage = 'The admin set the monthly training fee for '.$trainingName.' to '.number_format((float) $this->teacherRequest->agreed_monthly_fee, 2).' MMK.';
        $feeMessage .= $isTeacher ? ' It is awaiting parent approval.' : ' Please review and approve this fee.';
        $message = (new MailMessage)
            ->subject(($isTeacher ? 'Monthly fee awaiting parent approval: ' : 'Monthly fee needs your approval: ').$trainingName)
            ->greeting('Hello '.$notifiable->name)
            ->line($feeMessage);

        if ($this->teacherRequest->fee_negotiation_notes) {
            $message->line('Admin note: '.$this->teacherRequest->fee_negotiation_notes);
        }

        return $message->action(
            'View training request',
            $isTeacher
                ? route('teacher.parent.requests')
                : route('parent.dashboard'),
        );
    }

    private function trainingName(): string
    {
        if ($this->trainingName !== null) {
            return $this->trainingName;
        }

        $subject = DB::table('subjects')->where('slug', $this->teacherRequest->subject)->value('name')
            ?? Str::headline($this->teacherRequest->subject);
        $schoolClass = DB::table('classes')->where('slug', $this->teacherRequest->class)->value('name')
            ?? Str::headline($this->teacherRequest->class);

        return $this->trainingName = $subject.' - '.$schoolClass;
    }
}
