<?php

namespace App\Http\Controllers;

use App\Models\TeacherProfile;
use App\Models\User;
use App\Notifications\TeacherApplicationSubmittedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TeacherProfileController extends Controller
{
    public function deleteOwnDocument(Request $request, string $document): RedirectResponse
    {
        $profile = $request->user()?->teacherProfile;
        abort_unless($profile, 404);

        if ($document === 'nrc' || preg_match('/^nrc-(\d+)$/D', $document, $matches) === 1) {
            $files = array_values($profile->nrc_file ?? []);
            $index = $document === 'nrc' ? 0 : (int) $matches[1];
            $path = $files[$index] ?? null;
            if ($path !== null) {
                unset($files[$index]);
                $profile->nrc_file = array_values($files);
            }
        } elseif ($document === 'degree' || preg_match('/^degree-(\d+)$/D', $document, $matches) === 1) {
            $files = array_values($profile->degree_file ?? []);
            $index = $document === 'degree' ? 0 : (int) $matches[1];
            $path = $files[$index] ?? null;
            if ($path !== null) {
                unset($files[$index]);
                $profile->degree_file = array_values($files);
            }
        } elseif (preg_match('/^household-(\d+)$/D', $document, $matches) === 1) {
            $files = array_values($profile->household_registration_file ?? []);
            $index = (int) $matches[1];
            $path = $files[$index] ?? null;
            if ($path !== null) {
                unset($files[$index]);
                $profile->household_registration_file = array_values($files);
            }
        } elseif (preg_match('/^other-(\d+)$/D', $document, $matches) === 1) {
            $files = array_values($profile->other_files ?? []);
            $index = (int) $matches[1];
            $path = $files[$index] ?? null;
            if ($path !== null) {
                unset($files[$index]);
                $profile->other_files = array_values($files);
            }
        } elseif (preg_match('/^certificate-(\d+)$/D', $document, $matches) === 1) {
            $files = array_values($profile->other_certificates ?? []);
            $index = (int) $matches[1];
            $path = $files[$index] ?? null;
            if ($path !== null) {
                unset($files[$index]);
                $profile->other_certificates = array_values($files);
            }
        } else {
            abort(404);
        }

        if (is_string($path) && str_starts_with($path, 'teacher-profiles/')) {
            Storage::disk('public')->delete($path);
        }

        $profile->save();

        return redirect()->back()->with('success', 'The document was deleted successfully.');
    }

    public function downloadOwnDocument(Request $request, string $document): StreamedResponse
    {
        $profile = $request->user()?->teacherProfile;
        abort_unless($profile, 404);

        if ($document === 'nrc' || preg_match('/^nrc-(\d+)$/D', $document, $matches) === 1) {
            $index = $document === 'nrc' ? 0 : (int) $matches[1];
            $path = array_values($profile->nrc_file ?? [])[$index] ?? null;
        } elseif ($document === 'degree' || preg_match('/^degree-(\d+)$/D', $document, $matches) === 1) {
            $index = $document === 'degree' ? 0 : (int) $matches[1];
            $path = array_values($profile->degree_file ?? [])[$index] ?? null;
        } elseif (preg_match('/^household-(\d+)$/D', $document, $matches) === 1) {
            $path = array_values($profile->household_registration_file ?? [])[(int) $matches[1]] ?? null;
        } elseif (preg_match('/^other-(\d+)$/D', $document, $matches) === 1) {
            $path = array_values($profile->other_files ?? [])[(int) $matches[1]] ?? null;
        } elseif (preg_match('/^certificate-(\d+)$/D', $document, $matches) === 1) {
            $path = array_values($profile->other_certificates ?? [])[(int) $matches[1]] ?? null;
        } else {
            abort(404);
        }

        abort_unless(is_string($path) && str_starts_with($path, 'teacher-profiles/'), 404);

        $storage = Storage::disk('public');
        abort_unless($storage->exists($path), 404);

        return $storage->download($path);
    }

    public function update(Request $request): RedirectResponse
    {
        return $this->store($request);
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'profile_photo' => ['required', 'image', 'max:2048'],
        ]);

        $profile = $request->user()?->teacherProfile()->first();

        if (! $profile) {
            return redirect()->back()->withErrors([
                'profile_photo' => 'Create your teacher profile before uploading a photo.',
            ]);
        }

        if ($profile->profile_photo) {
            Storage::disk('public')->delete($profile->profile_photo);
        }

        $profile->profile_photo = $request->file('profile_photo')->store('teacher-profiles', 'public');
        $profile->save();

        return redirect()->back()->with('success', 'Your profile photo was updated successfully.');
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->isMethod('POST')) {
            abort_unless(
                $request->user()->canApplyForTeacherProfile(),
                403,
                'A teacher application is already pending or approved. You can apply again only after it is rejected.'
            );
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'in:male,female'],
            'dob' => ['nullable', 'date'],
            'nationality' => ['nullable', 'string', 'max:255'],
            'nrc' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'social_media_link' => ['nullable', 'url', 'max:255'],
            'city' => ['nullable', 'exists:cities,id'],
            'township' => ['nullable', 'exists:townships,id'],
            'detail_add' => ['nullable', 'string', 'max:500'],
            'degree' => ['nullable', 'string', 'max:255'],
            'graduated_year' => ['nullable', 'date'],
            'university_school' => ['nullable', 'string', 'max:255'],
            'career_level' => ['nullable', 'string', 'max:255'],
            'experience_year' => ['nullable', 'string', 'max:255'],
            'experience' => ['nullable', 'string'],
            'teaching_video' => ['nullable', 'url', 'max:255'],
            'modes' => ['nullable', 'array'],
            'modes.*' => ['in:onsite,online'],
            'selectedClasses' => ['nullable', 'array'],
            'selectedClasses.*' => ['exists:classes,id'],
            'selectedTownships' => ['nullable', 'array'],
            'selectedTownships.*' => ['exists:townships,id'],
            'selectedSubjects' => ['nullable', 'array'],
            'selectedSubjects.*' => ['exists:subjects,id'],
            'other_subjects' => ['nullable', 'string', 'max:2000'],
            'fees' => ['nullable', 'string', 'max:255'],
            'payout_payment_method' => [
                'nullable',
                'in:kpay,cb_pay,aya_pay,bank_transfer,other',
                'required_with:payout_account_name,payout_account_number,payout_bank_name,payout_other_details',
            ],
            'payout_account_name' => ['nullable', 'string', 'max:120'],
            'payout_account_number' => ['nullable', 'string', 'max:120', 'required_with:payout_payment_method'],
            'payout_bank_name' => ['nullable', 'string', 'max:120', 'required_if:payout_payment_method,bank_transfer,other'],
            'payout_other_details' => ['nullable', 'string', 'max:500'],
            'nrc_file' => ['nullable', 'array'],
            'nrc_file.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'degree_file' => ['nullable', 'array'],
            'degree_file.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'household_registration_file' => ['nullable', 'array'],
            'household_registration_file.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'other_files' => ['nullable', 'array'],
            'other_files.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'other_certificate_files' => ['nullable', 'array'],
            'other_certificate_files.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $profile = $request->user()?->teacherProfile()->firstOrNew() ?? new TeacherProfile();

        $nrcFiles = $profile->nrc_file ?? [];
        foreach ($request->file('nrc_file', []) as $file) {
            $nrcFiles[] = $file->store('teacher-profiles', 'public');
        }
        $validated['nrc_file'] = $nrcFiles;

        $degreeFiles = $profile->degree_file ?? [];
        foreach ($request->file('degree_file', []) as $file) {
            $degreeFiles[] = $file->store('teacher-profiles', 'public');
        }
        $validated['degree_file'] = $degreeFiles;

        $householdRegistrationFiles = $profile->household_registration_file ?? [];
        foreach ($request->file('household_registration_file', []) as $file) {
            $householdRegistrationFiles[] = $file->store('teacher-profiles', 'public');
        }
        $validated['household_registration_file'] = $householdRegistrationFiles;

        $otherFiles = $profile->other_files ?? [];
        if ($request->hasFile('other_files')) {
            foreach ($request->file('other_files') as $file) {
                $otherFiles[] = $file->store('teacher-profiles', 'public');
            }
        }

        $otherCertificates = $profile->other_certificates ?? [];
        foreach ($request->file('other_certificate_files', []) as $file) {
            $otherCertificates[] = $file->store('teacher-profiles', 'public');
        }
        $validated['other_files'] = $otherFiles;

        $profile->fill([
            'user_id' => $request->user()?->id ?? $profile->user_id,
            'name' => $validated['name'],
            'gender' => $validated['gender'] ?? null,
            'dob' => $validated['dob'] ?? null,
            'nationality' => $validated['nationality'] ?? null,
            'nrc' => $validated['nrc'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'social_media_link' => $validated['social_media_link'] ?? null,
            'city_id' => $validated['city'] ?? null,
            'township_id' => $validated['township'] ?? null,
            'detail_address' => $validated['detail_add'] ?? null,
            'degree' => $validated['degree'] ?? null,
            'graduated_at' => $validated['graduated_year'] ?? null,
            'university_school' => $validated['university_school'] ?? null,
            'career_level' => $validated['career_level'] ?? null,
            'experience_year' => $validated['experience_year'] ?? null,
            'preferred_subject_ids' => $validated['selectedSubjects'] ?? [],
            'other_subjects' => $validated['other_subjects'] ?? null,
            'preferred_class_ids' => $validated['selectedClasses'] ?? [],
            'preferred_township_ids' => $validated['selectedTownships'] ?? [],
            'experience' => $validated['experience'] ?? null,
            'teaching_video' => $validated['teaching_video'] ?? null,
            'teaching_modes' => $validated['modes'] ?? [],
            'fees' => $validated['fees'] ?? null,
            'payout_payment_method' => $validated['payout_payment_method'] ?? null,
            'payout_account_name' => $validated['payout_account_name'] ?? null,
            'payout_account_number' => $validated['payout_account_number'] ?? null,
            'payout_bank_name' => $validated['payout_bank_name'] ?? null,
            'payout_other_details' => $validated['payout_other_details'] ?? null,
            'nrc_file' => $validated['nrc_file'] ?? null,
            'degree_file' => $validated['degree_file'] ?? null,
            'household_registration_file' => $validated['household_registration_file'] ?? [],
            'other_files' => $validated['other_files'] ?? [],
            'other_certificates' => $otherCertificates,
            'status' => $request->isMethod('PUT') ? $profile->status : 'pending',
        ]);

        $profile->save();

        if ($request->isMethod('POST') && $profile->status === 'pending') {
            User::query()
                ->whereHas('userRole', fn ($query) => $query->where('role', 'admin'))
                ->get()
                ->each(fn (User $admin) => $admin->notify(
                    new TeacherApplicationSubmittedNotification($profile)
                ));
        }

        $message = $request->isMethod('PUT')
            ? 'Your teacher profile was updated successfully.'
            : 'Your teacher application was submitted successfully and is waiting for admin approval.';

        $redirect = $request->isMethod('PUT')
            ? redirect()->back()
            : redirect()->route('teacher.profile.detail');

        return $redirect
            ->with('success', $message)
            ->with('teacherCode', $profile->teacher_code);
    }
}
