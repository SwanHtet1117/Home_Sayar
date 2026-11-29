<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserBanTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_ban_and_unban_an_account(): void
    {
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.users'))
            ->patch(route('admin.users.ban', $user))
            ->assertRedirect(route('admin.users'))
            ->assertSessionHas('success', 'User account banned successfully.');

        $this->assertNotNull($user->fresh()->banned_at);

        $this->from(route('admin.users'))
            ->patch(route('admin.users.unban', $user))
            ->assertRedirect(route('admin.users'))
            ->assertSessionHas('success', 'User account unbanned successfully.');

        $this->assertNull($user->fresh()->banned_at);
    }

    public function test_an_admin_cannot_ban_their_own_account(): void
    {
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);

        $this->actingAs($admin)
            ->from(route('admin.users'))
            ->patch(route('admin.users.ban', $admin))
            ->assertRedirect(route('admin.users'))
            ->assertSessionHasErrors('user');

        $this->assertNull($admin->fresh()->banned_at);
    }
}
