<?php

use App\Notifications\ParentDepositNotification;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    private const BACKFILL_KEY = 'parent-deposit-notification-backfill-v1';

    public function up(): void
    {
        $adminIds = DB::table('users')
            ->join('user_role', 'users.user_role_id', '=', 'user_role.id')
            ->where('user_role.role', 'admin')
            ->pluck('users.id');

        DB::table('parent_deposits')
            ->orderBy('id')
            ->chunkById(250, function ($deposits) use ($adminIds): void {
                $notifications = [];
                $now = now();

                foreach ($deposits as $deposit) {
                    if ($deposit->status === 'pending') {
                        foreach ($adminIds as $adminId) {
                            if ($this->notificationExists($adminId, (int) $deposit->id)) {
                                continue;
                            }

                            $notifications[] = $this->notification(
                                [
                                    'title' => 'New parent deposit',
                                    'message' => $this->parentName($deposit->user_id).' submitted a '
                                        .number_format((float) $deposit->amount, 2).' MMK deposit via '
                                        .$this->methodLabel($deposit->payment_method)
                                        .'. Reference: '.$deposit->transaction_code.'.',
                                    'url' => route('admin.payment.verification.list', [
                                        'q' => $deposit->transaction_code,
                                    ], false),
                                    'deposit_id' => (string) $deposit->id,
                                    'migration_key' => self::BACKFILL_KEY,
                                ],
                                $adminId,
                                $now,
                            );
                        }
                    }

                    if (! $this->notificationExists($deposit->user_id, (int) $deposit->id)) {
                        $statusLabel = match ($deposit->status) {
                            'approved' => 'approved',
                            'rejected' => 'rejected',
                            default => 'submitted and is awaiting admin review',
                        };
                        $message = $deposit->status === 'pending'
                            ? 'Your '.number_format((float) $deposit->amount, 2)
                                .' MMK deposit was submitted and is awaiting admin review. Reference: '
                                .$deposit->transaction_code.'.'
                            : 'Your '.number_format((float) $deposit->amount, 2)
                                .' MMK deposit (reference '.$deposit->transaction_code.') was '.$statusLabel.'.';

                        $notifications[] = $this->notification(
                            [
                                'title' => $deposit->status === 'pending' ? 'Deposit submitted' : 'Deposit '.$statusLabel,
                                'message' => $message,
                                'url' => route('parent.dashboard', [], false),
                                'deposit_id' => (string) $deposit->id,
                                'migration_key' => self::BACKFILL_KEY,
                            ],
                            $deposit->user_id,
                            $now,
                        );
                    }
                }

                if ($notifications !== []) {
                    DB::table('notifications')->insert($notifications);
                }
            });
    }

    public function down(): void
    {
        DB::table('notifications')
            ->whereJsonContains('data->migration_key', self::BACKFILL_KEY)
            ->delete();
    }

    private function notificationExists(string $userId, int $depositId): bool
    {
        return DB::table('notifications')
            ->where('notifiable_type', 'App\Models\User')
            ->where('notifiable_id', $userId)
            ->where('type', ParentDepositNotification::class)
            ->whereJsonContains('data->deposit_id', (string) $depositId)
            ->exists();
    }

    private function parentName(string $userId): string
    {
        return (string) DB::table('users')->where('id', $userId)->value('name');
    }

    private function methodLabel(string $method): string
    {
        return match ($method) {
            'kpay' => 'KPay',
            'cb_pay' => 'CB Pay',
            'aya_pay' => 'AYA Pay',
            default => 'bank transfer',
        };
    }

    /**
     * @param array<string, string> $data
     * @return array<string, mixed>
     */
    private function notification(array $data, string $notifiableId, mixed $timestamp): array
    {
        return [
            'id' => (string) Str::uuid(),
            'type' => ParentDepositNotification::class,
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $notifiableId,
            'data' => json_encode($data, JSON_THROW_ON_ERROR),
            'read_at' => null,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ];
    }
};
