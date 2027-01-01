<?php

namespace Tests\Feature;

use App\Models\TeacherMembershipPayment;
use App\Models\TeacherProfile;
use App\Models\User;
use App\Models\UserRole;
use App\Notifications\TeacherMembershipPaymentReviewedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeacherMembershipPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_annual_membership_validity_check_handles_active_expired_and_unpaid_profiles(): void
    {
        $profile = new TeacherProfile(['annual_membership_expires_at' => today()]);

        $this->assertTrue($profile->hasActiveAnnualMembership());
        $this->assertFalse($profile->isAnnualMembershipExpired());

        $profile->annual_membership_expires_at = today()->subDay();
        $this->assertFalse($profile->hasActiveAnnualMembership());
        $this->assertTrue($profile->isAnnualMembershipExpired());

        $profile->annual_membership_expires_at = null;
        $this->assertFalse($profile->hasActiveAnnualMembership());
        $this->assertFalse($profile->isAnnualMembershipExpired());
    }

    public function test_teacher_submits_fixed_annual_fee_and_cannot_create_duplicate_pending_payment(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $profile = TeacherProfile::query()->create([
            'user_id' => $user->id,
            'name' => 'Annual Fee Applicant',
            'status' => 'pending',
        ]);
        $submission = [
            'payment_method' => 'kpay',
            'payment_date' => today()->toDateString(),
            'transaction_code' => 'ANNUAL-FEE-001',
            'amount' => 1,
            'receipt' => UploadedFile::fake()->create('receipt.pdf', 10, 'application/pdf'),
        ];

        $this->actingAs($user)
            ->post(route('teacher.membership-payments.store'), $submission)
            ->assertRedirect(route('teacher.profile.detail'))
            ->assertSessionHas('success');

        $payment = TeacherMembershipPayment::query()->sole();
        $this->assertSame('10000.00', $payment->amount);
        $this->assertSame('pending', $payment->status);
        Storage::disk('local')->assertExists($payment->receipt_path);
        $this->actingAs($user)
            ->get(route('teacher.profile.detail'))
            ->assertOk()
            ->assertSee('Annual teacher membership')
            ->assertSee('awaiting admin verification');

        $this->actingAs($user)
            ->post(route('teacher.membership-payments.store'), $submission)
            ->assertSessionHasErrors('payment');

        $this->assertDatabaseCount('teacher_membership_payments', 1);
    }

    public function test_admin_verification_activates_membership_before_application_approval(): void
    {
        Storage::fake('local');
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        $applicant = User::factory()->create();
        $profile = TeacherProfile::query()->create([
            'user_id' => $applicant->id,
            'name' => 'Annual Fee Applicant',
            'status' => 'pending',
        ]);
        $receiptPath = UploadedFile::fake()->create('annual-fee.pdf', 10, 'application/pdf')
            ->store('teacher-membership-receipts', 'local');
        $payment = TeacherMembershipPayment::query()->create([
            'teacher_profile_id' => $profile->id,
            'user_id' => $applicant->id,
            'payment_method' => 'bank_transfer',
            'amount' => 10000,
            'payment_date' => today(),
            'transaction_code' => 'ANNUAL-FEE-002',
            'receipt_path' => $receiptPath,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.teachers.approve', $profile))
            ->assertSessionHasErrors('membership');
        $this->assertSame('pending', $profile->fresh()->status);

        $this->actingAs($admin)
            ->patch(route('admin.teacher-membership-payments.review', $payment), ['status' => 'approved'])
            ->assertSessionHas('success');

        $this->assertSame(today()->addYearNoOverflow()->toDateString(), $profile->fresh()->annual_membership_expires_at->toDateString());
        $this->assertSame('approved', $payment->fresh()->status);
        $notification = $applicant->notifications()
            ->where('type', TeacherMembershipPaymentReviewedNotification::class)
            ->firstOrFail();
        $this->assertSame('Annual membership payment approved', $notification->data['title']);
        $this->assertSame(route('teacher.profile.detail', [], false), $notification->data['url']);
        $this->actingAs($applicant)
            ->get(route('teacher.profile.detail'))
            ->assertOk()
            ->assertSee('Annual membership payment approved')
            ->assertSee('Notifications, 1 unread')
            ->assertDontSee('Annual teacher membership')
            ->assertDontSee('Submit payment for verification');
        $feed = $this->actingAs($applicant)
            ->getJson(route('notifications.feed'))
            ->assertOk()
            ->assertJsonPath('unreadCount', 1);
        $this->assertStringContainsString('Annual membership payment approved', $feed->json('html'));

        $this->actingAs($admin)
            ->patch(route('admin.teachers.approve', $profile))
            ->assertSessionHas('success', 'Teacher application approved successfully.');

        $this->assertSame('approved', $profile->fresh()->status);
        $this->assertSame($teacherRole->id, $applicant->fresh()->user_role_id);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('ANNUAL-FEE-002')
            ->assertSee('approved');

        $this->actingAs($applicant)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee('ANNUAL-FEE-002')
            ->assertSee('approved');
    }

    public function test_admin_can_open_membership_receipt_in_a_new_tab(): void
    {
        Storage::fake('local');
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        $applicant = User::factory()->create();
        $profile = TeacherProfile::query()->create([
            'user_id' => $applicant->id,
            'name' => 'Receipt Applicant',
            'status' => 'pending',
        ]);
        $receiptPath = UploadedFile::fake()->create('annual-fee.pdf', 10, 'application/pdf')
            ->store('teacher-membership-receipts', 'local');
        $payment = TeacherMembershipPayment::query()->create([
            'teacher_profile_id' => $profile->id,
            'user_id' => $applicant->id,
            'payment_method' => 'bank_transfer',
            'amount' => 10000,
            'payment_date' => today(),
            'transaction_code' => 'ANNUAL-FEE-RECEIPT',
            'receipt_path' => $receiptPath,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.teachers.show', $profile))
            ->assertOk()
            ->assertSee('Open receipt')
            ->assertSee('target="_blank"', false)
            ->assertSee('rel="noopener noreferrer"', false);

        $response = $this->actingAs($admin)
            ->get(route('admin.teacher-membership-payments.receipt', $payment));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('inline;', $response->headers->get('Content-Disposition'));
    }

    public function test_notification_feed_backfills_missing_notification_for_reviewed_membership_payment(): void
    {
        $applicant = User::factory()->create();
        $profile = TeacherProfile::query()->create([
            'user_id' => $applicant->id,
            'name' => 'Previously Approved Applicant',
            'status' => 'pending',
        ]);
        TeacherMembershipPayment::query()->create([
            'teacher_profile_id' => $profile->id,
            'user_id' => $applicant->id,
            'payment_method' => 'bank_transfer',
            'amount' => 10000,
            'payment_date' => today(),
            'transaction_code' => 'ANNUAL-FEE-LEGACY',
            'receipt_path' => 'teacher-membership-receipts/legacy.pdf',
            'status' => 'approved',
            'reviewed_at' => now(),
        ]);

        $feed = $this->actingAs($applicant)
            ->getJson(route('notifications.feed'))
            ->assertOk()
            ->assertJsonPath('unreadCount', 1);
        $this->assertStringContainsString('Annual membership payment approved', $feed->json('html'));
        $this->assertSame(
            1,
            $applicant->notifications()
                ->where('type', TeacherMembershipPaymentReviewedNotification::class)
                ->count(),
        );

        $this->actingAs($applicant)
            ->get(route('teacher.profile.detail'))
            ->assertOk()
            ->assertSee('Annual membership payment approved')
            ->assertSee('Notifications, 1 unread');
        $this->getJson(route('notifications.feed'))->assertOk()->assertJsonPath('unreadCount', 1);
        $this->assertSame(
            1,
            $applicant->notifications()
                ->where('type', TeacherMembershipPaymentReviewedNotification::class)
                ->count(),
        );
    }

    public function test_membership_renewal_extends_from_current_expiration(): void
    {
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        $applicant = User::factory()->create();
        $expiration = today()->addMonths(4);
        $profile = TeacherProfile::query()->create([
            'user_id' => $applicant->id,
            'name' => 'Renewing Teacher',
            'status' => 'approved',
            'annual_membership_expires_at' => $expiration,
        ]);
        $payment = TeacherMembershipPayment::query()->create([
            'teacher_profile_id' => $profile->id,
            'user_id' => $applicant->id,
            'payment_method' => 'kpay',
            'amount' => 10000,
            'payment_date' => today(),
            'transaction_code' => 'ANNUAL-FEE-003',
            'receipt_path' => 'teacher-membership-receipts/receipt.pdf',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.teacher-membership-payments.review', $payment), ['status' => 'approved'])
            ->assertSessionHas('success');

        $this->assertSame(
            $expiration->addYearNoOverflow()->toDateString(),
            $profile->fresh()->annual_membership_expires_at->toDateString(),
        );
    }
}
