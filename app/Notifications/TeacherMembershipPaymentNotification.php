<?php

namespace App\Notifications;

use App\Models\TeacherMembershipPayment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TeacherMembershipPaymentNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly TeacherMembershipPayment $payment,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'New teacher annual membership payment',
            'message' => $this->payment->user->name.' submitted a 10,000 MMK annual teacher membership payment.',
            'url' => route('admin.teachers.show', $this->payment->teacher_profile_id, false),
            'teacher_profile_id' => (string) $this->payment->teacher_profile_id,
            'teacher_membership_payment_id' => (string) $this->payment->getKey(),
        ];
    }
}
