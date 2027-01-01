<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $accounts = [
            'parent' => '01a2041a-2584-717e-9972-2ece1bc27349',
            'teacher' => '01a05113-33ed-726c-b856-90e5cfddb89d',
            'admin' => '01a04ec6-8e9e-720f-a216-ec2055430793',
        ];

        DB::transaction(function () use ($accounts): void {
            $parentWallet = $this->ensureWallet($accounts['parent']);
            $teacherWallet = $this->ensureWallet($accounts['teacher']);
            $adminWallet = $this->ensureWallet($accounts['admin']);

            $parentDescription = 'Previous 200000 training fee received';
            $parentTransferDescription = 'Previous 200000 training fee transferred';
            $teacherDescription = 'Previous 200000 training fee - 90%';
            $adminDescription = 'Previous 200000 training fee - 10% commission';

            if (! $this->transactionExists($parentWallet, $parentDescription)
                && ! $this->transactionExists($parentWallet, $parentTransferDescription)) {
                $parentBalance = round((float) $parentWallet->balance + 200000, 2);
                $this->createTransaction(
                    $parentWallet->id,
                    $accounts['teacher'],
                    'credit',
                    200000,
                    $parentBalance,
                    $parentDescription,
                );

                DB::table('wallets')
                    ->where('id', $parentWallet->id)
                    ->update(['balance' => $parentBalance, 'updated_at' => now()]);

                $parentBalance = round($parentBalance - 200000, 2);
                $this->createTransaction(
                    $parentWallet->id,
                    $accounts['teacher'],
                    'debit',
                    200000,
                    $parentBalance,
                    $parentTransferDescription,
                );

                DB::table('wallets')
                    ->where('id', $parentWallet->id)
                    ->update(['balance' => $parentBalance, 'updated_at' => now()]);
            }

            if (! $this->transactionExists($teacherWallet, $teacherDescription)) {
                $teacherBalance = round((float) $teacherWallet->balance + 180000, 2);
                $this->createTransaction(
                    $teacherWallet->id,
                    $accounts['parent'],
                    'credit',
                    180000,
                    $teacherBalance,
                    $teacherDescription,
                );
                DB::table('wallets')
                    ->where('id', $teacherWallet->id)
                    ->update(['balance' => $teacherBalance, 'updated_at' => now()]);
            }

            if (! $this->transactionExists($adminWallet, $adminDescription)) {
                $adminBalance = round((float) $adminWallet->balance + 20000, 2);
                $this->createTransaction(
                    $adminWallet->id,
                    $accounts['parent'],
                    'credit',
                    20000,
                    $adminBalance,
                    $adminDescription,
                );
                DB::table('wallets')
                    ->where('id', $adminWallet->id)
                    ->update(['balance' => $adminBalance, 'updated_at' => now()]);
            }
        });
    }

    public function down(): void
    {
        $descriptions = [
            'Previous 200000 training fee received',
            'Previous 200000 training fee transferred',
            'Previous 200000 training fee - 90%',
            'Previous 200000 training fee - 10% commission',
        ];

        DB::transaction(function () use ($descriptions): void {
            $transactions = DB::table('wallet_transactions')
                ->whereIn('description', $descriptions)
                ->get();

            foreach ($transactions as $transaction) {
                $wallet = DB::table('wallets')->where('id', $transaction->wallet_id)->first();
                if (! $wallet) {
                    continue;
                }

                $adjustment = $transaction->type === 'credit'
                    ? -((float) $transaction->amount)
                    : ((float) $transaction->amount);

                DB::table('wallets')
                    ->where('id', $wallet->id)
                    ->update([
                        'balance' => round((float) $wallet->balance + $adjustment, 2),
                        'updated_at' => now(),
                    ]);
            }

            DB::table('wallet_transactions')
                ->whereIn('description', $descriptions)
                ->delete();
        });
    }

    private function ensureWallet(string $userId): object
    {
        $wallet = DB::table('wallets')->where('user_id', $userId)->first();
        if ($wallet) {
            return $wallet;
        }

        $walletId = DB::table('wallets')->insertGetId([
            'user_id' => $userId,
            'balance' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('wallets')->where('id', $walletId)->first();
    }

    private function transactionExists(object $wallet, string $description): bool
    {
        return DB::table('wallet_transactions')
            ->where('wallet_id', $wallet->id)
            ->where('description', $description)
            ->exists();
    }

    private function createTransaction(
        int $walletId,
        string $relatedUserId,
        string $type,
        float $amount,
        float $balanceAfter,
        string $description,
    ): void {
        DB::table('wallet_transactions')->insert([
            'wallet_id' => $walletId,
            'related_user_id' => $relatedUserId,
            'parent_deposit_id' => null,
            'type' => $type,
            'amount' => $amount,
            'balance_after' => $balanceAfter,
            'description' => $description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
};
