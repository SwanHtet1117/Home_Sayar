<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_filter_users_by_search_role_verification_and_status(): void
    {
        $roles = UserRole::query()->get()->keyBy('role');
        $admin = User::factory()->create(['user_role_id' => $roles['admin']->id]);

        User::factory()->create([
            'name' => 'Needle Active Parent',
            'email' => 'active-parent@example.test',
            'user_role_id' => $roles['parent']->id,
        ]);
        User::factory()->create([
            'name' => 'Needle Banned Parent',
            'email' => 'banned-parent@example.test',
            'user_role_id' => $roles['parent']->id,
            'banned_at' => now(),
        ]);
        User::factory()->unverified()->create([
            'name' => 'Needle Pending Teacher',
            'email' => 'pending-teacher@example.test',
            'user_role_id' => $roles['teacher']->id,
        ]);
        User::factory()->create([
            'name' => 'Different Active Parent',
            'user_role_id' => $roles['parent']->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users', [
                'search' => 'Needle',
                'role' => 'parent',
                'verification' => 'verified',
                'status' => 'active',
            ]))
            ->assertOk()
            ->assertSee('Needle Active Parent')
            ->assertDontSee('Needle Banned Parent')
            ->assertDontSee('Needle Pending Teacher')
            ->assertDontSee('Different Active Parent')
            ->assertSee('1 accounts');
    }
}
