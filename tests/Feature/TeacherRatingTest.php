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
        $teacher = TeacherProfile::query()->create([
            'name' => 'Rated Teacher',
            'status' => 'approved',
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
        $teacher = TeacherProfile::query()->create([
            'name' => 'Rated Teacher',
            'status' => 'approved',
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
}
