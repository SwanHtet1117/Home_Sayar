<?php

namespace Tests\Feature;

use App\Models\TeacherProfile;
use App\Models\TeacherRating;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherRatingTest extends TestCase
{
    use RefreshDatabase;

    public function test_parent_can_rate_a_teacher_and_update_their_rating(): void
    {
        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $parent = User::factory()->create(['user_role_id' => $parentRole->id]);
        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();
        $teacher = TeacherProfile::query()->create([
            'user_id' => User::factory()->create(['user_role_id' => $teacherRole->id])->id,
            'name' => 'Rated Teacher',
            'status' => 'approved',
            'annual_membership_expires_at' => today()->addYearNoOverflow(),
        ]);

        $this->actingAs($parent)
            ->post(route('parent.teacher.rating.store'), [
                'teacher_profile_id' => $teacher->id,
                'rating' => 3,
                'feedback' => 'Good class.',
            ])
            ->assertRedirect(route('parent.teacher.rating', ['teacher_profile_id' => $teacher->id]));

        $this->actingAs($parent)
            ->post(route('parent.teacher.rating.store'), [
                'teacher_profile_id' => $teacher->id,
                'rating' => 5,
                'feedback' => 'Excellent class.',
            ])
            ->assertRedirect(route('parent.teacher.rating', ['teacher_profile_id' => $teacher->id]));

        $this->assertDatabaseCount('teacher_ratings', 1);
        $this->assertDatabaseHas('teacher_ratings', [
            'teacher_profile_id' => $teacher->id,
            'user_id' => $parent->id,
            'rating' => 5,
            'feedback' => 'Excellent class.',
        ]);
    }

    public function test_teacher_search_displays_average_rating_and_count(): void
    {
        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();
        $teacher = TeacherProfile::query()->create([
            'user_id' => User::factory()->create(['user_role_id' => $teacherRole->id])->id,
            'name' => 'Rated Teacher',
            'status' => 'approved',
            'annual_membership_expires_at' => today()->addYearNoOverflow(),
        ]);

        foreach (['parent-one@example.test', 'parent-two@example.test'] as $index => $email) {
            $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
            $parent = User::factory()->create([
                'email' => $email,
                'user_role_id' => $parentRole->id,
            ]);
            TeacherRating::query()->create([
                'teacher_profile_id' => $teacher->id,
                'user_id' => $parent->id,
                'rating' => $index === 0 ? 5 : 3,
            ]);
        }

        $this->get(route('parent.search_teacher', ['q' => 'Rated Teacher']))
            ->assertOk()
            ->assertSee('4.0/5')
            ->assertSee('(2 ratings)');
    }

    public function test_teacher_search_orders_higher_average_ratings_first(): void
    {
        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();
        $higherRatedTeacher = TeacherProfile::query()->create([
            'user_id' => User::factory()->create(['user_role_id' => $teacherRole->id])->id,
            'name' => 'Higher Rated Teacher',
            'status' => 'approved',
            'annual_membership_expires_at' => today()->addYearNoOverflow(),
        ]);
        $lowerRatedTeacher = TeacherProfile::query()->create([
            'user_id' => User::factory()->create(['user_role_id' => $teacherRole->id])->id,
            'name' => 'Lower Rated Teacher',
            'status' => 'approved',
            'annual_membership_expires_at' => today()->addYearNoOverflow(),
        ]);

        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $higherRatingParent = User::factory()->create(['user_role_id' => $parentRole->id]);
        $lowerRatingParent = User::factory()->create([
            'email' => 'lower-rating-parent@example.test',
            'user_role_id' => $parentRole->id,
        ]);

        TeacherRating::query()->create([
            'teacher_profile_id' => $higherRatedTeacher->id,
            'user_id' => $higherRatingParent->id,
            'rating' => 5,
        ]);
        TeacherRating::query()->create([
            'teacher_profile_id' => $lowerRatedTeacher->id,
            'user_id' => $lowerRatingParent->id,
            'rating' => 2,
        ]);

        $this->get(route('parent.search_teacher'))
            ->assertOk()
            ->assertSeeInOrder([
                'Higher Rated Teacher',
                'Lower Rated Teacher',
            ]);
    }

    public function test_request_form_displays_selected_teacher_name_in_title(): void
    {
        $parentRole = UserRole::query()->where('role', 'parent')->firstOrFail();
        $parent = User::factory()->create(['user_role_id' => $parentRole->id]);
        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();
        $teacher = TeacherProfile::query()->create([
            'user_id' => User::factory()->create(['user_role_id' => $teacherRole->id])->id,
            'name' => 'Selected Teacher Name',
            'status' => 'approved',
            'annual_membership_expires_at' => today()->addYearNoOverflow(),
        ]);

        $this->actingAs($parent)
            ->get(route('parent.teacher_request', [
                'requested_teacher_profile_id' => $teacher->id,
            ]))
            ->assertOk()
            ->assertSee('<title>HomeSayar | Request Selected Teacher Name</title>', false)
            ->assertSee('ဆရာ တောင်းဆိုမှု - Selected Teacher Name')
            ->assertDontSee('name="preferred_teacher" value="Selected Teacher Name"', false);
    }
}
