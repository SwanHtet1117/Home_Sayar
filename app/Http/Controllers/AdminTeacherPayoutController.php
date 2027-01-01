<?php

namespace App\Http\Controllers;

use App\Models\ParentDeposit;
use App\Models\TeacherPayout;
use App\Models\TeacherProfile;
use App\Models\TeacherRequest;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Notifications\TeacherPayoutNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class AdminTeacherPayoutController extends Controller
{
    private const TRAINING_FEE_CREDIT = '90% training fee';

    private const PAYOUT_DESCRIPTION = 'Teacher training fee payout';

    private const HOLD_PERIOD_DAYS = 5;

    private const PAYMENT_METHODS = [
        'kpay' => 'KPay',
        'cb_pay' => 'CB Pay',
        'aya_pay' => 'AYA Pay',
        'bank_transfer' => 'Bank transfer',
        'other' => 'Other',
    ];

    public function create(): View
    {
        $this->ensureAdmin();
        $holdCutoff = now()->subDays(self::HOLD_PERIOD_DAYS);

        $teachers = TeacherProfile::query()
            ->where('status', 'approved')
            ->whereHas('user', fn ($query) => $query
                ->whereNotNull('email_verified_at')
                ->whereHas('userRole', fn ($roleQuery) => $roleQuery->where('role', 'teacher')))
            ->with('user.wallet')
            ->orderBy('name')
            ->get();
        $teachers = $teachers
            ->filter(function (TeacherProfile $teacher) use ($holdCutoff): bool {
                $walletCreatedAt = $teacher->user?->wallet?->created_at;

                return $walletCreatedAt !== null && $walletCreatedAt->lte($holdCutoff);
            })
            ->values();
        $walletIds = $teachers
            ->map(fn (TeacherProfile $teacher) => $teacher->user?->wallet?->id)
            ->filter()
            ->values()
            ->all();
        $teacherIds = $teachers->pluck('id')->all();
        $maturedCredits = WalletTransaction::query()
            ->with(['parentDeposit.user', 'parentDeposit.teacherRequest'])
            ->whereIn('wallet_id', $walletIds)
            ->where('type', 'credit')
            ->where('description', self::TRAINING_FEE_CREDIT)
            ->whereNotNull('parent_deposit_id')
            ->where('created_at', '<=', $holdCutoff)
            ->whereHas('parentDeposit', fn ($query) => $query->where('status', 'approved'))
            ->whereHas('parentDeposit.teacherRequest', fn ($query) => $query->whereIn('selected_teacher_profile_id', $teacherIds))
            ->get();
        $parentDepositIds = $maturedCredits->pluck('parent_deposit_id')->unique()->values()->all();
        $payoutsByDeposit = TeacherPayout::query()
            ->whereIn('parent_deposit_id', $parentDepositIds)
            ->selectRaw('parent_deposit_id, SUM(amount) as total')
            ->groupBy('parent_deposit_id')
            ->pluck('total', 'parent_deposit_id');
        $previousPayoutsByWallet = WalletTransaction::query()
            ->whereIn('wallet_id', $walletIds)
            ->where('type', 'debit')
            ->where('description', self::PAYOUT_DESCRIPTION)
            ->selectRaw('wallet_id, SUM(amount) as total')
            ->groupBy('wallet_id')
            ->pluck('total', 'wallet_id');
        $subjectNames = DB::table('subjects')->pluck('name', 'slug');
        $classNames = DB::table('classes')->pluck('name', 'slug');

        $teacherPayoutOptions = $teachers
            ->map(function (TeacherProfile $teacher) use (
                $maturedCredits,
                $payoutsByDeposit,
                $previousPayoutsByWallet,
                $subjectNames,
                $classNames,
            ): ?array {
                $wallet = $teacher->user?->wallet;
                if (! $wallet) {
                    return null;
                }

                $teacherCredits = $maturedCredits
                    ->filter(fn (WalletTransaction $credit) => (string) $credit->wallet_id === (string) $wallet->id
                        && (int) $credit->parentDeposit?->teacherRequest?->selected_teacher_profile_id === (int) $teacher->id);
                $trainingOptions = $teacherCredits
                    ->groupBy('parent_deposit_id')
                    ->map(function ($credits) use ($payoutsByDeposit, $subjectNames, $classNames): ?array {
                        $deposit = $credits->first()->parentDeposit;
                        $teacherRequest = $deposit?->teacherRequest;
                        if (! $deposit || ! $teacherRequest) {
                            return null;
                        }

                        $creditCents = $this->toCents($credits->sum('amount'));
                        $previousPayoutCents = $this->toCents($payoutsByDeposit[$deposit->id] ?? 0);
                        $availableCents = max(0, $creditCents - $previousPayoutCents);
                        if ($availableCents === 0) {
                            return null;
                        }

                        $trainingName = collect([
                            $subjectNames->get($teacherRequest->subject) ?? $teacherRequest->subject,
                            $classNames->get($teacherRequest->class) ?? $teacherRequest->class,
                        ])->filter()->join(' · ');

                        return [
                            'parent_deposit_id' => $deposit->id,
                            'training_code' => $deposit->training_code,
                            'training_name' => $trainingName,
                            'eligible_amount' => number_format($availableCents / 100, 2, '.', ''),
                            'deposit_amount' => number_format((float) $deposit->amount, 2, '.', ''),
                            'commission_fee' => number_format(round((float) $deposit->amount * 0.10, 2), 2, '.', ''),
                            'parent_name' => $deposit->user?->name ?? 'Parent',
                            'deposit_payment_method' => self::PAYMENT_METHODS[$deposit->payment_method] ?? $deposit->payment_method,
                            'deposit_payment_date' => $deposit->payment_date->format('Y-m-d'),
                            'deposit_sender_account' => $deposit->sender_account,
                            'deposit_transaction_code' => $deposit->transaction_code,
                            'deposit_notes' => $deposit->notes,
                            'receipt_url' => $deposit->receipt_path
                                ? route('admin.parent-deposits.receipt', $deposit)
                                : null,
                        ];
                    })
                    ->filter()
                    ->values();

                $maturedCreditCents = $this->toCents($teacherCredits->sum('amount'));
                $previousPayoutCents = $this->toCents($previousPayoutsByWallet[$wallet->id] ?? 0);
                $walletBalanceCents = $this->toCents($wallet->balance);
                $eligibleCents = max(0, min($walletBalanceCents, $maturedCreditCents - $previousPayoutCents));

                if ($eligibleCents === 0 || $trainingOptions->isEmpty()) {
                    return null;
                }

                return [
                    'user_id' => $teacher->user_id,
                    'teacher_code' => $teacher->teacher_code,
                    'name' => $teacher->name,
                    'email' => $teacher->user->email,
                    'payout_payment_method' => self::PAYMENT_METHODS[$teacher->payout_payment_method] ?? $teacher->payout_payment_method,
                    'payout_account_name' => $teacher->payout_account_name,
                    'payout_account_number' => $teacher->payout_account_number,
                    'payout_bank_name' => $teacher->payout_bank_name,
                    'payout_other_details' => $teacher->payout_other_details,
                    'wallet_balance' => number_format($walletBalanceCents / 100, 2, '.', ''),
                    'eligible_balance' => number_format($eligibleCents / 100, 2, '.', ''),
                    'trainings' => $trainingOptions->all(),
                ];
            })
            ->filter()
            ->values();

        return view('admin.teacher_payouts.create', compact('teacherPayoutOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $admin = $this->ensureAdmin();
        $validated = $request->validate([
            'teacher_user_id' => ['required', 'uuid', Rule::exists('users', 'id')],
            'parent_deposit_id' => ['required', 'integer', Rule::exists('parent_deposits', 'id')],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99', 'decimal:0,2'],
            'payment_method' => ['required', Rule::in(array_keys(self::PAYMENT_METHODS))],
            'payment_date' => ['required', 'date', 'before_or_equal:today'],
            'sender_account' => ['nullable', 'string', 'max:100'],
            'transaction_code' => ['required', 'string', 'max:100', Rule::unique('teacher_payouts', 'transaction_code')],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $teacher = TeacherProfile::query()
            ->where('user_id', $validated['teacher_user_id'])
            ->where('status', 'approved')
            ->whereHas('user', fn ($query) => $query
                ->whereNotNull('email_verified_at')
                ->whereHas('userRole', fn ($roleQuery) => $roleQuery->where('role', 'teacher')))
            ->firstOrFail();
        $amountCents = $this->toCents($validated['amount']);

        DB::transaction(function () use ($admin, $teacher, $validated, $amountCents, $request): void {
            $wallet = Wallet::query()
                ->where('user_id', $teacher->user_id)
                ->lockForUpdate()
                ->first();

            if (! $wallet) {
                throw ValidationException::withMessages([
                    'teacher_user_id' => 'This teacher does not have a wallet balance to pay out.',
                ]);
            }

            $holdCutoff = now()->subDays(self::HOLD_PERIOD_DAYS);
            if (! $wallet->created_at || $wallet->created_at->gt($holdCutoff)) {
                throw ValidationException::withMessages([
                    'teacher_user_id' => 'The teacher wallet must be at least 5 days old before payouts are allowed.',
                ]);
            }

            $deposit = ParentDeposit::query()
                ->whereKey($validated['parent_deposit_id'])
                ->where('status', 'approved')
                ->lockForUpdate()
                ->first();
            $teacherRequest = $deposit
                ? TeacherRequest::query()
                    ->whereKey($deposit->teacher_request_id)
                    ->where('selected_teacher_profile_id', $teacher->id)
                    ->lockForUpdate()
                    ->first()
                : null;

            if (! $deposit || ! $teacherRequest || $teacherRequest->training_code !== $deposit->training_code) {
                throw ValidationException::withMessages([
                    'parent_deposit_id' => 'Select an approved training deposit for this teacher.',
                ]);
            }

            $sourceCreditCents = $this->toCents(WalletTransaction::query()
                ->where('wallet_id', $wallet->id)
                ->where('parent_deposit_id', $deposit->id)
                ->where('type', 'credit')
                ->where('description', self::TRAINING_FEE_CREDIT)
                ->where('created_at', '<=', $holdCutoff)
                ->sum('amount'));
            $previousTrainingPayoutCents = $this->toCents(TeacherPayout::query()
                ->where('parent_deposit_id', $deposit->id)
                ->sum('amount'));
            $trainingEligibleCents = max(0, $sourceCreditCents - $previousTrainingPayoutCents);

            $maturedTrainingCredits = WalletTransaction::query()
                ->where('wallet_id', $wallet->id)
                ->where('type', 'credit')
                ->where('description', self::TRAINING_FEE_CREDIT)
                ->whereNotNull('parent_deposit_id')
                ->where('created_at', '<=', $holdCutoff)
                ->whereHas('parentDeposit', fn ($query) => $query->where('status', 'approved'))
                ->sum('amount');
            $previousPayouts = WalletTransaction::query()
                ->where('wallet_id', $wallet->id)
                ->where('type', 'debit')
                ->where('description', self::PAYOUT_DESCRIPTION)
                ->sum('amount');

            $walletBalanceCents = $this->toCents($wallet->balance);
            $eligibleCents = max(
                0,
                min(
                    $walletBalanceCents,
                    $this->toCents($maturedTrainingCredits) - $this->toCents($previousPayouts),
                ),
            );

            if ($amountCents > $eligibleCents || $amountCents > $trainingEligibleCents) {
                throw ValidationException::withMessages([
                    'amount' => 'The amount exceeds the payout-eligible balance for this teacher or training. Only approved training fees held for at least 5 days can be paid.',
                ]);
            }

            $receiptPath = null;
            if ($request->hasFile('receipt')) {
                $receiptPath = $request->file('receipt')->store('teacher-payout-receipts', 'local');
                if ($receiptPath === false) {
                    throw new RuntimeException('The teacher payout receipt could not be stored.');
                }
            }

            $newBalanceCents = $walletBalanceCents - $amountCents;
            $wallet->balance = number_format($newBalanceCents / 100, 2, '.', '');
            $wallet->save();

            $walletTransaction = WalletTransaction::query()->create([
                'wallet_id' => $wallet->id,
                'related_user_id' => $admin->id,
                'parent_deposit_id' => null,
                'type' => 'debit',
                'amount' => number_format($amountCents / 100, 2, '.', ''),
                'balance_after' => $wallet->balance,
                'description' => self::PAYOUT_DESCRIPTION,
            ]);

            $trainingName = collect([
                DB::table('subjects')->where('slug', $teacherRequest->subject)->value('name') ?? $teacherRequest->subject,
                DB::table('classes')->where('slug', $teacherRequest->class)->value('name') ?? $teacherRequest->class,
            ])->filter()->join(' · ');

            $payout = TeacherPayout::query()->create([
                'wallet_transaction_id' => $walletTransaction->id,
                'teacher_user_id' => $teacher->user_id,
                'parent_deposit_id' => $deposit->id,
                'teacher_code' => $teacher->teacher_code,
                'teacher_name' => $teacher->name,
                'training_code' => $deposit->training_code,
                'training_name' => $trainingName,
                'source_transaction_code' => $deposit->transaction_code,
                'payment_method' => $validated['payment_method'],
                'amount' => number_format($amountCents / 100, 2, '.', ''),
                'payment_date' => $validated['payment_date'],
                'sender_account' => $validated['sender_account'] ?? null,
                'transaction_code' => $validated['transaction_code'],
                'receipt_path' => $receiptPath,
                'notes' => $validated['notes'] ?? null,
            ]);

            $teacher->user()->firstOrFail()->notify(new TeacherPayoutNotification($payout));
            User::query()
                ->whereHas('userRole', fn ($query) => $query->where('role', 'admin'))
                ->get()
                ->each(fn (User $adminRecipient) => $adminRecipient->notify(
                    new TeacherPayoutNotification($payout)
                ));
        });

        return redirect()
            ->route('admin.teacher-payouts.create')
            ->with('success', 'The external teacher payout was recorded and deducted from the teacher wallet.');
    }

    private function toCents(string|int|float $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    private function ensureAdmin(): User
    {
        $user = auth()->user();
        abort_unless($user instanceof User && $user->hasVerifiedEmail() && $user->role === 'admin', 403);

        return $user;
    }
}
