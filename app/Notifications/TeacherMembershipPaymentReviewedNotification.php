<?php

namespace App\Notifications;

use App\Models\TeacherMembershipPayment;
use Illuminate\Notifications\Notification;

class TeacherMembershipPaymentReviewedNotification extends Notification
{
    public function __construct(
        private readonly TeacherMembershipPayment $payment,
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
        $status = $this->payment->status === 'approved' ? 'approved' : 'rejected';

        return [
            'title' => 'Annual membership payment '.$status,
            'message' => 'Your '.number_format((float) $this->payment->amount)
                .' MMK annual teacher membership payment (reference '
                .$this->payment->transaction_code.') was '.$status.' by the admin.',
            'url' => route('teacher.profile.detail', [], false),
            'teacher_membership_payment_id' => (string) $this->payment->getKey(),
        ];
    }
}
