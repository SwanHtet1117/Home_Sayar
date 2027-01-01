<?php

namespace App\Notifications;

use App\Models\ParentDeposit;
use Illuminate\Notifications\Notification;

class ParentDepositNotification extends Notification
{
    public function __construct(
        private readonly ParentDeposit $deposit,
        public readonly string $event,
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
        $method = match ($this->deposit->payment_method) {
            'kpay' => 'KPay',
            'cb_pay' => 'CB Pay',
            'aya_pay' => 'AYA Pay',
            'bank_transfer' => 'bank transfer',
            default => $this->deposit->payment_method,
        };

        if ($this->event === 'admin_submitted') {
            return [
                'title' => 'New parent deposit',
                'message' => $this->deposit->user->name.' submitted a '
                    .number_format((float) $this->deposit->amount, 2).' MMK deposit via '.$method
                    .'. Reference: '.$this->deposit->transaction_code.'.',
                'url' => route('admin.payment.verification.list', [
                    'q' => $this->deposit->transaction_code,
                ], false),
                'deposit_id' => (string) $this->deposit->id,
            ];
        }

        if ($this->event === 'parent_submitted') {
            return [
                'title' => 'Deposit submitted',
                'message' => 'Your '.number_format((float) $this->deposit->amount, 2)
                    .' MMK deposit was submitted and is awaiting teacher approval. Reference: '
                    .$this->deposit->transaction_code.'.',
                'url' => route('parent.dashboard', [], false),
                'deposit_id' => (string) $this->deposit->id,
            ];
        }

        if ($this->event === 'teacher_submitted') {
            return [
                'title' => 'Training payment needs approval',
                'message' => $this->deposit->user->name.' submitted a '
                    .number_format((float) $this->deposit->amount, 2)
                    .' MMK training payment. Reference: '.$this->deposit->transaction_code.'.',
                'url' => route('teacher.payment.verification.list', [], false),
                'deposit_id' => (string) $this->deposit->id,
            ];
        }

        if ($this->event === 'teacher_approved') {
            return [
                'title' => 'Teacher approved payment',
                'message' => 'Your '.number_format((float) $this->deposit->amount, 2)
                    .' MMK deposit (reference '.$this->deposit->transaction_code
                    .') was approved by the teacher and is awaiting final admin verification.',
                'url' => route('parent.dashboard', [], false),
                'deposit_id' => (string) $this->deposit->id,
            ];
        }

        if ($this->event === 'admin_teacher_approved') {
            return [
                'title' => 'Payment ready for verification',
                'message' => $this->deposit->user->name.' submitted a '
                    .number_format((float) $this->deposit->amount, 2)
                    .' MMK training payment approved by the teacher. Reference: '
                    .$this->deposit->transaction_code.'.',
                'url' => route('admin.payment.verification.list', [
                    'q' => $this->deposit->transaction_code,
                ], false),
                'deposit_id' => (string) $this->deposit->id,
            ];
        }

        $statusLabel = match ($this->deposit->status) {
            'approved' => 'approved',
            'rejected' => 'rejected',
            default => 'updated',
        };

        return [
            'title' => 'Deposit '.$statusLabel,
            'message' => 'Your '.number_format((float) $this->deposit->amount, 2)
                .' MMK deposit (reference '.$this->deposit->transaction_code.') was '.$statusLabel.'.',
            'url' => route('parent.dashboard', [], false),
            'deposit_id' => (string) $this->deposit->id,
        ];
    }
}
