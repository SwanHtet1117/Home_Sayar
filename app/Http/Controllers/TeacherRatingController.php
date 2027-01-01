<?php

namespace App\Http\Controllers;

use App\Models\TeacherProfile;
use App\Models\TeacherRating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeacherRatingController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureParent($request);

        $teachers = TeacherProfile::query()
            ->where('status', 'approved')
            ->whereDate('annual_membership_expires_at', '>=', today())
            ->whereHas('user', fn ($query) => $query
                ->whereNotNull('email_verified_at')
                ->whereHas('userRole', fn ($roleQuery) => $roleQuery->where('role', 'teacher')))
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->orderBy('name')
            ->get(['id', 'name']);
        $ratings = TeacherRating::query()
            ->where('user_id', $request->user()->id)
            ->whereIn('teacher_profile_id', $teachers->pluck('id'))
            ->get()
            ->keyBy('teacher_profile_id');

        return view('parent.teacher_rating', compact('teachers', 'ratings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureParent($request);

        $validated = $request->validate([
            'teacher_profile_id' => ['required', 'integer', 'exists:teacher_profiles,id'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ]);

        $teacher = TeacherProfile::query()
            ->where('status', 'approved')
            ->whereDate('annual_membership_expires_at', '>=', today())
            ->whereHas('user', fn ($query) => $query
                ->whereNotNull('email_verified_at')
                ->whereHas('userRole', fn ($roleQuery) => $roleQuery->where('role', 'teacher')))
            ->findOrFail($validated['teacher_profile_id']);

        TeacherRating::query()->updateOrCreate(
            [
                'teacher_profile_id' => $teacher->id,
                'user_id' => $request->user()->id,
            ],
            [
                'rating' => $validated['rating'],
                'feedback' => $validated['feedback'] ?? null,
            ]
        );

        return redirect()
            ->route('parent.teacher.rating', ['teacher_profile_id' => $teacher->id])
            ->with('success', 'Your teacher rating was saved successfully.');
    }

    private function ensureParent(Request $request): void
    {
        abort_unless(
            $request->user()?->canAccessRoleFeature('parent'),
            403,
            'Only verified parent accounts can rate teachers.'
        );
    }
}
