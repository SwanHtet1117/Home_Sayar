<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $requestNotificationTypes = [
            'App\Notifications\TeacherRequestApprovedNotification',
            'App\Notifications\TeacherRequestResubmittedNotification',
            'App\Notifications\TeacherRequestSelectedNotification',
            'App\Notifications\TeacherRequestSubmittedNotification',
            'App\Notifications\TeacherSelectionStatusNotification',
            'App\Notifications\TrainingFeeAgreedNotification',
        ];

        DB::transaction(function () use ($requestNotificationTypes): void {
            $requestIds = DB::table('teacher_requests')->pluck('id');
            $depositIds = DB::table('parent_deposits')
                ->whereIn('teacher_request_id', $requestIds)
                ->pluck('id');
            $payouts = DB::table('teacher_payouts')
                ->whereIn('parent_deposit_id', $depositIds)
                ->get(['id', 'wallet_transaction_id']);
            $payoutIds = $payouts->pluck('id');
            $transactionIds = DB::table('wallet_transactions')
                ->whereIn('parent_deposit_id', $depositIds)
                ->pluck('id')
                ->merge($payouts->pluck('wallet_transaction_id'))
                ->unique()
                ->values();

            $netImpacts = DB::table('wallet_transactions')
                ->whereIn('id', $transactionIds)
                ->select('wallet_id')
                ->selectRaw(
                    "SUM(CASE WHEN type = 'credit' THEN amount WHEN type = 'debit' THEN -amount ELSE 0 END) AS net_impact"
                )
                ->groupBy('wallet_id')
                ->get();

            foreach ($netImpacts as $impact) {
                DB::table('wallets')
                    ->where('id', $impact->wallet_id)
                    ->decrement('balance', $impact->net_impact);
            }

            DB::table('teacher_payouts')->whereIn('id', $payouts->pluck('id'))->delete();
            DB::table('wallet_transactions')->whereIn('id', $transactionIds)->delete();
            DB::table('parent_deposits')->whereIn('id', $depositIds)->delete();
            DB::table('teacher_request_resubmissions')->whereIn('teacher_request_id', $requestIds)->delete();
            DB::table('teacher_requests')->whereIn('id', $requestIds)->delete();
            DB::table('notifications')
                ->whereIn('type', $requestNotificationTypes)
                ->whereIn('data->teacher_request_id', $requestIds)
                ->delete();
            DB::table('notifications')
                ->where('type', 'App\Notifications\ParentDepositNotification')
                ->whereIn('data->deposit_id', $depositIds->map(fn ($id) => (string) $id))
                ->delete();
            DB::table('notifications')
                ->where('type', 'App\Notifications\TeacherPayoutNotification')
                ->whereIn('data->payout_id', $payoutIds->map(fn ($id) => (string) $id))
                ->delete();
        });
    }

    public function down(): void
    {
        throw new RuntimeException('Removing training-request data and linked financial records is irreversible.');
    }
};
