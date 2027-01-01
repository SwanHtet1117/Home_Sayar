<?php

namespace App\Http\Controllers;

use App\Models\TeacherMembershipPayment;
use App\Notifications\TeacherMembershipPaymentReviewedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminTeacherMembershipPaymentController extends Controller
{
    public function review(Request $request, TeacherMembershipPayment $payment): RedirectResponse
    {
        $admin = $request->user();
        abort_unless($admin && $admin->role === 'admin', 403);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
        ]);

        $reviewed = DB::transaction(function () use ($admin, $payment, $validated): bool {
            $lockedPayment = TeacherMembershipPayment::query()
                ->lockForUpdate()
                ->findOrFail($payment->getKey());

            if ($lockedPayment->status !== 'pending') {
                return false;
            }

            if ($validated['status'] === 'approved') {
                $profile = $lockedPayment->teacherProfile()
                    ->lockForUpdate()
                    ->firstOrFail();
                $membershipStart = $profile->hasActiveAnnualMembership()
                    ? $profile->annual_membership_expires_at->copy()
                    : today();
                $profile->update([
                    'annual_membership_expires_at' => $membershipStart->addYearNoOverflow(),
                ]);
            }

            $lockedPayment->update([
                'status' => $validated['status'],
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);
            $lockedPayment->load('user');
            $lockedPayment->user->notify(new TeacherMembershipPaymentReviewedNotification($lockedPayment));

            return true;
        });

        if (! $reviewed) {
            return back()->withErrors([
                'membership_payment' => 'This teacher membership payment has already been reviewed.',
            ]);
        }

        $label = $validated['status'] === 'approved' ? 'approved' : 'rejected';

        return back()->with('success', "Teacher annual membership payment {$label} successfully.");
    }

    public function downloadReceipt(Request $request, TeacherMembershipPayment $payment): StreamedResponse
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $storage = Storage::disk('local');
        abort_unless(
            is_string($payment->receipt_path)
                && str_starts_with($payment->receipt_path, 'teacher-membership-receipts/'),
            404,
        );
        abort_unless($storage->exists($payment->receipt_path), 404);
        abort_unless(is_string($storage->mimeType($payment->receipt_path)), 404);

        return $storage->response(
            $payment->receipt_path,
            basename($payment->receipt_path),
            ['X-Content-Type-Options' => 'nosniff'],
            'inline',
        );
    }
}
