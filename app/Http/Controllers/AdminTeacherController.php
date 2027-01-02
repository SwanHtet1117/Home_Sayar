<?php

namespace App\Http\Controllers;

use App\Models\TeacherProfile;
use App\Models\UserRole;
use App\Notifications\TeacherApplicationApprovedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminTeacherController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:pending,approved,rejected,banned'],
        ]);

        $profilesQuery = TeacherProfile::query()
            ->with(['user', 'city', 'township'])
            ->latest();

        if (! empty($validated['search'])) {
            $search = $validated['search'];

            $profilesQuery->where(function ($query) use ($search): void {
                $query->where('teacher_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (($validated['status'] ?? null) === 'banned') {
            $profilesQuery->whereHas('user', fn ($query) => $query->whereNotNull('banned_at'));
        } elseif (! empty($validated['status'])) {
            $profilesQuery->where('status', $validated['status']);
        }

        $profiles = $profilesQuery->paginate(15)->withQueryString();
        $subjectIds = $profiles->getCollection()
            ->flatMap(fn (TeacherProfile $profile) => $profile->preferred_subject_ids ?? [])
            ->filter()
            ->unique()
            ->values();
        $subjects = DB::table('subjects')
            ->whereIn('id', $subjectIds)
            ->pluck('name', 'id');

        return view('admin.teacher_list', compact('profiles', 'subjects'));
    }

    public function show(TeacherProfile $profile): View
    {
        $this->ensureAdmin();

        $profile->load([
            'user',
            'city',
            'township',
            'membershipPayments.user',
            'membershipPayments.reviewer',
            'trainingFeeRates.subject',
            'trainingFeeRates.schoolClass',
            'trainingFeeRates.teacherLevel',
        ]);
        $profile->loadAvg('ratings', 'rating');
        $profile->loadCount(['ratings']);
        $subjects = DB::table('subjects')
            ->whereIn('id', $profile->preferred_subject_ids ?? [])
            ->pluck('name');
        $classes = DB::table('classes')
            ->whereIn('id', $profile->preferred_class_ids ?? [])
            ->pluck('name');
        $preferredTownships = DB::table('townships')
            ->whereIn('id', $profile->preferred_township_ids ?? [])
            ->pluck('name');
        $documents = collect();

        foreach (array_values($profile->nrc_file ?? []) as $index => $path) {
            $documents->push([
                'label' => 'NRC document '.($index + 1),
                'url' => route('admin.teachers.documents.download', [$profile, 'nrc-'.$index]),
            ]);
        }

        foreach (array_values($profile->degree_file ?? []) as $index => $path) {
            $documents->push([
                'label' => 'Degree certificate '.($index + 1),
                'url' => route('admin.teachers.documents.download', [$profile, 'degree-'.$index]),
            ]);
        }

        foreach (array_values($profile->household_registration_file ?? []) as $index => $path) {
            $documents->push([
                'label' => 'Form-66 / household registration '.($index + 1),
                'url' => route('admin.teachers.documents.download', [$profile, 'household-'.$index]),
            ]);
        }

        foreach (array_values($profile->other_files ?? []) as $index => $path) {
            $documents->push([
                'label' => 'CV/Work Experiences '.($index + 1),
                'url' => route('admin.teachers.documents.download', [$profile, 'other-'.$index]),
            ]);
        }

        foreach (array_values($profile->other_certificates ?? []) as $index => $path) {
            $documents->push([
                'label' => 'Other certificate '.($index + 1),
                'url' => route('admin.teachers.documents.download', [$profile, 'certificate-'.$index]),
            ]);
        }

        return view('admin.teacher_detail', compact('profile', 'subjects', 'classes', 'preferredTownships', 'documents'));
    }

    public function downloadDocument(TeacherProfile $profile, string $document): StreamedResponse
    {
        $this->ensureAdmin();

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

    public function approve(TeacherProfile $profile): RedirectResponse
    {
        $this->ensureAdmin();

        if (! $profile->user) {
            return back()->withErrors(['user' => 'This teacher profile is not linked to a user account.']);
        }

        if (! $profile->hasActiveAnnualMembership()) {
            return back()->withErrors([
                'membership' => 'Verify the teacher annual membership payment before approving this application.',
            ]);
        }

        $teacherRole = UserRole::query()->where('role', 'teacher')->firstOrFail();

        DB::transaction(function () use ($profile, $teacherRole): void {
            $lockedProfile = TeacherProfile::query()
                ->whereKey($profile->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedProfile->status === 'approved') {
                return;
            }

            $lockedProfile->load('user');
            abort_unless($lockedProfile->user, 404);

            $lockedProfile->update(['status' => 'approved']);
            $lockedProfile->user->update(['user_role_id' => $teacherRole->id]);
            $lockedProfile->user->notify(new TeacherApplicationApprovedNotification($lockedProfile));
        });

        return back()->with('success', 'Teacher application approved successfully.');
    }

    public function reject(TeacherProfile $profile): RedirectResponse
    {
        $this->ensureAdmin();

        $basicRole = UserRole::query()->where('role', 'basic')->firstOrFail();

        DB::transaction(function () use ($profile, $basicRole): void {
            $profile->update(['status' => 'rejected']);

            if ($profile->user?->role === 'teacher') {
                $profile->user->update(['user_role_id' => $basicRole->id]);
            }
        });

        return back()->with('success', 'Teacher application rejected.');
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);
    }
}
