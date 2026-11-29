<?php

namespace Tests\Feature;

use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeacherProfileApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_teacher_application_confirms_submission_and_pending_admin_approval(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('teacher.profile.submit'))
            ->post(route('teacher.profile.store'), ['name' => 'Teacher Applicant']);

        $response->assertRedirect(route('teacher.profile.submit'))
            ->assertSessionHas(
                'success',
                'Your teacher application was submitted successfully and is waiting for admin approval.'
            );

        $this->assertDatabaseHas('teacher_profiles', [
            'user_id' => $user->id,
            'name' => 'Teacher Applicant',
            'status' => 'pending',
        ]);
    }

    public function test_profile_update_appends_uploaded_other_documents(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $existingPath = UploadedFile::fake()->create('existing.pdf', 10, 'application/pdf')
            ->store('teacher-profiles', 'public');
        $profile = TeacherProfile::create([
            'user_id' => $user->id,
            'name' => 'Teacher',
            'other_files' => [$existingPath],
        ]);

        $newDocument = UploadedFile::fake()->create('new.pdf', 10, 'application/pdf');
        $response = $this->actingAs($user)
            ->put(route('teacher.profile.update'), [
                'name' => $profile->name,
                'other_files' => [$newDocument],
            ]);

        $response->assertRedirect();
        $this->assertCount(2, $profile->fresh()->other_files);
    }

    public function test_profile_edit_update_appends_other_documents_and_certificates(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $existingNrcDocument = UploadedFile::fake()->create('existing-nrc.pdf', 10, 'application/pdf')
            ->store('teacher-profiles', 'public');
        $existingDegreeCertificate = UploadedFile::fake()->create('existing-degree.pdf', 10, 'application/pdf')
            ->store('teacher-profiles', 'public');
        $profile = TeacherProfile::create([
            'user_id' => $user->id,
            'name' => 'Teacher',
            'other_files' => [$existingNrcDocument],
            'other_certificates' => [$existingDegreeCertificate],
        ]);

        $response = $this->actingAs($user)
            ->put(route('teacher.profile.update'), [
                'name' => $profile->name,
                'other_files' => [
                    UploadedFile::fake()->create('additional-nrc.pdf', 10, 'application/pdf'),
                ],
                'other_certificate_files' => [
                    UploadedFile::fake()->create('additional-degree.pdf', 10, 'application/pdf'),
                ],
            ]);

        $response->assertRedirect();
        $updatedProfile = $profile->fresh();
        $this->assertCount(2, $updatedProfile->other_files);
        $this->assertCount(2, $updatedProfile->other_certificates);
        foreach (array_merge($updatedProfile->other_files, $updatedProfile->other_certificates) as $path) {
            Storage::disk('public')->assertExists($path);
        }
    }

    public function test_teacher_application_saves_other_documents_and_certificates(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('teacher.profile.store'), [
                'name' => 'Teacher Applicant',
                'nrc_file' => [
                    UploadedFile::fake()->create('nrc-front.pdf', 10, 'application/pdf'),
                    UploadedFile::fake()->create('nrc-back.pdf', 10, 'application/pdf'),
                ],
                'degree_file' => [
                    UploadedFile::fake()->create('degree-one.pdf', 10, 'application/pdf'),
                    UploadedFile::fake()->create('degree-two.pdf', 10, 'application/pdf'),
                ],
                'other_files' => [
                    UploadedFile::fake()->create('nrc-front.pdf', 10, 'application/pdf'),
                    UploadedFile::fake()->create('nrc-back.pdf', 10, 'application/pdf'),
                ],
                'other_certificate_files' => [
                    UploadedFile::fake()->create('degree-extra-one.pdf', 10, 'application/pdf'),
                    UploadedFile::fake()->create('degree-extra-two.pdf', 10, 'application/pdf'),
                ],
            ]);

        $response->assertRedirect();
        $profile = TeacherProfile::where('user_id', $user->id)->firstOrFail();

        $this->assertCount(2, $profile->nrc_file);
        $this->assertCount(2, $profile->degree_file);
        $this->assertCount(2, $profile->other_files);
        $this->assertCount(2, $profile->other_certificates);
        foreach (array_merge($profile->nrc_file, $profile->degree_file, $profile->other_files, $profile->other_certificates) as $path) {
            Storage::disk('public')->assertExists($path);
        }
    }

    public function test_profile_update_appends_nrc_and_degree_files(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $existingNrc = UploadedFile::fake()->create('existing-nrc.pdf', 10, 'application/pdf')
            ->store('teacher-profiles', 'public');
        $existingDegree = UploadedFile::fake()->create('existing-degree.pdf', 10, 'application/pdf')
            ->store('teacher-profiles', 'public');
        $profile = TeacherProfile::create([
            'user_id' => $user->id,
            'name' => 'Teacher',
            'nrc_file' => [$existingNrc],
            'degree_file' => [$existingDegree],
        ]);

        $response = $this->actingAs($user)
            ->put(route('teacher.profile.update'), [
                'name' => $profile->name,
                'nrc_file' => [UploadedFile::fake()->create('new-nrc.pdf', 10, 'application/pdf')],
                'degree_file' => [UploadedFile::fake()->create('new-degree.pdf', 10, 'application/pdf')],
            ]);

        $response->assertRedirect();
        $updatedProfile = $profile->fresh();
        $this->assertCount(2, $updatedProfile->nrc_file);
        $this->assertCount(2, $updatedProfile->degree_file);
        foreach (array_merge($updatedProfile->nrc_file, $updatedProfile->degree_file) as $path) {
            Storage::disk('public')->assertExists($path);
        }
    }

    public function test_profile_edit_shows_youtube_video_thumbnail(): void
    {
        $user = User::factory()->create();
        TeacherProfile::create([
            'user_id' => $user->id,
            'name' => 'Video Teacher',
            'teaching_video' => 'https://youtu.be/abc123xyz00',
        ]);

        $response = $this->actingAs($user)->get(route('teacher.profile.edit'));

        $response->assertOk()
            ->assertSee('https://img.youtube.com/vi/abc123xyz00/hqdefault.jpg');
    }
}
