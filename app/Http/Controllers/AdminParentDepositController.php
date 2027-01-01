<?php

namespace App\Http\Controllers;

use App\Models\ParentDeposit;
use App\Models\TeacherProfile;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Notifications\ParentDepositNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminParentDepositController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureAdmin();

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['pending', 'teacher_approved', 'approved', 'rejected'])],
            'payment_method' => ['nullable', Rule::in(['kpay', 'cb_pay', 'aya_pay', 'bank_transfer'])],
        ]);

        $depositsQuery = ParentDeposit::query()
            ->with(['user', 'teacherRequest.selectedTeacher', 'teacherApprover', 'verifier']);

        if (! empty($filters['q'])) {
            $search = $filters['q'];
            $depositsQuery->where(function (Builder $query) use ($search): void {
                $query->where('transaction_code', 'like', "%{$search}%")
                    ->orWhere('training_code', 'like', "%{$search}%")
                    ->orWhereHas('user', function (Builder $userQuery) use ($search): void {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if (! empty($filters['status'])) {
            $depositsQuery->where('status', $filters['status']);
        }

        if (! empty($filters['payment_method'])) {
            $depositsQuery->where('payment_method', $filters['payment_method']);
        }

        $parentDeposits = $depositsQuery->latest()->paginate(15)->withQueryString();

        return view('admin.payment_verification_list', compact('filters', 'parentDeposits'));
    }

    public function review(Request $request, ParentDeposit $parentDeposit): RedirectResponse
    {
        $admin = $this->ensureAdmin();
        $validated = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
        ]);

        $reviewed = DB::transaction(function () use ($admin, $parentDeposit, $validated): bool {
            $deposit = ParentDeposit::query()
                ->lockForUpdate()
                ->findOrFail($parentDeposit->id);

            if (! in_array($deposit->status, ['pending', 'teacher_approved'], true)) {
                return false;
            }

            $deposit->update([
                'status' => $validated['status'],
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            if ($validated['status'] === 'approved') {
                $teacherRequest = $deposit->teacherRequest()->firstOrFail();
                $teacherProfile = $teacherRequest->selectedTeacher()->first();
                abort_unless(
                    $teacherProfile instanceof TeacherProfile,
                    422,
                    'A selected teacher is required before approving this deposit.',
                );

                $this->transferTrainingFeeToWallets($deposit, $teacherProfile, $admin);
                $teacherRequest->update(['teacher_response_status' => 'completed']);
            }

            return true;
        });

        if (! $reviewed) {
            return back()->withErrors([
                'deposit' => 'This deposit is not awaiting admin verification.',
            ]);
        }

        $parentDeposit->refresh()->load('user');
        $parentDeposit->user->notify(new ParentDepositNotification($parentDeposit, 'reviewed'));

        $statusLabel = $validated['status'] === 'approved' ? 'verified' : 'rejected';

        return back()->with('success', "Parent deposit {$statusLabel} successfully.");
    }

    private function transferTrainingFeeToWallets(
        ParentDeposit $deposit,
        TeacherProfile $teacherProfile,
        User $admin,
    ): void {
        $amount = round((float) $deposit->amount, 2);
        $commission = round($amount * 0.10, 2);
        $teacherAmount = round($amount - $commission, 2);
        $walletUserIds = collect([$deposit->user_id, $teacherProfile->user_id, $admin->id])
            ->unique()
            ->sort()
            ->values();

        foreach ($walletUserIds as $userId) {
            Wallet::query()->firstOrCreate(
                ['user_id' => $userId],
                ['balance' => 0],
            );
        }

        $wallets = Wallet::query()
            ->whereIn('user_id', $walletUserIds)
            ->orderBy('user_id')
            ->lockForUpdate()
            ->get()
            ->keyBy('user_id');
        $parentWallet = $wallets->get($deposit->user_id);
        $adminWallet = $wallets->get($admin->id);
        $teacherWallet = $wallets->get($teacherProfile->user_id);

        abort_unless(
            $parentWallet instanceof Wallet
                && $adminWallet instanceof Wallet
                && $teacherWallet instanceof Wallet,
            500,
            'A required wallet could not be loaded for the training fee transfer.',
        );

        $parentWallet->balance = round((float) $parentWallet->balance + $amount, 2);
        $parentWallet->save();
        WalletTransaction::query()->create([
            'wallet_id' => $parentWallet->id,
            'related_user_id' => $teacherProfile->user_id,
            'parent_deposit_id' => $deposit->id,
            'type' => 'credit',
            'amount' => $amount,
            'balance_after' => $parentWallet->balance,
            'description' => 'Training fee received',
        ]);

        $parentWallet->balance = round((float) $parentWallet->balance - $amount, 2);
        $parentWallet->save();
        WalletTransaction::query()->create([
            'wallet_id' => $parentWallet->id,
            'related_user_id' => $teacherProfile->user_id,
            'parent_deposit_id' => $deposit->id,
            'type' => 'debit',
            'amount' => $amount,
            'balance_after' => $parentWallet->balance,
            'description' => 'Training fee transferred',
        ]);

        $adminWallet->balance = round((float) $adminWallet->balance + $commission, 2);
        $adminWallet->save();
        WalletTransaction::query()->create([
            'wallet_id' => $adminWallet->id,
            'related_user_id' => $teacherProfile->user_id,
            'parent_deposit_id' => $deposit->id,
            'type' => 'credit',
            'amount' => $commission,
            'balance_after' => $adminWallet->balance,
            'description' => '10% commission fee',
        ]);

        $teacherWallet->balance = round((float) $teacherWallet->balance + $teacherAmount, 2);
        $teacherWallet->save();
        WalletTransaction::query()->create([
            'wallet_id' => $teacherWallet->id,
            'related_user_id' => $deposit->user_id,
            'parent_deposit_id' => $deposit->id,
            'type' => 'credit',
            'amount' => $teacherAmount,
            'balance_after' => $teacherWallet->balance,
            'description' => '90% training fee',
        ]);
    }

    public function downloadReceipt(ParentDeposit $parentDeposit): StreamedResponse
    {
        $this->ensureAdmin();

        $path = $parentDeposit->receipt_path;
        abort_unless(is_string($path) && str_starts_with($path, 'parent-deposit-receipts/'), 404);

        $storage = Storage::disk('local');
        abort_unless($storage->exists($path), 404);
        abort_unless(is_string($storage->mimeType($path)), 404);

        return $storage->response(
            $path,
            basename($path),
            ['X-Content-Type-Options' => 'nosniff'],
            'inline',
        );
    }

    private function ensureAdmin(): User
    {
        $user = auth()->user();
        abort_unless($user instanceof User && $user->hasVerifiedEmail() && $user->role === 'admin', 403);

        return $user;
    }
}
