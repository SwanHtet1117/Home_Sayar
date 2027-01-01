<?php

namespace Tests\Feature;

use App\Models\TeacherProfile;
use App\Models\User;
use App\Models\UserRole;
use App\Notifications\TeacherApplicationSubmittedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeacherProfileApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_teacher_application_cannot_be_submitted_again(): void
    {
        $user = User::factory()->create();
        TeacherProfile::create([
            'user_id' => $user->id,
            'name' => 'Existing Applicant',
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->get(route('teacher.profile.submit'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('teacher.profile.store'), ['name' => 'Second Applicant'])
            ->assertForbidden();

        $this->assertDatabaseCount('teacher_profiles', 1);
        $this->assertDatabaseHas('teacher_profiles', [
            'user_id' => $user->id,
            'name' => 'Existing Applicant',
        ]);
    }

    public function test_successful_teacher_application_confirms_submission_and_pending_admin_approval(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('teacher.profile.submit'))
            ->post(route('teacher.profile.store'), ['name' => 'Teacher Applicant']);

        $response->assertRedirect(route('teacher.profile.detail'))
            ->assertSessionHas(
                'success',
                'Your teacher application was submitted successfully and is waiting for admin approval.'
            )
            ->assertSessionHas('teacherCode');

        $this->assertDatabaseHas('teacher_profiles', [
            'user_id' => $user->id,
            'name' => 'Teacher Applicant',
            'status' => 'pending',
        ]);

        $profile = TeacherProfile::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertSame(sprintf('TCH-%06d', $profile->id), $profile->teacher_code);
        $response->assertSessionHas('teacherCode', $profile->teacher_code);

        $this->actingAs($user)
            ->get(route('teacher.profile.detail'))
            ->assertForbidden();
    }

    public function test_teacher_application_appears_in_the_admin_notification_menu(): void
    {
        $adminRole = UserRole::query()->where('role', 'admin')->firstOrFail();
        $admin = User::factory()->create(['user_role_id' => $adminRole->id]);
        $applicant = User::factory()->create();

        $this->actingAs($applicant)
            ->post(route('teacher.profile.store'), ['name' => 'Notification Applicant'])
            ->assertRedirect();

        $profile = TeacherProfile::query()->where('user_id', $applicant->id)->firstOrFail();
        $notification = $admin->notifications()
            ->where('type', TeacherApplicationSubmittedNotification::class)
            ->firstOrFail();
        $this->assertSame('New teacher application', $notification->data['title']);
        $this->assertStringContainsString('Notification Applicant', $notification->data['message']);
        $this->assertSame(
            route('admin.teachers.show', $profile, false),
            $notification->data['url'],
        );

        $this->actingAs($admin)
            ->get(route('admin.teacher_list'))
            ->assertOk()
            ->assertSee('New teacher application')
            ->assertSee('Notification Applicant');
    }

    public function test_teacher_profiles_with_duplicate_names_receive_distinct_teacher_codes(): void
    {
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();

        $this->actingAs($firstUser)
            ->post(route('teacher.profile.store'), ['name' => 'Alex Teacher'])
            ->assertRedirect();
        $this->actingAs($secondUser)
            ->post(route('teacher.profile.store'), ['name' => 'Alex Teacher'])
            ->assertRedirect();

        $profiles = TeacherProfile::query()
            ->whereIn('user_id', [$firstUser->id, $secondUser->id])
            ->get();

        $this->assertCount(2, $profiles);
        $this->assertNotSame($profiles[0]->teacher_code, $profiles[1]->teacher_code);
    }

    public function test_teacher_payout_details_are_saved_encrypted_and_shown_in_their_edit_form(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('teacher.profile.store'), [
                'name' => 'Teacher Applicant',
                'payout_payment_method' => 'kpay',
                'payout_account_name' => 'Teacher Applicant',
                'payout_account_number' => '09123456789',
            ])
            ->assertRedirect();

        $profile = TeacherProfile::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertSame('09123456789', $profile->payout_account_number);
        $this->assertNotSame(
            '09123456789',
            DB::table('teacher_profiles')->where('id', $profile->id)->value('payout_account_number')
        );

        $this->actingAs($user)
            ->get(route('teacher.profile.edit'))
            ->assertOk()
            ->assertSee('09123456789');
    }

    public function test_teacher_payout_method_requires_an_account_number(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('teacher.profile.store'), [
                'name' => 'Teacher Applicant',
                'payout_payment_method' => 'kpay',
            ])
            ->assertSessionHasErrors('payout_account_number');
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
                'household_registration_file' => [
                    UploadedFile::fake()->create('form-66.pdf', 10, 'application/pdf'),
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
        $this->assertCount(1, $profile->household_registration_file);
        $this->assertCount(2, $profile->other_files);
        $this->assertCount(2, $profile->other_certificates);
        foreach (array_merge($profile->nrc_file, $profile->degree_file, $profile->household_registration_file, $profile->other_files, $profile->other_certificates) as $path) {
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

    public function test_teacher_profile_detail_shows_the_teachers_payout_information(): void
    {
        $user = User::factory()->create();
        TeacherProfile::create([
            'user_id' => $user->id,
            'name' => 'Payout Profile Teacher',
            'payout_payment_method' => 'bank_transfer',
            'payout_account_name' => 'Payout Profile Teacher',
            'payout_account_number' => '09123456789',
            'payout_bank_name' => 'KBZ Bank',
            'payout_other_details' => 'Savings account',
        ]);

        $this->actingAs($user)
            ->get(route('teacher.profile.detail'))
            ->assertOk()
            ->assertSee('Payout information')
            ->assertSee('Bank transfer')
            ->assertSee('09123456789')
            ->assertSee('KBZ Bank')
            ->assertSee('Savings account');
    }
}
