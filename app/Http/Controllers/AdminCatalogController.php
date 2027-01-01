<?php

namespace App\Http\Controllers;

use App\Models\ClassGroup;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\SubjectCategory;
use App\Models\TeacherProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCatalogController extends Controller
{
    public function index(): View
    {
        $this->ensureAdmin();

        $subjects = Subject::query()->with('category')->orderBy('name')->get();
        $classes = SchoolClass::query()->with('group')->orderBy('sort_order')->orderBy('name')->get();
        $categories = SubjectCategory::query()->orderBy('name')->get(['id', 'name']);
        $groups = ClassGroup::query()->orderBy('sort_order')->orderBy('name')->get(['id', 'name']);

        return view('admin.catalog', compact('subjects', 'classes', 'categories', 'groups'));
    }

    public function storeSubject(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:subjects,name'],
            'slug' => ['required', 'string', 'alpha_dash:ascii', 'max:255', 'unique:subjects,slug'],
            'category_id' => ['nullable', 'integer', 'exists:subject_categories,id'],
        ]);

        Subject::query()->create($validated);

        return redirect()->route('admin.catalog.index', ['section' => 'add'])->with('success', 'Course added.');
    }

    public function updateSubject(Request $request, Subject $subject): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('subjects', 'name')->ignore($subject->id)],
            'slug' => ['required', 'string', 'alpha_dash:ascii', 'max:255', Rule::unique('subjects', 'slug')->ignore($subject->id)],
            'category_id' => ['nullable', 'integer', 'exists:subject_categories,id'],
        ]);

        $previousSlug = $subject->slug;
        DB::transaction(function () use ($subject, $validated, $previousSlug): void {
            $subject->update($validated);

            if ($previousSlug !== $subject->slug) {
                DB::table('teacher_requests')
                    ->where('subject', $previousSlug)
                    ->update(['subject' => $subject->slug]);
            }
        });

        return redirect()->route('admin.catalog.index', ['section' => 'manage'])->with('success', 'Course updated.');
    }

    public function deleteSubject(Subject $subject): RedirectResponse
    {
        $this->ensureAdmin();

        $blockedByHistoricalData = DB::transaction(function () use ($subject): bool {
            $subject = Subject::query()->whereKey($subject->getKey())->lockForUpdate()->firstOrFail();
            $hasRequests = DB::table('teacher_requests')->where('subject', $subject->slug)->exists();
            $hasFeeRules = DB::table('training_fee_rates')->where('subject_id', $subject->id)->exists();

            if ($hasRequests || $hasFeeRules) {
                return true;
            }

            $teacherProfiles = TeacherProfile::query()
                ->where(function ($query) use ($subject): void {
                    $query->whereJsonContains('preferred_subject_ids', (int) $subject->id)
                        ->orWhereJsonContains('preferred_subject_ids', (string) $subject->id);
                })
                ->lockForUpdate()
                ->get();

            foreach ($teacherProfiles as $teacherProfile) {
                $remainingSubjectIds = collect($teacherProfile->preferred_subject_ids ?? [])
                    ->reject(fn ($id): bool => (string) $id === (string) $subject->id)
                    ->values()
                    ->all();

                $teacherProfile->update(['preferred_subject_ids' => $remainingSubjectIds]);
            }

            $subject->delete();

            return false;
        });

        if ($blockedByHistoricalData) {
            return back()->withErrors([
                'subject' => 'This course is used by a training request or fee rule and cannot be deleted.',
            ]);
        }

        return redirect()->route('admin.catalog.index', ['section' => 'manage'])->with('success', 'Course deleted.');
    }

    public function storeClass(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:classes,name'],
            'slug' => ['required', 'string', 'alpha_dash:ascii', 'max:255', 'unique:classes,slug'],
            'group_id' => ['nullable', 'integer', 'exists:class_groups,id'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ]);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        SchoolClass::query()->create($validated);

        return redirect()->route('admin.catalog.index', ['section' => 'add'])->with('success', 'Class added.');
    }

    public function updateClass(Request $request, SchoolClass $schoolClass): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('classes', 'name')->ignore($schoolClass->id)],
            'slug' => ['required', 'string', 'alpha_dash:ascii', 'max:255', Rule::unique('classes', 'slug')->ignore($schoolClass->id)],
            'group_id' => ['nullable', 'integer', 'exists:class_groups,id'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ]);
        if ($request->has('sort_order')) {
            $validated['sort_order'] = $validated['sort_order'] ?? 0;
        }

        $previousSlug = $schoolClass->slug;
        DB::transaction(function () use ($schoolClass, $validated, $previousSlug): void {
            $schoolClass->update($validated);

            if ($previousSlug !== $schoolClass->slug) {
                DB::table('teacher_requests')
                    ->where('class', $previousSlug)
                    ->update(['class' => $schoolClass->slug]);
            }
        });

        return redirect()->route('admin.catalog.index', ['section' => 'manage'])->with('success', 'Class updated.');
    }

    public function deleteClass(SchoolClass $schoolClass): RedirectResponse
    {
        $this->ensureAdmin();
        $isUsed = DB::table('teacher_profiles')
            ->where(function ($query) use ($schoolClass): void {
                $query->whereJsonContains('preferred_class_ids', (int) $schoolClass->id)
                    ->orWhereJsonContains('preferred_class_ids', (string) $schoolClass->id);
            })
            ->exists()
            || DB::table('teacher_requests')->where('class', $schoolClass->slug)->exists()
            || DB::table('training_fee_rates')->where('class_id', $schoolClass->id)->exists();

        if ($isUsed) {
            return back()->withErrors([
                'class' => 'This class is used by a teacher, training request, or fee rule and cannot be deleted.',
            ]);
        }

        $schoolClass->delete();

        return redirect()->route('admin.catalog.index', ['section' => 'manage'])->with('success', 'Class deleted.');
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);
    }
}
