<?php

namespace Tests\Feature;

use App\Models\TeacherProfile;
use App\Models\TeacherLevel;
use App\Models\TrainingFeeRate;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TeacherSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_parent_teacher_search_displays_negotiable_structured_training_fees(): void
    {
        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();
        $teacherLevel = TeacherLevel::query()->create(['name' => 'Search Test Senior']);
        $subjectId = DB::table('subjects')->insertGetId([
            'slug' => 'search-fee-mathematics',
            'name' => 'Search Fee Mathematics',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $classId = DB::table('classes')->insertGetId([
            'slug' => 'search-fee-grade-9',
            'name' => 'Search Fee Grade 9',
            'group_id' => null,
            'sort_order' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TeacherProfile::query()->create([
            'user_id' => User::factory()->create(['user_role_id' => $teacherRole->id])->id,
            'name' => 'Negotiable Fee Tutor',
            'preferred_subject_ids' => [$subjectId],
            'preferred_class_ids' => [$classId],
            'teacher_level_id' => $teacherLevel->id,
            'teaching_modes' => ['online'],
            'status' => 'approved',
            'annual_membership_expires_at' => today()->addYearNoOverflow(),
        ]);
        TrainingFeeRate::query()->create([
            'subject_id' => $subjectId,
            'class_id' => $classId,
            'teacher_level_id' => $teacherLevel->id,
            'rate_type' => TrainingFeeRate::TYPE_DEFAULT,
            'teaching_mode' => 'online',
            'hours_per_day' => '2.00',
            'student_count' => 2,
            'monthly_fee' => '95000.00',
        ]);

        $this->get(route('parent.search_teacher'))
            ->assertOk()
            ->assertSee('Monthly training fees')
            ->assertSee('Negotiable by request')
            ->assertSee('Search Fee Mathematics')
            ->assertSee('Search Fee Grade 9')
            ->assertSee('95,000.00 MMK/month')
            ->assertSee('Admin default · Search Test Senior')
            ->assertSee('The admin can help negotiate and confirm the final fee');

    }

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
