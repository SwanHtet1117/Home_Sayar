<?php

namespace App\Http\Controllers;

use App\Models\TeacherMembershipPayment;
use App\Models\User;
use App\Notifications\TeacherMembershipPaymentNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class TeacherMembershipPaymentController extends Controller
{
    public const ANNUAL_FEE = 10000;

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $profile = $user->teacherProfile()->firstOrFail();

        abort_unless(
            in_array($profile->status, ['pending', 'approved'], true),
            403,
            'Only pending or approved teacher applicants can submit an annual membership payment.'
        );

        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(['kpay', 'cb_pay', 'aya_pay', 'bank_transfer'])],
            'payment_date' => ['required', 'date', 'before_or_equal:today'],
            'sender_account' => ['nullable', 'string', 'max:100'],
            'transaction_code' => ['required', 'string', 'max:100'],
            'receipt' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $payment = DB::transaction(function () use ($request, $user, $profile, $validated): TeacherMembershipPayment {
            $lockedProfile = $profile->newQuery()
                ->whereKey($profile->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedProfile->membershipPayments()->where('status', 'pending')->exists()) {
                throw ValidationException::withMessages([
                    'payment' => 'A teacher annual membership payment is already awaiting admin review.',
                ]);
            }

            $receiptPath = $request->file('receipt')->store('teacher-membership-receipts', 'local');
            if ($receiptPath === false) {
                throw new RuntimeException('The teacher membership payment receipt could not be stored.');
            }

            return $lockedProfile->membershipPayments()->create([
                'user_id' => $user->id,
                'payment_method' => $validated['payment_method'],
                'amount' => self::ANNUAL_FEE,
                'payment_date' => $validated['payment_date'],
                'sender_account' => $validated['sender_account'] ?? null,
                'transaction_code' => $validated['transaction_code'],
                'receipt_path' => $receiptPath,
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
            ]);
        });

        User::query()
            ->whereHas('userRole', fn ($query) => $query->where('role', 'admin'))
            ->get()
            ->each(fn (User $admin) => $admin->notify(
                new TeacherMembershipPaymentNotification($payment->load('user'))
            ));

        return redirect()
            ->route('teacher.profile.detail')
            ->with('success', 'Your 10,000 MMK annual membership payment was submitted for admin verification.');
    }
}
