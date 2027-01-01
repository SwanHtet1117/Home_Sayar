<?php

namespace Tests\Feature;

use App\Models\TeacherProfile;
use App\Models\TrainingFeeRate;
use App\Models\User;
use App\Models\UserRole;
use App\Services\TrainingFeeResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TeacherTrainingFeeManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_fee_resolution_prefers_teacher_rates_then_admin_overrides(): void
    {
        [, $teacherRate] = $this->createTeacherWithFeeRule();
        TrainingFeeRate::query()->create([
            'subject_id' => $teacherRate->subject_id,
            'class_id' => $teacherRate->class_id,
            'rate_type' => TrainingFeeRate::TYPE_DEFAULT,
            'teaching_mode' => 'online',
            'hours_per_day' => '1.00',
            'days_per_week' => 5,
            'student_count' => 1,
            'monthly_fee' => '100000.00',
        ]);
        $requestDetails = [
            'subject' => DB::table('subjects')->where('id', $teacherRate->subject_id)->value('slug'),
            'class' => DB::table('classes')->where('id', $teacherRate->class_id)->value('slug'),
            'teaching_mode' => 'online',
            'hours_per_day' => '1.00',
            'student_count' => 1,
            'teaching_days' => 'Monday, Tuesday, Wednesday, Thursday and Friday',
        ];
        $resolver = app(TrainingFeeResolver::class);
        $teacher = TeacherProfile::query()->findOrFail($teacherRate->teacher_profile_id);

        $this->assertSame(90000.0, $resolver->resolve($requestDetails, $teacher)['amount']);

        TrainingFeeRate::query()->create([
            'subject_id' => $teacherRate->subject_id,
            'class_id' => $teacherRate->class_id,
            'teacher_profile_id' => $teacher->id,
            'rate_type' => TrainingFeeRate::TYPE_ADMIN_OVERRIDE,
            'teaching_mode' => 'online',
            'hours_per_day' => '1.00',
            'days_per_week' => 5,
            'student_count' => 1,
            'monthly_fee' => '125000.00',
        ]);

        $this->assertSame(125000.0, $resolver->resolve($requestDetails, $teacher)['amount']);
    }

    public function test_teacher_can_edit_their_own_training_fee_rule(): void
    {
        [$user, $rate] = $this->createTeacherWithFeeRule();

        $this->actingAs($user)
            ->get(route('teacher.training-fees.edit', $rate))
            ->assertOk()
            ->assertSeeText('Edit fee rule')
            ->assertSee('name="days_per_week"', false)
            ->assertSee('value="90000.00"', false);

        $this->put(route('teacher.training-fees.update', $rate), [
            'subject_id' => $rate->subject_id,
            'class_id' => $rate->class_id,
            'teaching_mode' => $rate->teaching_mode,
            'hours_per_day' => $rate->hours_per_day,
            'days_per_week' => 8,
            'student_count' => $rate->student_count,
            'monthly_fee' => '125000.00',
        ])->assertSessionHasErrors('days_per_week');

        $this->put(route('teacher.training-fees.update', $rate), [
            'subject_id' => $rate->subject_id,
            'class_id' => $rate->class_id,
            'teaching_mode' => $rate->teaching_mode,
            'hours_per_day' => $rate->hours_per_day,
            'days_per_week' => 4,
            'student_count' => $rate->student_count,
            'monthly_fee' => '125000.00',
        ])->assertRedirect(route('teacher.training-fees.index'));

        $this->assertDatabaseHas('training_fee_rates', [
            'id' => $rate->id,
            'days_per_week' => 4,
            'monthly_fee' => '125000.00',
        ]);
    }

    public function test_teacher_cannot_edit_another_teachers_fee_rule(): void
    {
        [, $rate] = $this->createTeacherWithFeeRule();
        $otherTeacher = $this->createApprovedTeacher();

        $this->actingAs($otherTeacher)
            ->put(route('teacher.training-fees.update', $rate), [])
            ->assertNotFound();
    }

    public function test_teacher_cannot_edit_a_fee_rule_into_an_existing_duplicate(): void
    {
        [$user, $rate] = $this->createTeacherWithFeeRule();
        $duplicate = $rate->replicate();
        $duplicate->student_count = 2;
        $duplicate->save();

        $this->actingAs($user)
            ->put(route('teacher.training-fees.update', $rate), [
                'subject_id' => $rate->subject_id,
                'class_id' => $rate->class_id,
                'teaching_mode' => $rate->teaching_mode,
                'hours_per_day' => $rate->hours_per_day,
                'days_per_week' => $rate->days_per_week,
                'student_count' => 2,
                'monthly_fee' => '125000.00',
            ])
            ->assertSessionHasErrors('fee_rate');

        $this->assertDatabaseHas('training_fee_rates', [
            'id' => $rate->id,
            'student_count' => 1,
            'monthly_fee' => '90000.00',
        ]);
    }

    private function createTeacherWithFeeRule(): array
    {
        $user = $this->createApprovedTeacher();
        $subjectId = DB::table('subjects')->insertGetId([
            'slug' => 'fee-edit-subject-'.uniqid(),
            'name' => 'Fee Edit Subject',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $classId = DB::table('classes')->insertGetId([
            'slug' => 'fee-edit-class-'.uniqid(),
            'name' => 'Fee Edit Class',
            'group_id' => null,
            'sort_order' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $profile = $user->teacherProfile;
        $profile->update([
            'preferred_subject_ids' => [$subjectId],
            'preferred_class_ids' => [$classId],
            'teaching_modes' => ['online'],
        ]);
        $rate = TrainingFeeRate::query()->create([
            'subject_id' => $subjectId,
            'class_id' => $classId,
            'teacher_profile_id' => $profile->id,
            'rate_type' => TrainingFeeRate::TYPE_TEACHER,
            'teaching_mode' => 'online',
            'hours_per_day' => '1.00',
            'days_per_week' => 5,
            'student_count' => 1,
            'monthly_fee' => '90000.00',
        ]);

        return [$user, $rate];
    }

    private function createApprovedTeacher(): User
    {
        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();
        $user = User::factory()->create(['user_role_id' => $teacherRole->id]);
        TeacherProfile::query()->create([
            'user_id' => $user->id,
            'name' => 'Fee Management Teacher',
            'status' => 'approved',
            'preferred_subject_ids' => [],
            'preferred_class_ids' => [],
            'teaching_modes' => ['online'],
        ]);

        return $user;
    }
}
