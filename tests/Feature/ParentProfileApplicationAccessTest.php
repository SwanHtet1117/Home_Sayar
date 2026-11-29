<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParentProfileApplicationAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_verified_basic_and_teacher_accounts_can_open_the_parent_application_form(): void
    {
        $basicRole = UserRole::query()->where('role', 'basic')->firstOrFail();
        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();
        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $basicUser = User::factory()->create(['user_role_id' => $basicRole->id]);
        $teacherUser = User::factory()->create(['user_role_id' => $teacherRole->id]);
        $parentUser = User::factory()->create(['user_role_id' => $parentRole->id]);

        $this->actingAs($basicUser)
            ->get(route('parent.profile.create'))
            ->assertOk();

        $this->actingAs($teacherUser)
            ->get(route('parent.profile.create'))
            ->assertOk();

        config(['app.debug' => false]);

        $this->actingAs($parentUser)
            ->get(route('parent.profile.create'))
            ->assertForbidden()
            ->assertSeeText('Only verified Basic or Teacher accounts can apply for a parent profile.');
    }

    public function test_unverified_basic_accounts_are_redirected_to_email_verification(): void
    {
        $basicRole = UserRole::query()->where('role', 'basic')->firstOrFail();
        $basicUser = User::factory()->unverified()->create(['user_role_id' => $basicRole->id]);

        $this->actingAs($basicUser)
            ->get(route('parent.profile.create'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_parent_role_cannot_submit_a_parent_application_directly(): void
    {
        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $parentUser = User::factory()->create(['user_role_id' => $parentRole->id]);

        $this->actingAs($parentUser)
            ->post(route('parent.profile.store'), [])
            ->assertForbidden();
    }

    public function test_teacher_role_can_submit_to_parent_application_validation(): void
    {
        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();
        $teacherUser = User::factory()->create(['user_role_id' => $teacherRole->id]);

        $this->actingAs($teacherUser)
            ->post(route('parent.profile.store'), [])
            ->assertSessionHasErrors(['name', 'phone', 'email', 'address', 'region', 'township', 'terms_agreed']);
    }
}
