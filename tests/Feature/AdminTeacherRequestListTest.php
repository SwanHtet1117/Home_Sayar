<?php

namespace Tests\Feature;

use App\Models\TeacherRequest;
use App\Models\TeacherProfile;
use App\Models\User;
use App\Models\UserRole;
use App\Notifications\TeacherRequestApprovedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminTeacherRequestListTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_submitted_requests_and_filter_them(): void
    {
        $admin = $this->createAdmin();
        $request = $this->createTeacherRequest('Mya Parent', 'math', 'onsite');
        $this->createTeacherRequest('Other Parent', 'english', 'online');

        $this->actingAs($admin)
            ->get(route('admin.teacher_request_list', ['search' => 'Mya Parent']))
            ->assertOk()
            ->assertSee('Mya Parent')
            ->assertSee('Mathematics')
            ->assertSee('Grade 8')
            ->assertSee('Yangon')
            ->assertSee('Kamayut')
            ->assertSee('Not selected')
            ->assertDontSee('Other Parent')
            ->assertSee(route('admin.teacher_requests.attachment', $request), false);
    }

    public function test_admin_request_list_shows_selected_teacher_and_response_status(): void
    {
        $admin = $this->createAdmin();
        $request = $this->createTeacherRequest('Mya Parent', 'math', 'onsite');
        $teacher = TeacherProfile::query()->create([
            'user_id' => User::factory()->create()->id,
            'name' => 'Chosen Teacher',
            'status' => 'approved',
        ]);
        $request->update([
            'selected_teacher_profile_id' => $teacher->id,
            'teacher_response_status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.teacher_request_list'))
            ->assertOk()
            ->assertSee('Teacher selection')
            ->assertSee('Chosen Teacher')
            ->assertSee('Awaiting teacher');

        $request->update(['teacher_response_status' => 'accepted']);

        $this->actingAs($admin)
            ->get(route('admin.teacher_request_list'))
            ->assertOk()
            ->assertSee('Chosen Teacher')
            ->assertSee('Accepted');
    }

    public function test_admin_can_approve_a_pending_teacher_request(): void
    {
        Notification::fake();
        $admin = $this->createAdmin();
        $request = $this->createTeacherRequest('Mya Parent', 'math', 'onsite');

        $this->actingAs($admin)
            ->from(route('admin.teacher_request_list'))
            ->patch(route('admin.teacher_requests.approve', $request))
            ->assertRedirect(route('admin.teacher_request_list'))
            ->assertSessionHas('success', 'Teacher request approved successfully.');

        $this->assertSame('approved', $request->fresh()->status);
        Notification::assertSentTo(
            $request->user,
            TeacherRequestApprovedNotification::class,
            fn (TeacherRequestApprovedNotification $notification): bool => in_array('database', $notification->via($request->user), true),
        );
    }

    public function test_non_admin_cannot_approve_a_teacher_request(): void
    {
        $user = User::factory()->create();
        $request = $this->createTeacherRequest('Mya Parent', 'math', 'onsite');

        $this->actingAs($user)
            ->patch(route('admin.teacher_requests.approve', $request))
            ->assertForbidden();

        $this->assertSame('pending', $request->fresh()->status);
    }

    public function test_admin_dashboard_shows_live_teacher_request_totals_and_recent_submissions(): void
    {
        $admin = $this->createAdmin();
        $request = $this->createTeacherRequest('Mya Parent', 'math', 'onsite');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalTeacherRequests', 1)
            ->assertViewHas('pendingTeacherRequests', 1)
            ->assertViewHas('recentTeacherRequests', fn ($requests) => $requests->contains('id', $request->id))
            ->assertSee('Mya Parent')
            ->assertSee('Mathematics')
            ->assertSee('Parent request submitted by Mya Parent.');
    }

    public function test_non_admin_cannot_view_teacher_requests(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.teacher_request_list'))
            ->assertForbidden();
    }

    public function test_admin_can_download_a_request_attachment(): void
    {
        Storage::fake('public');
        $path = 'teacher-request-attachments/request-document.pdf';
        Storage::disk('public')->put($path, 'request attachment');
        $request = $this->createTeacherRequest('Mya Parent', 'math', 'onsite', $path);

        $this->actingAs($this->createAdmin())
            ->get(route('admin.teacher_requests.attachment', $request))
            ->assertDownload('request-document.pdf');
    }

    private function createAdmin(): User
    {
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();

        return User::factory()->create(['user_role_id' => $adminRole->id]);
    }

    private function createTeacherRequest(
        string $name,
        string $subjectSlug,
        string $mode,
        ?string $attachment = null,
    ): TeacherRequest {
        $user = User::factory()->create();
        $suffix = Str::slug($name);
        $now = now();
        $cityId = DB::table('cities')->insertGetId([
            'name' => 'Yangon '.$suffix,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $townshipId = DB::table('townships')->insertGetId([
            'city_id' => $cityId,
            'name' => 'Kamayut '.$suffix,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('subjects')->insert([
            'slug' => $subjectSlug.'-'.$suffix,
            'name' => ucfirst($subjectSlug === 'math' ? 'Mathematics' : $subjectSlug),
            'category_id' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('classes')->insert([
            'slug' => 'grade-8-'.$suffix,
            'name' => 'Grade 8',
            'group_id' => null,
            'sort_order' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return TeacherRequest::query()->create([
            'user_id' => $user->id,
            'subject' => $subjectSlug.'-'.$suffix,
            'class' => 'grade-8-'.$suffix,
            'gender' => 'female',
            'student_count' => 1,
            'teaching_mode' => $mode,
            'city_id' => $cityId,
            'township_id' => $townshipId,
            'name' => $name,
            'phone' => '09123456789',
            'email' => $user->email,
            'address' => 'Parent home address',
            'preferred_teacher' => 'Experienced teacher',
            'budget' => '150000 MMK',
            'teaching_days' => 'Monday and Wednesday',
            'teaching_time' => '5 PM to 7 PM',
            'notes' => 'Please contact after 4 PM.',
            'attachment' => $attachment,
        ]);
    }
}
