<?php

namespace Tests\Feature;

use App\Models\ParentDeposit;
use App\Models\TeacherPayout;
use App\Models\TeacherProfile;
use App\Models\TeacherRequest;
use App\Models\User;
use App\Models\UserRole;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Notifications\TeacherPayoutNotification;
use App\Notifications\TeacherRequestSelectedNotification;
use App\Notifications\TeacherSelectionStatusNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class TeacherRequestSelectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_parent_can_choose_a_matching_teacher_and_both_users_are_notified(): void
    {
        Notification::fake();
        [$parent, $teacherUser, $teacher, $teacherRequest] = $this->createMatch();

        $this->actingAs($parent)
            ->from(route('parent.teacher_requests.matches', $teacherRequest))
            ->post(route('parent.teacher_requests.choose', [$teacherRequest, $teacher]))
            ->assertRedirect(route('parent.teacher_requests.matches', $teacherRequest))
            ->assertSessionHas('success');

        $this->assertSame($teacher->id, $teacherRequest->fresh()->selected_teacher_profile_id);
        $this->assertSame('pending', $teacherRequest->fresh()->teacher_response_status);
        Notification::assertSentTo($teacherUser, TeacherRequestSelectedNotification::class);
        Notification::assertSentTo(
            $parent,
            TeacherSelectionStatusNotification::class,
            fn (TeacherSelectionStatusNotification $notification): bool => $notification->responseStatus === 'pending',
        );
    }

    public function test_parent_cannot_match_or_choose_a_teacher_with_an_expired_membership(): void
    {
        [$parent, , $teacher, $teacherRequest] = $this->createMatch();
        $teacher->update(['annual_membership_expires_at' => today()->subDay()]);

        $this->actingAs($parent)
            ->get(route('parent.teacher_requests.matches', $teacherRequest))
            ->assertOk()
            ->assertDontSee('Selection Test Teacher')
            ->assertSee('No approved teachers match this subject yet.');

        $this->actingAs($parent)
            ->post(route('parent.teacher_requests.choose', [$teacherRequest, $teacher]))
            ->assertNotFound();
    }

    public function test_selected_teacher_can_accept_and_the_parent_is_notified(): void
    {
        Notification::fake();
        [$parent, $teacherUser, $teacher, $teacherRequest] = $this->createMatch();
        $teacherRequest->update([
            'selected_teacher_profile_id' => $teacher->id,
            'teacher_response_status' => 'pending',
        ]);

        $this->actingAs($teacherUser)
            ->from(route('teacher.parent.requests'))
            ->patch(route('teacher.parent.requests.accept', $teacherRequest))
            ->assertRedirect(route('teacher.parent.requests'))
            ->assertSessionHas('success');

        $this->assertSame('accepted', $teacherRequest->fresh()->teacher_response_status);
        $this->assertNotNull($teacherRequest->fresh()->teacher_responded_at);
        $trainingCode = sprintf('HS-TR-%08d', $teacherRequest->id);
        $this->assertSame($trainingCode, $teacherRequest->fresh()->training_code);
        Notification::assertSentTo(
            $parent,
            TeacherSelectionStatusNotification::class,
            fn (TeacherSelectionStatusNotification $notification): bool => $notification->responseStatus === 'accepted'
                && str_contains($notification->toArray($parent)['message'], $trainingCode),
        );
    }

    public function test_selected_teacher_can_view_and_decline_the_request(): void
    {
        Notification::fake();
        [$parent, $teacherUser, $teacher, $teacherRequest] = $this->createMatch();
        $teacherRequest->update([
            'selected_teacher_profile_id' => $teacher->id,
            'teacher_response_status' => 'pending',
            'latitude' => '16.8409000',
            'longitude' => '96.1735000',
        ]);

        $this->actingAs($teacherUser)
            ->get(route('teacher.parent.requests'))
            ->assertOk()
            ->assertSee('Selection Test Parent')
            ->assertSee('Selection Test Subject')
            ->assertSee('Applicant GPS location')
            ->assertSee('View on map')
            ->assertSee('https://www.google.com/maps/search/?api=1&amp;query=16.8409000%2C96.1735000', false)
            ->assertSee('Accept')
            ->assertSee('Decline');

        $this->actingAs($teacherUser)
            ->from(route('teacher.parent.requests'))
            ->patch(route('teacher.parent.requests.decline', $teacherRequest))
            ->assertRedirect(route('teacher.parent.requests'))
            ->assertSessionHas('success');

        $this->assertSame('declined', $teacherRequest->fresh()->teacher_response_status);
        $this->assertNull($teacherRequest->fresh()->training_code);
        Notification::assertSentTo(
            $parent,
            TeacherSelectionStatusNotification::class,
            fn (TeacherSelectionStatusNotification $notification): bool => $notification->responseStatus === 'declined',
        );
    }

    public function test_teacher_dashboard_shows_parent_details_for_accepted_requests_only(): void
    {
        [$parent, $teacherUser, $teacher, $teacherRequest] = $this->createMatch();
        Wallet::query()->create([
            'user_id' => $teacherUser->id,
            'balance' => '180000.00',
        ]);
        $teacherRequest->update([
            'selected_teacher_profile_id' => $teacher->id,
            'teacher_response_status' => 'accepted',
            'teacher_responded_at' => now(),
            'training_code' => sprintf('HS-TR-%08d', $teacherRequest->id),
        ]);
        $pendingRequest = $teacherRequest->replicate();
        $pendingRequest->name = 'Pending Parent Request';
        $pendingRequest->teacher_response_status = 'pending';
        $pendingRequest->teacher_responded_at = null;
        $pendingRequest->training_code = null;
        $pendingRequest->save();

        $this->actingAs($teacherUser)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertViewHas('walletBalance', 180000.0)
            ->assertViewHas('acceptedTeacherRequests', fn ($requests) => $requests->count() === 1
                && (int) $requests->first()->id === (int) $teacherRequest->id)
            ->assertSee('Selection Test Parent')
            ->assertSee($parent->email)
            ->assertSee('09123456789')
            ->assertSee('Selection Test Subject')
            ->assertSee('180,000.00')
            ->assertSee(sprintf('HS-TR-%08d', $teacherRequest->id))
            ->assertSee('You accepted a request from Selection Test Parent.')
            ->assertSee('Pending Parent Request selected you for a tutoring request.');
    }

    public function test_teacher_payment_list_shows_only_real_payments_for_their_selected_trainings(): void
    {
        [$parent, $teacherRequest, $deposit] = $this->createPendingParentDeposit();
        $deposit->update(['status' => 'approved']);

        [, , $otherDeposit] = $this->createPendingParentDeposit();

        $this->actingAs($teacherRequest->selectedTeacher->user)
            ->get(route('teacher.payment.verification.list'))
            ->assertOk()
            ->assertViewHas('payments', fn ($payments) => $payments->count() === 1
                && (int) $payments->first()->id === (int) $deposit->id)
            ->assertSee($parent->name)
            ->assertSee($deposit->training_code)
            ->assertSee('50,000.00 ကျပ်')
            ->assertSee('Approved')
            ->assertDontSee($otherDeposit->training_code);
    }

    public function test_only_the_selected_teacher_can_approve_a_training_payment(): void
    {
        [, $teacherRequest, $deposit] = $this->createPendingParentDeposit();
        $otherTeacher = $this->createTeacherUser();
        $this->createTeacherProfile($otherTeacher, $teacherRequest->selectedTeacher->preferred_subject_ids);

        $this->actingAs($otherTeacher)
            ->patch(route('teacher.parent-deposits.approve', $deposit))
            ->assertNotFound();

        $this->assertSame('pending', $deposit->fresh()->status);
    }

    public function test_admin_can_open_the_teacher_payout_page_with_training_deposit_details(): void
    {
        [$admin, $teacherUser, , $deposit] = $this->createTeacherWalletWithTrainingCredit(6);

        $this->actingAs($admin)
            ->get(route('admin.teacher-payouts.create'))
            ->assertOk()
            ->assertSee($teacherUser->teacherProfile->teacher_code)
            ->assertSee($deposit->training_code)
            ->assertSee($deposit->transaction_code)
            ->assertSee('Wallet balance:')
            ->assertSee('Payout eligible:')
            ->assertSee('Original deposit information')
            ->assertSee('Admin commission (10%)')
            ->assertSee('data-commission-fee="5000.00"', false)
            ->assertSee('target="_blank" rel="noopener noreferrer"', false)
            ->assertSee('Payout payment details');
    }

    public function test_admin_can_record_a_teacher_payout_with_deposit_payment_details(): void
    {
        Storage::fake('local');
        [$admin, $teacherUser, $wallet, $deposit] = $this->createTeacherWalletWithTrainingCredit(6);
        $payoutTransactionCode = 'PO-'.Str::upper(Str::random(10));

        $this->actingAs($admin)
            ->post(route('admin.teacher-payouts.store'), [
                'teacher_user_id' => $teacherUser->id,
                'parent_deposit_id' => $deposit->id,
                'amount' => '25000.00',
                'payment_method' => 'bank_transfer',
                'payment_date' => now()->toDateString(),
                'sender_account' => 'Admin payout account',
                'transaction_code' => $payoutTransactionCode,
                'receipt' => UploadedFile::fake()->create('payout-receipt.pdf', 10, 'application/pdf'),
                'notes' => 'Teacher monthly payout',
            ])
            ->assertRedirect(route('admin.teacher-payouts.create'))
            ->assertSessionHas('success');

        $this->assertSame('20000.00', $wallet->fresh()->balance);
        $payout = TeacherPayout::query()->where('transaction_code', $payoutTransactionCode)->firstOrFail();
        $notification = $teacherUser->notifications()
            ->where('type', TeacherPayoutNotification::class)
            ->latest()
            ->firstOrFail();
        $this->assertSame('Teacher payout received', $notification->data['title']);
        $this->assertSame(route('teacher.dashboard', [], false), $notification->data['url']);
        $this->assertStringContainsString('You received', $notification->data['message']);
        $this->assertStringContainsString($payoutTransactionCode, $notification->data['message']);
        $adminNotification = $admin->notifications()
            ->where('type', TeacherPayoutNotification::class)
            ->latest()
            ->firstOrFail();
        $this->assertSame('Teacher payout transferred', $adminNotification->data['title']);
        $this->assertSame(route('admin.dashboard', [], false), $adminNotification->data['url']);
        $this->assertStringContainsString('You transferred', $adminNotification->data['message']);
        Storage::disk('local')->assertExists($payout->receipt_path);
        $this->assertDatabaseHas('wallet_transactions', [
            'wallet_id' => $wallet->id,
            'related_user_id' => $admin->id,
            'type' => 'debit',
            'amount' => '25000.00',
            'balance_after' => '20000.00',
            'description' => 'Teacher training fee payout',
        ]);
        $this->assertDatabaseHas('teacher_payouts', [
            'wallet_transaction_id' => WalletTransaction::query()
                ->where('wallet_id', $wallet->id)
                ->where('description', 'Teacher training fee payout')
                ->value('id'),
            'teacher_user_id' => $teacherUser->id,
            'parent_deposit_id' => $deposit->id,
            'training_code' => $deposit->training_code,
            'source_transaction_code' => $deposit->transaction_code,
            'payment_method' => 'bank_transfer',
            'amount' => '25000.00',
            'payment_date' => now()->toDateString(),
            'sender_account' => 'Admin payout account',
            'transaction_code' => $payoutTransactionCode,
            'receipt_path' => $payout->receipt_path,
            'notes' => 'Teacher monthly payout',
        ]);

        $this->actingAs($teacherUser)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee('Review Payout')
            ->assertSee('href="'.route('teacher.payouts.history').'"', false)
            ->assertSee('Teacher payout received')
            ->assertSee('You received 25,000.00 MMK for training '.$deposit->training_code)
            ->assertSee('Notifications, 1 unread', false);

        $this->actingAs($teacherUser)
            ->get(route('teacher.payouts.history'))
            ->assertOk()
            ->assertSee('Payout History')
            ->assertSee($deposit->training_code)
            ->assertSee($payoutTransactionCode)
            ->assertSee(route('teacher.payouts.receipt', $payout), false);

        $otherTeacherUser = $this->createTeacherUser();
        $otherTeacherUser->forceFill(['email_verified_at' => now()])->save();
        $this->createTeacherProfile($otherTeacherUser, []);
        $this->actingAs($otherTeacherUser)
            ->get(route('teacher.payouts.history'))
            ->assertOk()
            ->assertDontSee($payoutTransactionCode);
        $this->actingAs($otherTeacherUser)
            ->get(route('teacher.payouts.receipt', $payout))
            ->assertNotFound();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Notifications, 1 unread', false)
            ->assertSee('Teacher payout transferred')
            ->assertSee('You transferred 25,000.00 MMK to '.$teacherUser->teacherProfile->name)
            ->assertSee($deposit->training_code)
            ->assertSee($payoutTransactionCode);
    }

    public function test_admin_cannot_record_a_teacher_payout_before_the_five_day_hold_expires(): void
    {
        [$admin, $teacherUser, $wallet, $deposit] = $this->createTeacherWalletWithTrainingCredit(4);
        $wallet->created_at = now()->subDays(6);
        $wallet->save();

        $this->actingAs($admin)
            ->from(route('admin.teacher-payouts.create'))
            ->followingRedirects()
            ->post(route('admin.teacher-payouts.store'), [
                'teacher_user_id' => $teacherUser->id,
                'parent_deposit_id' => $deposit->id,
                'amount' => '1000.00',
                'payment_method' => 'kpay',
                'payment_date' => now()->toDateString(),
                'transaction_code' => 'PO-'.Str::upper(Str::random(10)),
            ])
            ->assertOk()
            ->assertSessionHasErrors('amount')
            ->assertSee('Only approved training fees held for at least 5 days can be paid.');

        $this->assertSame('45000.00', $wallet->fresh()->balance);
        $this->assertDatabaseMissing('wallet_transactions', [
            'wallet_id' => $wallet->id,
            'description' => 'Teacher training fee payout',
        ]);
        $this->assertSame(0, TeacherPayout::query()->count());
    }

    public function test_admin_cannot_record_a_teacher_payout_when_the_wallet_is_under_five_days_old(): void
    {
        [$admin, $teacherUser, $wallet, $deposit] = $this->createTeacherWalletWithTrainingCredit(6);
        $wallet->created_at = now()->subDays(4);
        $wallet->save();

        $this->actingAs($admin)
            ->get(route('admin.teacher-payouts.create'))
            ->assertOk()
            ->assertDontSee($teacherUser->teacherProfile->teacher_code);

        $this->actingAs($admin)
            ->from(route('admin.teacher-payouts.create'))
            ->followingRedirects()
            ->post(route('admin.teacher-payouts.store'), [
                'teacher_user_id' => $teacherUser->id,
                'parent_deposit_id' => $deposit->id,
                'amount' => '1000.00',
                'payment_method' => 'kpay',
                'payment_date' => now()->toDateString(),
                'transaction_code' => 'PO-'.Str::upper(Str::random(10)),
            ])
            ->assertOk()
            ->assertSessionHasErrors('teacher_user_id')
            ->assertSee('The teacher wallet must be at least 5 days old before payouts are allowed.');

        $this->assertSame('45000.00', $wallet->fresh()->balance);
        $this->assertSame(0, TeacherPayout::query()->count());
    }

    public function test_teacher_notification_menu_shows_unread_items_and_only_allows_the_owner_to_mark_them_read(): void
    {
        [$parent, $teacherUser, , $teacherRequest] = $this->createMatch();
        $notification = $teacherUser->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => TeacherRequestSelectedNotification::class,
            'data' => (new TeacherRequestSelectedNotification($teacherRequest))->toArray($teacherUser),
        ]);
        $parentNotification = $parent->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => TeacherSelectionStatusNotification::class,
            'data' => [
                'title' => 'Private parent notification',
                'message' => 'This notification belongs to another account.',
                'url' => route('parent.dashboard'),
            ],
        ]);

        $this->actingAs($teacherUser)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee('New teacher request')
            ->assertSee('A parent selected you for selection-test-subject tutoring.')
            ->assertSee('href="/teacher/parent/requests"', false)
            ->assertSee('Notifications, 1 unread')
            ->assertSee('Mark as read');

        $this->actingAs($teacherUser)
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect();

        $this->assertNotNull($notification->fresh()->read_at);

        $this->actingAs($teacherUser)
            ->post(route('notifications.read', $parentNotification->id))
            ->assertNotFound();

        $this->assertNull($parentNotification->fresh()->read_at);
    }

    public function test_parent_acceptance_confirmation_shows_their_teacher_response_and_contact_details(): void
    {
        [$parent, , $teacher, $teacherRequest] = $this->createMatch();
        $teacher->update([
            'phone' => '09987654321',
            'email' => 'teacher@example.test',
        ]);
        $teacherRequest->update([
            'selected_teacher_profile_id' => $teacher->id,
            'teacher_response_status' => 'accepted',
            'teacher_responded_at' => now(),
            'training_code' => sprintf('HS-TR-%08d', $teacherRequest->id),
        ]);
        $otherParentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $otherRequest = $teacherRequest->replicate();
        $otherRequest->user_id = User::factory()->create(['user_role_id' => $otherParentRole->id])->id;
        $otherRequest->name = 'Another Parent';
        $otherRequest->training_code = null;
        $otherRequest->save();

        $this->actingAs($parent)
            ->get(route('parent.teacher.acceptance.confirm'))
            ->assertOk()
            ->assertSee('Selection Test Teacher')
            ->assertSee('Accepted')
            ->assertSee('09987654321')
            ->assertSee('teacher@example.test')
            ->assertSee(sprintf('HS-TR-%08d', $teacherRequest->id))
            ->assertDontSee('Another Parent');
    }

    public function test_parent_deposit_setup_shows_only_accepted_training_codes(): void
    {
        [$parent, $teacherUser, $teacher, $teacherRequest] = $this->createMatch();
        $trainingCode = sprintf('HS-TR-%08d', $teacherRequest->id);
        $teacherRequest->update([
            'teacher_response_status' => 'accepted',
            'training_code' => $trainingCode,
            'selected_teacher_profile_id' => $teacher->id,
        ]);
        $otherParent = User::factory()->create(['user_role_id' => $parent->user_role_id]);
        $otherParentRequest = $teacherRequest->replicate();
        $otherParentRequest->user_id = $otherParent->id;
        $otherParentRequest->training_code = null;
        $otherParentRequest->save();
        $otherParentTrainingCode = sprintf('HS-TR-%08d', $otherParentRequest->id);
        $otherParentRequest->update(['training_code' => $otherParentTrainingCode]);

        $this->actingAs($parent)
            ->get(route('parent.deposit.setup'))
            ->assertOk()
            ->assertSee($trainingCode)
            ->assertDontSee($otherParentTrainingCode)
            ->assertSee('Use the accepted training code as your payment reference.')
            ->assertSee('Selection Test Subject')
            ->assertSee('Selection Test Teacher')
            ->assertSee('KPay')
            ->assertSee('CB Pay')
            ->assertSee('AYA Pay')
            ->assertSee('Bank transfer');
    }

    public function test_parent_dashboard_shows_only_their_payment_history_and_training_codes(): void
    {
        [$parent, $teacherRequest, $deposit] = $this->createPendingParentDeposit();
        $teacher = TeacherProfile::query()
            ->where('name', 'Selection Test Teacher')
            ->firstOrFail();
        $teacherRequest->update(['selected_teacher_profile_id' => $teacher->id]);
        $deposit->update(['status' => 'approved']);

        $otherParent = User::factory()->create(['user_role_id' => $parent->user_role_id]);
        $otherRequest = $teacherRequest->replicate();
        $otherRequest->user_id = $otherParent->id;
        $otherRequest->email = $otherParent->email;
        $otherRequest->training_code = null;
        $otherRequest->save();
        $otherTrainingCode = sprintf('HS-TR-%08d', $otherRequest->id);
        $otherRequest->update(['training_code' => $otherTrainingCode]);

        $otherDeposit = $deposit->replicate();
        $otherDeposit->user_id = $otherParent->id;
        $otherDeposit->teacher_request_id = $otherRequest->id;
        $otherDeposit->training_code = $otherTrainingCode;
        $otherDeposit->transaction_code = 'KP-'.Str::upper(Str::random(10));
        $otherDeposit->save();

        $this->actingAs($parent)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee($deposit->training_code)
            ->assertSee('Selection Test Teacher')
            ->assertSee('Selection Test Subject')
            ->assertSee('50,000.00 ကျပ်')
            ->assertSee('✓ ပေးဆောင်ပြီး')
            ->assertDontSee($otherDeposit->training_code);
    }

    public function test_parent_can_submit_a_deposit_for_their_accepted_training(): void
    {
        Storage::fake('local');
        [$parent, , , $teacherRequest] = $this->createMatch();
        $trainingCode = sprintf('HS-TR-%08d', $teacherRequest->id);
        $teacherRequest->update([
            'teacher_response_status' => 'accepted',
            'training_code' => $trainingCode,
        ]);

        $this->actingAs($parent)
            ->post(route('parent.deposit.store'), [
                'training_code' => $trainingCode,
                'payment_method' => 'kpay',
                'amount' => '50000.00',
                'payment_date' => now()->toDateString(),
                'sender_account' => '09123456789',
                'transaction_code' => 'KP-123456',
                'receipt' => UploadedFile::fake()->create('receipt.pdf', 10, 'application/pdf'),
                'notes' => 'First deposit',
            ])
            ->assertRedirect(route('parent.deposit.setup'))
            ->assertSessionHas('success');

        $deposit = ParentDeposit::query()->firstOrFail();
        $this->assertSame($parent->id, $deposit->user_id);
        $this->assertSame($teacherRequest->id, $deposit->teacher_request_id);
        $this->assertSame($trainingCode, $deposit->training_code);
        $this->assertSame('pending', $deposit->status);
        $this->assertSame('KP-123456', $deposit->transaction_code);
        Storage::disk('local')->assertExists($deposit->receipt_path);
    }

    public function test_parent_cannot_submit_a_deposit_for_another_parents_training(): void
    {
        [$parent, , , $teacherRequest] = $this->createMatch();
        $teacherRequest->update([
            'teacher_response_status' => 'accepted',
            'training_code' => sprintf('HS-TR-%08d', $teacherRequest->id),
        ]);
        $otherParent = User::factory()->create(['user_role_id' => $parent->user_role_id]);
        $otherParentRequest = $teacherRequest->replicate();
        $otherParentRequest->user_id = $otherParent->id;
        $otherParentRequest->training_code = null;
        $otherParentRequest->save();
        $otherParentTrainingCode = sprintf('HS-TR-%08d', $otherParentRequest->id);
        $otherParentRequest->update(['training_code' => $otherParentTrainingCode]);

        $this->actingAs($parent)
            ->post(route('parent.deposit.store'), [
                'training_code' => $otherParentTrainingCode,
                'payment_method' => 'kpay',
                'amount' => '50000',
                'payment_date' => now()->toDateString(),
                'transaction_code' => 'KP-123456',
            ])
            ->assertNotFound();

        $this->assertDatabaseCount('parent_deposits', 0);
    }

    public function test_admin_can_view_and_filter_parent_deposits(): void
    {
        Storage::fake('local');
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        [$parent, , $deposit] = $this->createPendingParentDeposit();
        $parent->update(['name' => 'Deposit Review Parent']);
        $receiptPath = UploadedFile::fake()->image('deposit.png')
            ->store('parent-deposit-receipts', 'local');
        $deposit->update(['receipt_path' => $receiptPath]);

        $this->actingAs($admin)
            ->get(route('admin.payment.verification.list', ['q' => $deposit->transaction_code]))
            ->assertOk()
            ->assertSee('Deposit Review Parent')
            ->assertSee($deposit->transaction_code)
            ->assertSee($deposit->training_code)
            ->assertSee('Approve')
            ->assertSee('Reject')
            ->assertSee(route('admin.parent-deposits.receipt', $deposit), false)
            ->assertSee('data-receipt-type="png"', false)
            ->assertDontSee('TXN-10234');

        $receiptResponse = $this->actingAs($admin)
            ->get(route('admin.parent-deposits.receipt', $deposit))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->assertStringStartsWith(
            'inline;',
            $receiptResponse->headers->get('Content-Disposition'),
        );
    }

    public function test_teacher_must_approve_a_parent_deposit_before_admin_verification(): void
    {
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        [, $teacherRequest, $approvedDeposit] = $this->createPendingParentDeposit();
        $teacherUser = $teacherRequest->selectedTeacher->user;
        $rejectedDeposit = $approvedDeposit->replicate();
        $rejectedDeposit->transaction_code = 'KP-'.Str::upper(Str::random(10));
        $rejectedDeposit->save();

        $this->actingAs($admin)
            ->from(route('admin.payment.verification.list'))
            ->patch(route('admin.parent-deposits.review', $approvedDeposit), ['status' => 'approved'])
            ->assertSessionHasErrors('deposit');
        $this->assertSame('pending', $approvedDeposit->fresh()->status);

        $this->actingAs($teacherUser)
            ->from(route('teacher.payment.verification.list'))
            ->patch(route('teacher.parent-deposits.approve', $approvedDeposit))
            ->assertRedirect(route('teacher.payment.verification.list'))
            ->assertSessionHas('success');

        $this->assertSame('teacher_approved', $approvedDeposit->fresh()->status);
        $this->assertSame($teacherUser->id, $approvedDeposit->fresh()->teacher_approved_by);
        $this->assertNotNull($approvedDeposit->fresh()->teacher_approved_at);
        $this->assertDatabaseCount('wallet_transactions', 0);
        $rejectedDeposit->update([
            'status' => 'teacher_approved',
            'teacher_approved_by' => $teacherUser->id,
            'teacher_approved_at' => now(),
        ]);

        $this->actingAs($admin)
            ->from(route('admin.payment.verification.list'))
            ->patch(route('admin.parent-deposits.review', $approvedDeposit), ['status' => 'approved'])
            ->assertRedirect(route('admin.payment.verification.list'))
            ->assertSessionHas('success');

        $this->assertSame('approved', $approvedDeposit->fresh()->status);
        $this->assertSame($admin->id, $approvedDeposit->fresh()->verified_by);
        $this->assertNotNull($approvedDeposit->fresh()->verified_at);
        $this->assertDatabaseHas('wallets', [
            'user_id' => $admin->id,
            'balance' => '5000.00',
        ]);
        $this->assertDatabaseHas('wallets', [
            'user_id' => $approvedDeposit->teacherRequest->selectedTeacher->user_id,
            'balance' => '45000.00',
        ]);
        $this->assertDatabaseHas('wallets', [
            'user_id' => $approvedDeposit->user_id,
            'balance' => '0.00',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.payment.verification.list'))
            ->patch(route('admin.parent-deposits.review', $approvedDeposit), ['status' => 'rejected'])
            ->assertSessionHasErrors('deposit');
        $this->assertSame('approved', $approvedDeposit->fresh()->status);

        $this->actingAs($admin)
            ->from(route('admin.payment.verification.list'))
            ->patch(route('admin.parent-deposits.review', $rejectedDeposit), ['status' => 'rejected'])
            ->assertRedirect(route('admin.payment.verification.list'))
            ->assertSessionHas('success');

        $this->assertSame('rejected', $rejectedDeposit->fresh()->status);
        $this->assertSame($admin->id, $rejectedDeposit->fresh()->verified_by);
    }

    public function test_non_admin_cannot_review_a_parent_deposit(): void
    {
        [$parent, , $deposit] = $this->createPendingParentDeposit();

        $this->actingAs($parent)
            ->patch(route('admin.parent-deposits.review', $deposit), ['status' => 'approved'])
            ->assertForbidden();

        $this->assertSame('pending', $deposit->fresh()->status);
    }

    public function test_deposit_submission_and_review_appear_in_activity_and_notification_menus(): void
    {
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        [$parent, $teacherUser, $teacher, $teacherRequest] = $this->createMatch();
        $trainingCode = sprintf('HS-TR-%08d', $teacherRequest->id);
        $teacherRequest->update([
            'teacher_response_status' => 'accepted',
            'training_code' => $trainingCode,
            'selected_teacher_profile_id' => $teacher->id,
        ]);
        $transactionCode = 'KP-'.Str::upper(Str::random(10));

        $this->actingAs($parent)
            ->post(route('parent.deposit.store'), [
                'training_code' => $trainingCode,
                'payment_method' => 'kpay',
                'amount' => '50000',
                'payment_date' => now()->toDateString(),
                'transaction_code' => $transactionCode,
            ])
            ->assertRedirect(route('parent.deposit.setup'));

        $parentSubmissionNotification = $parent->notifications()->latest()->firstOrFail();
        $this->assertSame('Deposit submitted', $parentSubmissionNotification->data['title']);
        $this->assertSame(route('parent.dashboard', [], false), $parentSubmissionNotification->data['url']);

        $submissionNotification = $admin->notifications()->latest()->firstOrFail();
        $this->assertSame('New parent deposit', $submissionNotification->data['title']);
        $this->assertSame(
            route('admin.payment.verification.list', ['q' => $transactionCode], false),
            $submissionNotification->data['url'],
        );
        $teacherSubmissionNotification = $teacherUser->notifications()->latest()->firstOrFail();
        $this->assertSame('Training payment needs approval', $teacherSubmissionNotification->data['title']);

        $deposit = ParentDeposit::query()->firstOrFail();
        $this->actingAs($parent)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee('Deposit submitted')
            ->assertSee('Notifications, 1 unread', false)
            ->assertSee('awaiting teacher approval');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('New parent deposit')
            ->assertSee('Notifications, 1 unread', false)
            ->assertSee($trainingCode)
            ->assertSee('awaiting teacher approval');

        $this->actingAs($teacherUser)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee('submitted a 50,000.00 MMK payment for your training.')
            ->assertSee($trainingCode)
            ->assertSee('Payment submitted');

        $this->actingAs($teacherUser)
            ->from(route('teacher.payment.verification.list'))
            ->patch(route('teacher.parent-deposits.approve', $deposit))
            ->assertSessionHas('success');
        $this->assertSame('teacher_approved', $deposit->fresh()->status);

        $this->actingAs($teacherUser)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee('You approved')
            ->assertSee('Teacher approved')
            ->assertSee($trainingCode);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('approved '.$parent->name)
            ->assertSee('Teacher approved')
            ->assertSee($trainingCode);

        $this->actingAs($parent)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee('approved by teacher, awaiting admin verification')
            ->assertSee($trainingCode);

        $this->actingAs($admin)
            ->from(route('admin.payment.verification.list'))
            ->patch(route('admin.parent-deposits.review', $deposit), ['status' => 'approved'])
            ->assertSessionHas('success');

        $reviewNotification = $parent->notifications()->latest()->firstOrFail();
        $this->assertSame('Deposit approved', $reviewNotification->data['title']);
        $this->assertSame(route('parent.dashboard', [], false), $reviewNotification->data['url']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('verified '.$parent->name)
            ->assertSee('Admin verified')
            ->assertSee($trainingCode);

        $this->actingAs($teacherUser)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee('verified '.$parent->name)
            ->assertSee('Admin verified')
            ->assertSee($trainingCode);

        $this->actingAs($parent)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee('Deposit approved')
            ->assertSee($trainingCode)
            ->assertSee('approved by teacher, awaiting admin verification')
            ->assertSee('approved by admin');
    }

    public function test_teacher_cannot_respond_to_a_request_selected_for_another_teacher(): void
    {
        [$parent, , $selectedTeacher, $teacherRequest] = $this->createMatch();
        $otherTeacherUser = $this->createTeacherUser();
        $otherTeacher = $this->createTeacherProfile($otherTeacherUser, $selectedTeacher->preferred_subject_ids);
        $teacherRequest->update([
            'selected_teacher_profile_id' => $selectedTeacher->id,
            'teacher_response_status' => 'pending',
        ]);

        $this->actingAs($otherTeacherUser)
            ->patch(route('teacher.parent.requests.accept', $teacherRequest))
            ->assertNotFound();

        $this->assertSame('pending', $teacherRequest->fresh()->teacher_response_status);
        $this->assertNotSame($selectedTeacher->id, $otherTeacher->id);
    }

    public function test_parent_cannot_choose_a_teacher_outside_the_matches(): void
    {
        [$parent, , , $teacherRequest] = $this->createMatch();
        $unmatchedTeacherUser = $this->createTeacherUser();
        $unmatchedTeacher = $this->createTeacherProfile($unmatchedTeacherUser, []);

        $this->actingAs($parent)
            ->post(route('parent.teacher_requests.choose', [$teacherRequest, $unmatchedTeacher]))
            ->assertNotFound();

        $this->assertNull($teacherRequest->fresh()->selected_teacher_profile_id);
    }

    public function test_parent_cannot_choose_a_teacher_until_admin_approves_the_request(): void
    {
        [$parent, , $teacher, $teacherRequest] = $this->createMatch();
        $teacherRequest->update(['status' => 'pending']);

        $this->actingAs($parent)
            ->post(route('parent.teacher_requests.choose', [$teacherRequest, $teacher]))
            ->assertForbidden();

        $this->assertNull($teacherRequest->fresh()->selected_teacher_profile_id);
    }

    public function test_parent_cannot_choose_a_teacher_for_another_parents_request(): void
    {
        [$owner, , $teacher, $teacherRequest] = $this->createMatch();
        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $otherParent = User::factory()->create(['user_role_id' => $parentRole->id]);

        $this->actingAs($otherParent)
            ->post(route('parent.teacher_requests.choose', [$teacherRequest, $teacher]))
            ->assertNotFound();

        $this->assertSame($owner->id, $teacherRequest->fresh()->user_id);
        $this->assertNull($teacherRequest->fresh()->selected_teacher_profile_id);
    }

    public function test_parent_can_choose_another_teacher_after_the_first_declines(): void
    {
        Notification::fake();
        [$parent, , $firstTeacher, $teacherRequest] = $this->createMatch();
        $secondTeacherUser = $this->createTeacherUser();
        $secondTeacher = $this->createTeacherProfile($secondTeacherUser, $firstTeacher->preferred_subject_ids);
        $teacherRequest->update([
            'selected_teacher_profile_id' => $firstTeacher->id,
            'teacher_response_status' => 'declined',
        ]);

        $this->actingAs($parent)
            ->post(route('parent.teacher_requests.choose', [$teacherRequest, $secondTeacher]))
            ->assertRedirect();

        $this->assertSame($secondTeacher->id, $teacherRequest->fresh()->selected_teacher_profile_id);
        $this->assertSame('pending', $teacherRequest->fresh()->teacher_response_status);
        Notification::assertSentTo($secondTeacherUser, TeacherRequestSelectedNotification::class);
    }

    private function createMatch(): array
    {
        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $parent = User::factory()->create(['user_role_id' => $parentRole->id]);
        $teacherUser = $this->createTeacherUser();
        $location = $this->createLocation();
        $subjectId = DB::table('subjects')->insertGetId([
            'slug' => 'selection-test-subject',
            'name' => 'Selection Test Subject',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('classes')->insert([
            'slug' => 'selection-test-class',
            'name' => 'Selection Test Class',
            'group_id' => null,
            'sort_order' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $teacher = $this->createTeacherProfile($teacherUser, [$subjectId], $location);
        $teacherRequest = TeacherRequest::query()->create([
            'user_id' => $parent->id,
            'subject' => 'selection-test-subject',
            'class' => 'selection-test-class',
            'gender' => 'other',
            'student_count' => 1,
            'teaching_mode' => 'online',
            'city_id' => $location[0],
            'township_id' => $location[1],
            'name' => 'Selection Test Parent',
            'phone' => '09123456789',
            'email' => $parent->email,
            'address' => 'Test address',
            'teaching_days' => 'Saturday',
            'teaching_time' => '10 AM',
            'status' => 'approved',
        ]);

        return [$parent, $teacherUser, $teacher, $teacherRequest];
    }

    private function createPendingParentDeposit(): array
    {
        [$parent, , $teacher, $teacherRequest] = $this->createMatch();
        $trainingCode = sprintf('HS-TR-%08d', $teacherRequest->id);
        $teacherRequest->update([
            'teacher_response_status' => 'accepted',
            'training_code' => $trainingCode,
            'selected_teacher_profile_id' => $teacher->id,
        ]);

        $deposit = ParentDeposit::query()->create([
            'user_id' => $parent->id,
            'teacher_request_id' => $teacherRequest->id,
            'training_code' => $trainingCode,
            'payment_method' => 'kpay',
            'amount' => '50000.00',
            'payment_date' => now()->toDateString(),
            'transaction_code' => 'KP-'.Str::upper(Str::random(10)),
            'status' => 'pending',
        ]);

        return [$parent, $teacherRequest, $deposit];
    }

    private function createTeacherWalletWithTrainingCredit(int $ageInDays): array
    {
        [, $teacherRequest, $deposit] = $this->createPendingParentDeposit();
        $teacherUser = $teacherRequest->selectedTeacher->user;
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        $deposit->update([
            'status' => 'approved',
            'teacher_approved_by' => $teacherUser->id,
            'teacher_approved_at' => now()->subDays($ageInDays),
            'verified_by' => $admin->id,
            'verified_at' => now()->subDays($ageInDays),
        ]);
        $wallet = Wallet::query()->create([
            'user_id' => $teacherUser->id,
            'balance' => '45000.00',
        ]);
        $wallet->created_at = now()->subDays($ageInDays);
        $wallet->save();
        $trainingCredit = WalletTransaction::query()->create([
            'wallet_id' => $wallet->id,
            'related_user_id' => $deposit->user_id,
            'parent_deposit_id' => $deposit->id,
            'type' => 'credit',
            'amount' => '45000.00',
            'balance_after' => '45000.00',
            'description' => '90% training fee',
        ]);
        $trainingCredit->created_at = now()->subDays($ageInDays);
        $trainingCredit->save();

        return [$admin, $teacherUser, $wallet, $deposit];
    }

    private function createTeacherUser(): User
    {
        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();

        return User::factory()->create(['user_role_id' => $teacherRole->id]);
    }

    private function createTeacherProfile(User $user, array $subjectIds, ?array $location = null): TeacherProfile
    {
        $location ??= $this->createLocation();

        return TeacherProfile::query()->create([
            'user_id' => $user->id,
            'name' => 'Selection Test Teacher',
            'city_id' => $location[0],
            'township_id' => $location[1],
            'preferred_subject_ids' => $subjectIds,
            'preferred_class_ids' => [],
            'preferred_township_ids' => [],
            'teaching_modes' => ['online'],
            'status' => 'approved',
            'annual_membership_expires_at' => today()->addYearNoOverflow(),
        ]);
    }

    private function createLocation(): array
    {
        $cityId = DB::table('cities')->insertGetId([
            'name' => 'Selection Test City',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $townshipId = DB::table('townships')->insertGetId([
            'city_id' => $cityId,
            'name' => 'Selection Test Township',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [$cityId, $townshipId];
    }
}
