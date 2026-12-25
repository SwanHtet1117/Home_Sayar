<?php

namespace Tests\Feature;

use App\Models\TeacherProfile;
use App\Models\TeacherRequest;
use App\Models\User;
use App\Models\UserRole;
use App\Notifications\TeacherRequestSelectedNotification;
use App\Notifications\TeacherSelectionStatusNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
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
        Notification::assertSentTo(
            $parent,
            TeacherSelectionStatusNotification::class,
            fn (TeacherSelectionStatusNotification $notification): bool => $notification->responseStatus === 'accepted',
        );
    }

    public function test_selected_teacher_can_view_and_decline_the_request(): void
    {
        Notification::fake();
        [$parent, $teacherUser, $teacher, $teacherRequest] = $this->createMatch();
        $teacherRequest->update([
            'selected_teacher_profile_id' => $teacher->id,
            'teacher_response_status' => 'pending',
        ]);

        $this->actingAs($teacherUser)
            ->get(route('teacher.parent.requests'))
            ->assertOk()
            ->assertSee('Selection Test Parent')
            ->assertSee('Selection Test Subject')
            ->assertSee('Accept')
            ->assertSee('Decline');

        $this->actingAs($teacherUser)
            ->from(route('teacher.parent.requests'))
            ->patch(route('teacher.parent.requests.decline', $teacherRequest))
            ->assertRedirect(route('teacher.parent.requests'))
            ->assertSessionHas('success');

        $this->assertSame('declined', $teacherRequest->fresh()->teacher_response_status);
        Notification::assertSentTo(
            $parent,
            TeacherSelectionStatusNotification::class,
            fn (TeacherSelectionStatusNotification $notification): bool => $notification->responseStatus === 'declined',
        );
    }

    public function test_teacher_dashboard_shows_parent_details_for_accepted_requests_only(): void
    {
        [$parent, $teacherUser, $teacher, $teacherRequest] = $this->createMatch();
        $teacherRequest->update([
            'selected_teacher_profile_id' => $teacher->id,
            'teacher_response_status' => 'accepted',
            'teacher_responded_at' => now(),
        ]);
        $pendingRequest = $teacherRequest->replicate();
        $pendingRequest->name = 'Pending Parent Request';
        $pendingRequest->teacher_response_status = 'pending';
        $pendingRequest->teacher_responded_at = null;
        $pendingRequest->save();

        $this->actingAs($teacherUser)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertViewHas('acceptedTeacherRequests', fn ($requests) => $requests->count() === 1
                && (int) $requests->first()->id === (int) $teacherRequest->id)
            ->assertSee('Selection Test Parent')
            ->assertSee($parent->email)
            ->assertSee('09123456789')
            ->assertSee('Selection Test Subject')
            ->assertSee('You accepted a request from Selection Test Parent.')
            ->assertSee('Pending Parent Request selected you for a tutoring request.');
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
        ]);
        $otherParentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $otherRequest = $teacherRequest->replicate();
        $otherRequest->user_id = User::factory()->create(['user_role_id' => $otherParentRole->id])->id;
        $otherRequest->name = 'Another Parent';
        $otherRequest->save();

        $this->actingAs($parent)
            ->get(route('parent.teacher.acceptance.confirm'))
            ->assertOk()
            ->assertSee('Selection Test Teacher')
            ->assertSee('Accepted')
            ->assertSee('09987654321')
            ->assertSee('teacher@example.test')
            ->assertDontSee('Another Parent');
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
