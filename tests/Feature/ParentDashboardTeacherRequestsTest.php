<?php

namespace Tests\Feature;

use App\Models\ParentProfile;
use App\Models\TeacherProfile;
use App\Models\TeacherRequest;
use App\Models\User;
use App\Models\UserRole;
use App\Notifications\TeacherRequestSubmittedNotification;
use App\Notifications\TrainingFeeAgreedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ParentDashboardTeacherRequestsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_only_the_signed_in_parents_request_count_and_recent_requests(): void
    {
        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $parent = User::factory()->create(['user_role_id' => $parentRole->id]);
        $otherParent = User::factory()->create(['user_role_id' => $parentRole->id]);
        $location = $this->createRequestLocation();
        $this->createRequest($parent, $location, 'Parent Algebra Request');
        $this->createRequest($parent, $location, 'Parent Science Request', 'approved');
        $this->createRequest($otherParent, $location, 'Other Parent Request');

        $this->actingAs($parent)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertViewHas('totalRequests', 2)
            ->assertViewHas('pendingRequests', 1)
            ->assertViewHas('approvedRequests', 1)
            ->assertViewHas('recentTeacherRequests', fn ($requests) => $requests->count() === 2
                && $requests->every(fn ($request) => in_array($request->name, [
                    'Parent Algebra Request',
                    'Parent Science Request',
                ], true)))
            ->assertSee('Dashboard Test Subject')
            ->assertSee('You submitted a request for Dashboard Test Subject.')
            ->assertSee('Awaiting admin approval')
            ->assertSee('Dashboard Test Class')
            ->assertSee('ပေးဆောင်မှုမှတ်တမ်း မရှိသေးပါ။');
    }

    public function test_parent_can_edit_a_request_waiting_for_admin_approval(): void
    {
        Notification::fake();
        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $parent = User::factory()->create(['user_role_id' => $parentRole->id]);
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        [$cityId, $townshipId] = $this->createRequestLocation();
        ParentProfile::query()->create([
            'user_id' => $parent->id,
            'name' => 'Original Parent',
            'phone' => '09123456789',
            'email' => $parent->email,
            'address' => 'Parent profile address',
            'region' => 'Dashboard Test City',
            'township' => 'Dashboard Test Township',
            'latitude' => '16.8409000',
            'longitude' => '96.1735000',
        ]);
        $teacherRequest = $this->createRequest($parent, [$cityId, $townshipId], 'Original Request');

        $this->actingAs($parent)
            ->get(route('parent.teacher_requests.edit', $teacherRequest))
            ->assertOk()
            ->assertSee('Original Request')
            ->assertSee('value="16.8409000"', false)
            ->assertSee('value="96.1735000"', false)
            ->assertSee('Use saved parent location')
            ->assertSee('Choose the request location on the map')
            ->assertSee('name="parent_proposed_monthly_fee"', false)
            ->assertDontSee('name="budget"', false)
            ->assertSee('Save changes');

        $this->actingAs($parent)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee('Edit request');

        $this->actingAs($parent)
            ->post(route('parent.teacher_requests.update', $teacherRequest), [
                'subject' => 'dashboard-test-subject',
                'class' => 'dashboard-test-class',
                'gender' => 'other',
                'student_count' => 2,
                'hours_per_day' => 1.5,
                'teaching_mode' => 'online',
                'city_id' => $cityId,
                'township_id' => $townshipId,
                'name' => 'Updated Request',
                'phone' => '09123456789',
                'email' => $parent->email,
                'address' => 'Updated address',
                'latitude' => '16.8510000',
                'longitude' => '96.2210000',
                'teaching_days' => 'Sunday',
                'teaching_time' => '11 AM',
                'notes' => 'Updated notes',
            ])
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHas('success', 'Training request updated.');

        $this->assertDatabaseHas('teacher_requests', [
            'id' => $teacherRequest->id,
            'user_id' => $parent->id,
            'name' => 'Updated Request',
            'student_count' => 2,
            'teaching_days' => 'Sunday',
            'latitude' => '16.8510000',
            'longitude' => '96.2210000',
            'status' => 'pending',
            'selected_teacher_profile_id' => null,
        ]);

        Notification::assertSentTo(
            $admin,
            TeacherRequestSubmittedNotification::class,
            fn (TeacherRequestSubmittedNotification $notification): bool => $notification->toArray($admin)['title'] === 'Parent resubmitted training request',
        );
    }

    public function test_parent_cannot_edit_a_request_after_admin_approval(): void
    {
        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $parent = User::factory()->create(['user_role_id' => $parentRole->id]);
        $teacherRequest = $this->createRequest($parent, $this->createRequestLocation(), 'Approved Request', 'approved');

        $this->actingAs($parent)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertDontSee(route('parent.teacher_requests.edit', $teacherRequest), false);

        $this->get(route('parent.teacher_requests.edit', $teacherRequest))
            ->assertForbidden();

        $this->post(route('parent.teacher_requests.update', $teacherRequest))
            ->assertForbidden();
    }

    public function test_parent_profile_location_is_saved_from_the_same_coordinates_used_by_requests(): void
    {
        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $parent = User::factory()->create(['user_role_id' => $parentRole->id]);
        $this->createRequestLocation();

        $this->actingAs($parent)
            ->get(route('parent.profile.settings'))
            ->assertOk()
            ->assertSee('name="latitude" id="latitude" value=""', false)
            ->assertSee('name="longitude" id="longitude" value=""', false);

        $this->actingAs($parent)
            ->put(route('parent.profile.update'), [
                'name' => 'Parent Location Test',
                'phone' => '09123456789',
                'email' => $parent->email,
                'address' => 'Parent test address',
                'region' => 'Dashboard Test City',
                'township' => 'Dashboard Test Township',
                'latitude' => '16.8409000',
                'longitude' => '96.1735000',
                'google_map_location' => 'https://www.google.com/maps/search/?api=1&query=1%2C2',
            ])
            ->assertRedirect(route('parent.dashboard'));

        $this->assertDatabaseHas('parent_profiles', [
            'user_id' => $parent->id,
            'latitude' => '16.8409000',
            'longitude' => '96.1735000',
            'google_map_location' => 'https://www.google.com/maps/search/?api=1&query=16.8409000%2C96.1735000',
        ]);
    }

    public function test_parent_can_find_approved_teachers_ranked_for_their_request(): void
    {
        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $parent = User::factory()->create(['user_role_id' => $parentRole->id]);
        $location = $this->createRequestLocation();
        $request = $this->createRequest($parent, $location, 'Parent Algebra Request', 'approved');
        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();
        $teacherUser = User::factory()->create(['user_role_id' => $teacherRole->id]);
        $teacher = TeacherProfile::query()->create([
            'user_id' => $teacherUser->id,
            'name' => 'Matching Teacher',
            'city_id' => $location[0],
            'township_id' => $location[1],
            'preferred_subject_ids' => [DB::table('subjects')->where('slug', 'dashboard-test-subject')->value('id')],
            'preferred_class_ids' => [DB::table('classes')->where('slug', 'dashboard-test-class')->value('id')],
            'preferred_township_ids' => [$location[1]],
            'teaching_modes' => ['online'],
            'status' => 'approved',
            'annual_membership_expires_at' => today()->addYearNoOverflow(),
        ]);

        $this->actingAs($parent)
            ->get(route('parent.teacher_requests.matches', $request))
            ->assertOk()
            ->assertSee('Matching Teacher')
            ->assertViewHas('teachers', fn ($teachers) => $teachers->contains(
                fn (TeacherProfile $match) => $match->id === $teacher->id && $match->match_score === 100
            ));
    }

    public function test_parent_cannot_view_matches_until_admin_approves_the_request(): void
    {
        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $parent = User::factory()->create(['user_role_id' => $parentRole->id]);
        $request = $this->createRequest($parent, $this->createRequestLocation(), 'Waiting Parent Request');

        $this->actingAs($parent)
            ->get(route('parent.teacher_requests.matches', $request))
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHas('status', 'Matching teachers will be available after an administrator approves your request.');

        $request->update(['status' => 'approved']);

        $this->actingAs($parent)
            ->get(route('parent.teacher_requests.matches', $request))
            ->assertOk()
            ->assertSee('Teacher matches');

        $request->update(['status' => 'rejected']);

        $this->actingAs($parent)
            ->get(route('parent.teacher_requests.matches', $request))
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHas('status', 'This teacher request was not approved, so matching teachers are unavailable.');
    }

    public function test_parent_cannot_view_teacher_matches_for_another_parents_request(): void
    {
        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $parent = User::factory()->create(['user_role_id' => $parentRole->id]);
        $otherParent = User::factory()->create(['user_role_id' => $parentRole->id]);
        $request = $this->createRequest($otherParent, $this->createRequestLocation(), 'Other Parent Request');

        $this->actingAs($parent)
            ->get(route('parent.teacher_requests.matches', $request))
            ->assertNotFound();
    }

    public function test_submitting_a_parent_request_notifies_admins_in_the_app(): void
    {
        Notification::fake();
        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $parent = User::factory()->create(['user_role_id' => $parentRole->id]);
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        [$cityId, $townshipId] = $this->createRequestLocation();

        $this->actingAs($parent)
            ->post(route('parent.teacher_request.store'), [
                'subject' => 'dashboard-test-subject',
                'class' => 'dashboard-test-class',
                'gender' => 'other',
                'student_count' => 1,
                'hours_per_day' => 1,
                'parent_proposed_monthly_fee' => '125000.00',
                'teaching_mode' => 'online',
                'city_id' => $cityId,
                'township_id' => $townshipId,
                'name' => 'Notification Test Parent',
                'phone' => '09123456789',
                'email' => $parent->email,
                'address' => 'Test address',
                'latitude' => '16.8409000',
                'longitude' => '96.1735000',
                'teaching_days' => 'Saturday',
                'teaching_time' => '10 AM',
            ])
            ->assertRedirect(route('parent.teacher_request'));

        $this->assertDatabaseHas('teacher_requests', [
            'user_id' => $parent->id,
            'parent_proposed_monthly_fee' => '125000.00',
            'agreed_monthly_fee' => '125000.00',
            'latitude' => '16.8409000',
            'longitude' => '96.1735000',
        ]);

        Notification::assertSentTo(
            $admin,
            TeacherRequestSubmittedNotification::class,
            fn (TeacherRequestSubmittedNotification $notification): bool => in_array('database', $notification->via($admin), true),
        );
    }

    public function test_admin_fee_requires_parent_approval_and_notifies_the_parent(): void
    {
        Notification::fake();
        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $parent = User::factory()->create(['user_role_id' => $parentRole->id]);
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        $request = $this->createRequest($parent, $this->createRequestLocation(), 'Fee Negotiation Request');

        $this->actingAs($admin)
            ->patch(route('admin.teacher_requests.fee', $request), [
                'agreed_monthly_fee' => '135000.00',
                'fee_negotiation_notes' => 'Confirmed with both parties.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('teacher_requests', [
            'id' => $request->id,
            'agreed_monthly_fee' => '135000.00',
            'fee_agreed_by' => $admin->id,
            'parent_fee_approved_at' => null,
            'fee_negotiation_notes' => 'Confirmed with both parties.',
        ]);
        Notification::assertSentTo(
            $parent,
            TrainingFeeAgreedNotification::class,
            fn (TrainingFeeAgreedNotification $notification): bool => str_contains(
                $notification->toArray($parent)['message'],
                'Dashboard Test Subject - Dashboard Test Class'
            ) && str_contains($notification->toArray($parent)['title'], 'Dashboard Test Subject - Dashboard Test Class'),
        );

        $otherParent = User::factory()->create(['user_role_id' => $parentRole->id]);
        $this->actingAs($otherParent)
            ->patch(route('parent.teacher_requests.fee.approve', $request))
            ->assertNotFound();

        $this->actingAs($parent)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee('Approve monthly fee')
            ->assertSee('Your approval is required for this fee.');

        $this->actingAs($admin)
            ->patch(route('admin.teacher_requests.fee', $request), [
                'agreed_monthly_fee' => '150000.00',
            ])
            ->assertRedirect();
        $this->assertDatabaseHas('teacher_requests', [
            'id' => $request->id,
            'agreed_monthly_fee' => '150000.00',
            'parent_fee_approved_at' => null,
        ]);

        $this->actingAs($parent)
            ->patch(route('parent.teacher_requests.fee.approve', $request), [
                'agreed_monthly_fee' => '135000.00',
            ])
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHas('status', 'The monthly fee changed after you opened the page. Please review the current fee before approving it.');
        $this->assertDatabaseHas('teacher_requests', [
            'id' => $request->id,
            'parent_fee_approved_at' => null,
        ]);

        $this->patch(route('parent.teacher_requests.fee.approve', $request), [
            'agreed_monthly_fee' => '150000.00',
        ])->assertRedirect();
        $this->assertNotNull($request->fresh()->parent_fee_approved_at);

        $this->actingAs($admin)
            ->patch(route('admin.teacher_requests.fee', $request), [
                'agreed_monthly_fee' => '160000.00',
            ])
            ->assertRedirect();
        $this->assertDatabaseHas('teacher_requests', [
            'id' => $request->id,
            'agreed_monthly_fee' => '160000.00',
            'parent_fee_approved_at' => null,
        ]);
    }

    private function createRequestLocation(): array
    {
        $now = now();
        $cityId = DB::table('cities')->insertGetId([
            'name' => 'Dashboard Test City',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $townshipId = DB::table('townships')->insertGetId([
            'city_id' => $cityId,
            'name' => 'Dashboard Test Township',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('subjects')->insert([
            'slug' => 'dashboard-test-subject',
            'name' => 'Dashboard Test Subject',
            'category_id' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('classes')->insert([
            'slug' => 'dashboard-test-class',
            'name' => 'Dashboard Test Class',
            'group_id' => null,
            'sort_order' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return [$cityId, $townshipId];
    }

    private function createRequest(User $user, array $location, string $name, string $status = 'pending'): TeacherRequest
    {
        return TeacherRequest::query()->create([
            'user_id' => $user->id,
            'subject' => 'dashboard-test-subject',
            'class' => 'dashboard-test-class',
            'gender' => 'other',
            'student_count' => 1,
            'teaching_mode' => 'online',
            'city_id' => $location[0],
            'township_id' => $location[1],
            'name' => $name,
            'phone' => '09123456789',
            'email' => $user->email,
            'address' => 'Test address',
            'teaching_days' => 'Saturday',
            'teaching_time' => '10 AM',
            'status' => $status,
        ]);
    }
}
