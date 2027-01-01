<?php

namespace App\Notifications;

use App\Models\TeacherPayout;
use App\Models\User;
use Illuminate\Notifications\Notification;

class TeacherPayoutNotification extends Notification
{
    public function __construct(
        private readonly TeacherPayout $payout,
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
        $isTeacher = $notifiable instanceof User
            && (string) $notifiable->getKey() === (string) $this->payout->teacher_user_id;

        return [
            'title' => $isTeacher ? 'Teacher payout received' : 'Teacher payout transferred',
            'message' => $isTeacher
                ? 'You received '.number_format((float) $this->payout->amount, 2)
                    .' MMK for training '.$this->payout->training_code
                    .'. Reference: '.$this->payout->transaction_code.'.'
                : 'You transferred '.number_format((float) $this->payout->amount, 2)
                    .' MMK to '.$this->payout->teacher_name.' ('.$this->payout->teacher_code
                    .') for training '.$this->payout->training_code
                    .'. Reference: '.$this->payout->transaction_code.'.',
            'url' => route($isTeacher ? 'teacher.dashboard' : 'admin.dashboard', [], false),
            'payout_id' => (string) $this->payout->id,
        ];
    }
}
