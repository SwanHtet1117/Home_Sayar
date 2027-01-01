<?php

namespace Tests\Feature;

use App\Models\TeacherProfile;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminCatalogManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_courses_and_classes(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.catalog.index'));

        $this->get(route('admin.catalog.index'))
            ->assertOk()
            ->assertSeeText('Class & Course Management')
            ->assertSeeText('Add a course (subject)')
            ->assertSeeText('Add a class');

        $this->post(route('admin.catalog.subjects.store'), [
            'name' => 'Algebra',
            'slug' => 'algebra',
        ])->assertRedirect(route('admin.catalog.index'));

        $subject = DB::table('subjects')->where('slug', 'algebra')->firstOrFail();
        $this->get(route('admin.catalog.index', ['section' => 'manage']))
            ->assertOk()
            ->assertSee('aria-label="Edit course Algebra"', false)
            ->assertSee('name="slug" value="algebra"', false)
            ->assertSeeText('Cancel');
        $this->patch(route('admin.catalog.subjects.update', $subject->id), [
            'name' => 'Advanced Algebra',
            'slug' => 'advanced_algebra',
        ])->assertRedirect(route('admin.catalog.index', ['section' => 'manage']));
        $this->assertDatabaseHas('subjects', [
            'id' => $subject->id,
            'slug' => 'advanced_algebra',
            'name' => 'Advanced Algebra',
        ]);

        $this->post(route('admin.catalog.classes.store'), [
            'name' => 'Grade 13',
            'slug' => 'grade13',
            'sort_order' => 13,
        ])->assertRedirect(route('admin.catalog.index'));

        $schoolClass = DB::table('classes')->where('slug', 'grade13')->firstOrFail();
        $this->get(route('admin.catalog.index', ['section' => 'manage']))
            ->assertOk()
            ->assertSee('aria-label="Edit class Grade 13"', false)
            ->assertSee('name="slug" value="grade13"', false);
        $this->patch(route('admin.catalog.classes.update', $schoolClass->id), [
            'name' => 'Grade 14',
            'slug' => 'grade14',
            'sort_order' => 14,
        ])->assertRedirect(route('admin.catalog.index', ['section' => 'manage']));
        $this->assertDatabaseHas('classes', [
            'id' => $schoolClass->id,
            'slug' => 'grade14',
            'name' => 'Grade 14',
            'sort_order' => 14,
        ]);

        $this->delete(route('admin.catalog.subjects.delete', $subject->id))
            ->assertRedirect(route('admin.catalog.index'));
        $this->delete(route('admin.catalog.classes.delete', $schoolClass->id))
            ->assertRedirect(route('admin.catalog.index'));
        $this->assertDatabaseMissing('subjects', ['id' => $subject->id]);
        $this->assertDatabaseMissing('classes', ['id' => $schoolClass->id]);
    }

    public function test_changing_course_and_class_keys_updates_existing_training_requests(): void
    {
        $admin = $this->createAdmin();
        $parent = User::factory()->create();
        $now = now();
        $subjectId = DB::table('subjects')->insertGetId([
            'slug' => 'old_course_key',
            'name' => 'Course Key Test',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $classId = DB::table('classes')->insertGetId([
            'slug' => 'old_class_key',
            'name' => 'Class Key Test',
            'sort_order' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $cityId = DB::table('cities')->insertGetId([
            'name' => 'Catalog Key Test City',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $townshipId = DB::table('townships')->insertGetId([
            'city_id' => $cityId,
            'name' => 'Catalog Key Test Township',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $requestId = DB::table('teacher_requests')->insertGetId([
            'user_id' => $parent->id,
            'subject' => 'old_course_key',
            'class' => 'old_class_key',
            'gender' => 'other',
            'student_count' => 1,
            'teaching_mode' => 'online',
            'city_id' => $cityId,
            'township_id' => $townshipId,
            'name' => 'Catalog Key Test Request',
            'phone' => '09123456789',
            'email' => $parent->email,
            'address' => 'Test address',
            'teaching_days' => 'Saturday',
            'teaching_time' => '10 AM',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.catalog.subjects.update', $subjectId), [
                'name' => 'Course Key Test',
                'slug' => 'new_course_key',
            ])
            ->assertRedirect(route('admin.catalog.index', ['section' => 'manage']));
        $this->patch(route('admin.catalog.classes.update', $classId), [
            'name' => 'Class Key Test',
            'slug' => 'new_class_key',
        ])->assertRedirect(route('admin.catalog.index', ['section' => 'manage']));

        $this->assertDatabaseHas('teacher_requests', [
            'id' => $requestId,
            'subject' => 'new_course_key',
            'class' => 'new_class_key',
        ]);
    }

    public function test_deleting_a_course_removes_teacher_preference_but_used_classes_remain_protected(): void
    {
        $admin = $this->createAdmin();
        $now = now();
        $subjectId = DB::table('subjects')->insertGetId([
            'slug' => 'used_course',
            'name' => 'Used Course',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $classId = DB::table('classes')->insertGetId([
            'slug' => 'used_class',
            'name' => 'Used Class',
            'sort_order' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $teacher = User::factory()->create();
        TeacherProfile::query()->create([
            'user_id' => $teacher->id,
            'name' => 'Catalog Test Teacher',
            'preferred_subject_ids' => [$subjectId],
            'preferred_class_ids' => [$classId],
            'status' => 'approved',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.catalog.subjects.delete', $subjectId))
            ->assertRedirect(route('admin.catalog.index'))
            ->assertSessionHas('success', 'Course deleted.');
        $this->delete(route('admin.catalog.classes.delete', $classId))
            ->assertSessionHasErrors('class');

        $this->assertDatabaseMissing('subjects', ['id' => $subjectId]);
        $this->assertDatabaseHas('classes', ['id' => $classId]);
        $updatedTeacher = TeacherProfile::query()->where('user_id', $teacher->id)->firstOrFail();
        $this->assertSame([], $updatedTeacher->preferred_subject_ids);
        $this->assertSame([$classId], $updatedTeacher->preferred_class_ids);
    }

    public function test_non_admin_cannot_manage_catalog_items(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.catalog.index'))
            ->assertForbidden();
    }

    private function createAdmin(): User
    {
        $role = UserRole::query()->where('role', 'admin')->firstOrFail();

        return User::factory()->create(['user_role_id' => $role->id]);
    }
}
