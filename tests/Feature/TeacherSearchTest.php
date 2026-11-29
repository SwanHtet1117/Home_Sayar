<?php

namespace Tests\Feature;

use App\Models\TeacherProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_search_shows_matching_approved_profiles_only(): void
    {
        TeacherProfile::query()->create([
            'name' => 'Searchable Physics Tutor',
            'degree' => 'M.Sc Physics',
            'other_subjects' => 'Coding, Robotics',
            'status' => 'approved',
        ]);
        TeacherProfile::query()->create([
            'name' => 'Searchable Pending Tutor',
            'status' => 'pending',
        ]);
        TeacherProfile::query()->create([
            'name' => 'Unrelated Approved Tutor',
            'status' => 'approved',
        ]);

        $this->get(route('parent.search_teacher', ['q' => 'Searchable']))
            ->assertOk()
            ->assertSee('Searchable Physics Tutor')
            ->assertSee('Coding၊ Robotics')
            ->assertDontSee('Searchable Pending Tutor')
            ->assertDontSee('Unrelated Approved Tutor')
            ->assertSee('1 ဦး');
    }
}
