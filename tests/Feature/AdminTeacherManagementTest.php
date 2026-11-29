<?php

namespace Tests\Feature;

use App\Models\TeacherProfile;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTeacherManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_search_teacher_profiles_by_name(): void
    {
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        $teacher = User::factory()->create();

        TeacherProfile::query()->create([
            'user_id' => $teacher->id,
            'name' => 'Teacher Applicant',
            'email' => $teacher->email,
            'phone' => '09123456789',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.teacher_list', ['search' => 'Teacher Applicant']))
            ->assertOk()
            ->assertSee('Teacher Applicant')
            ->assertSee('09123456789')
            ->assertDontSee('Approve')
            ->assertDontSee('Reject')
            ->assertDontSee('No teacher profiles match your search.');
    }

    public function test_admin_can_approve_a_teacher_application(): void
    {
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        $teacher = User::factory()->create();
        $profile = TeacherProfile::query()->create([
            'user_id' => $teacher->id,
            'name' => 'Teacher Applicant',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.teacher_list'))
            ->patch(route('admin.teachers.approve', $profile))
            ->assertRedirect(route('admin.teacher_list'))
            ->assertSessionHas('success', 'Teacher application approved successfully.');

        $this->assertSame('approved', $profile->fresh()->status);
        $this->assertSame($teacherRole->id, $teacher->fresh()->user_role_id);
    }

    public function test_admin_can_view_a_teacher_application_detail(): void
    {
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        $teacher = User::factory()->create();
        $profile = TeacherProfile::query()->create([
            'user_id' => $teacher->id,
            'name' => 'Teacher Applicant',
            'degree' => 'Bachelor of Science',
            'experience' => 'Five years of teaching experience.',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.teachers.show', $profile))
            ->assertOk()
            ->assertSee('Teacher Applicant')
            ->assertSee('Bachelor of Science')
            ->assertSee('Five years of teaching experience.')
            ->assertSee('Approve application')
            ->assertSee('Reject application')
            ->assertDontSee('Pending');
    }

    public function test_admin_can_download_a_teacher_application_document(): void
    {
        Storage::fake('public');
        $path = 'teacher-profiles/nrc-document.pdf';
        Storage::disk('public')->put($path, 'teacher application document');

        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        $teacher = User::factory()->create();
        $profile = TeacherProfile::query()->create([
            'user_id' => $teacher->id,
            'name' => 'Teacher Applicant',
            'nrc_file' => [$path],
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.teachers.documents.download', [$profile, 'nrc-0']))
            ->assertDownload('nrc-document.pdf');
    }

    public function test_approved_teacher_detail_does_not_show_reject_action(): void
    {
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        $teacher = User::factory()->create();
        $profile = TeacherProfile::query()->create([
            'user_id' => $teacher->id,
            'name' => 'Approved Teacher',
            'status' => 'approved',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.teachers.show', $profile))
            ->assertOk()
            ->assertSee('Approved')
            ->assertDontSee('Reject application');
    }
}
