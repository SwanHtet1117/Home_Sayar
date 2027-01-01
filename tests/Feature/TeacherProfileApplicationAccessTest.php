<?php

namespace Tests\Feature;

use App\Models\TeacherProfile;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherProfileApplicationAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_basic_account_can_open_the_teacher_application_form(): void
    {
        $basicRole = UserRole::query()->where('role', 'basic')->firstOrFail();
        $basicUser = User::factory()->create(['user_role_id' => $basicRole->id]);

        $this->actingAs($basicUser)
            ->get(route('teacher.profile.submit'))
            ->assertOk()
            ->assertSeeText('Training fee')
            ->assertSeeText('Negotiable');
    }

    public function test_teacher_profile_detail_and_edit_show_negotiable_training_fee(): void
    {
        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();
        $teacherUser = User::factory()->create(['user_role_id' => $teacherRole->id]);
        TeacherProfile::query()->create([
            'user_id' => $teacherUser->id,
            'status' => 'approved',
            'fees' => 'Legacy fixed fee',
        ]);

        $this->actingAs($teacherUser)
            ->get(route('teacher.profile.detail'))
            ->assertOk()
            ->assertSeeText('Negotiable')
            ->assertDontSeeText('Legacy fixed fee')
            ->assertSeeText('Manage my fee rules');

        $this->get(route('teacher.profile.edit'))
            ->assertOk()
            ->assertSeeText('Negotiable')
            ->assertDontSeeText('Legacy fixed fee')
            ->assertSeeText('Manage my fee rules');
    }

    public function test_teacher_with_a_pending_profile_cannot_submit_another_application(): void
    {
        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();
        $teacherUser = User::factory()->create(['user_role_id' => $teacherRole->id]);
        TeacherProfile::query()->create([
            'user_id' => $teacherUser->id,
            'status' => 'pending',
        ]);

        $this->actingAs($teacherUser)
            ->get(route('teacher.profile.submit'))
            ->assertForbidden();

        $this->actingAs($teacherUser)
            ->post(route('teacher.profile.store'), [])
            ->assertForbidden();
    }

    public function test_approved_teacher_cannot_open_or_submit_another_application(): void
    {
        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();
        $teacherUser = User::factory()->create(['user_role_id' => $teacherRole->id]);
        TeacherProfile::query()->create([
            'user_id' => $teacherUser->id,
            'status' => 'approved',
        ]);

        config(['app.debug' => false]);

        $this->actingAs($teacherUser)
            ->get(route('teacher.profile.submit'))
            ->assertForbidden()
            ->assertSeeText('A teacher application is already pending or approved.');

        $this->actingAs($teacherUser)
            ->post(route('teacher.profile.store'), [])
            ->assertForbidden();
    }

    public function test_teacher_can_resubmit_a_rejected_application_as_pending(): void
    {
        $basicRole = UserRole::query()->where('role', 'basic')->firstOrFail();
        $user = User::factory()->create(['user_role_id' => $basicRole->id]);
        $profile = TeacherProfile::query()->create([
            'user_id' => $user->id,
            'name' => 'Previously Rejected Teacher',
            'status' => 'rejected',
        ]);

        $this->actingAs($user)
            ->post(route('teacher.profile.store'), ['name' => 'Resubmitted Teacher'])
            ->assertRedirect();

        $this->assertSame('pending', $profile->fresh()->status);
        $this->assertSame('Resubmitted Teacher', $profile->fresh()->name);
    }

    public function test_verified_parent_account_can_open_and_submit_a_teacher_application(): void
    {
        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $parentUser = User::factory()->create(['user_role_id' => $parentRole->id]);

        $this->actingAs($parentUser)
            ->get(route('teacher.profile.submit'))
            ->assertOk();

        $this->actingAs($parentUser)
            ->post(route('teacher.profile.store'), [])
            ->assertSessionHasErrors(['name']);
    }

    public function test_unverified_basic_account_is_redirected_to_email_verification(): void
    {
        $basicRole = UserRole::query()->where('role', 'basic')->firstOrFail();
        $basicUser = User::factory()->unverified()->create(['user_role_id' => $basicRole->id]);

        $this->actingAs($basicUser)
            ->get(route('teacher.profile.submit'))
            ->assertRedirect(route('verification.notice'));
    }
}
