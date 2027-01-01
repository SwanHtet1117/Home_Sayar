<?php

namespace Tests\Feature;

use App\Models\TeacherProfile;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_search_shows_matching_approved_profiles_only(): void
    {
        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();
        $teacher = TeacherProfile::query()->create([
            'user_id' => User::factory()->create(['user_role_id' => $teacherRole->id])->id,
            'name' => 'Searchable Physics Tutor',
            'degree' => 'M.Sc Physics',
            'other_subjects' => 'Coding, Robotics',
            'status' => 'approved',
            'annual_membership_expires_at' => today()->addYearNoOverflow(),
            'payout_payment_method' => 'kpay',
            'payout_account_name' => 'Private Tutor Name',
            'payout_account_number' => '09123456789',
            'payout_bank_name' => 'Private Wallet Provider',
            'payout_other_details' => 'Private payout instructions',
        ]);
        TeacherProfile::query()->create([
            'user_id' => User::factory()->create(['user_role_id' => $teacherRole->id])->id,
            'name' => 'Searchable Pending Tutor',
            'status' => 'pending',
        ]);
        TeacherProfile::query()->create([
            'user_id' => User::factory()->create(['user_role_id' => $teacherRole->id])->id,
            'name' => 'Unrelated Approved Tutor',
            'status' => 'approved',
            'annual_membership_expires_at' => today()->addYearNoOverflow(),
        ]);
        TeacherProfile::query()->create([
            'user_id' => User::factory()->create(['user_role_id' => $teacherRole->id])->id,
            'name' => 'Searchable Expired Tutor',
            'status' => 'approved',
            'annual_membership_expires_at' => today()->subDay(),
        ]);

        $this->get(route('parent.search_teacher', ['q' => 'Searchable']))
            ->assertOk()
            ->assertSee('Searchable Physics Tutor')
            ->assertSee('Coding၊ Robotics')
            ->assertDontSee('Searchable Pending Tutor')
            ->assertDontSee('Searchable Expired Tutor')
            ->assertDontSee('Unrelated Approved Tutor')
            ->assertDontSee('09123456789')
            ->assertDontSee('Private Wallet Provider')
            ->assertDontSee('Private payout instructions')
            ->assertSee('1 ဦး');

        $this->assertArrayNotHasKey('payout_account_number', $teacher->toArray());
    }
}
