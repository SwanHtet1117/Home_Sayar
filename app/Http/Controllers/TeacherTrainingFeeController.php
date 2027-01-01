<?php

namespace App\Http\Controllers;

use App\Models\TeacherProfile;
use App\Models\TrainingFeeRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeacherTrainingFeeController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = $this->teacher($request);
        $rates = $teacher->trainingFeeRates()
            ->where('rate_type', TrainingFeeRate::TYPE_TEACHER)
            ->with(['subject', 'schoolClass'])
            ->latest()
            ->get();

        $subjectIds = collect($teacher->preferred_subject_ids ?? [])->map(fn ($id) => (int) $id);
        $classIds = collect($teacher->preferred_class_ids ?? [])->map(fn ($id) => (int) $id);
        $subjects = DB::table('subjects')->whereIn('id', $subjectIds)->orderBy('name')->get(['id', 'name']);
        $classes = DB::table('classes')->whereIn('id', $classIds)->orderBy('name')->get(['id', 'name']);

        return view('teacher.training_fees', compact('teacher', 'rates', 'subjects', 'classes'));
    }

    public function edit(Request $request, TrainingFeeRate $rate): View
    {
        $teacher = $this->teacher($request);
        $this->authorizeRate($teacher, $rate);

        $rates = $teacher->trainingFeeRates()
            ->where('rate_type', TrainingFeeRate::TYPE_TEACHER)
            ->with(['subject', 'schoolClass'])
            ->latest()
            ->get();

        $subjectIds = collect($teacher->preferred_subject_ids ?? [])->map(fn ($id) => (int) $id);
        $classIds = collect($teacher->preferred_class_ids ?? [])->map(fn ($id) => (int) $id);
        $subjects = DB::table('subjects')->whereIn('id', $subjectIds)->orderBy('name')->get(['id', 'name']);
        $classes = DB::table('classes')->whereIn('id', $classIds)->orderBy('name')->get(['id', 'name']);
        $editingRate = $rate;

        return view('teacher.training_fees', compact('teacher', 'rates', 'subjects', 'classes', 'editingRate'));
    }

    public function store(Request $request): RedirectResponse
    {
        $teacher = $this->teacher($request);
        $subjectIds = collect($teacher->preferred_subject_ids ?? [])->map(fn ($id) => (int) $id)->all();
        $classIds = collect($teacher->preferred_class_ids ?? [])->map(fn ($id) => (int) $id)->all();
        $modes = $teacher->teaching_modes ?? [];

        $validated = $request->validate([
            'subject_id' => ['required', 'integer', Rule::in($subjectIds)],
            'class_id' => ['required', 'integer', Rule::in($classIds)],
            'teaching_mode' => ['required', Rule::in($modes)],
            'hours_per_day' => ['required', 'numeric', 'gt:0', 'max:16', 'decimal:0,2'],
            'days_per_week' => ['required', 'integer', 'min:1', 'max:7'],
            'student_count' => ['required', 'integer', 'min:1', 'max:100'],
            'monthly_fee' => ['required', 'numeric', 'gt:0', 'max:9999999999.99', 'decimal:0,2'],
        ]);

        $duplicate = $teacher->trainingFeeRates()
            ->where('rate_type', TrainingFeeRate::TYPE_TEACHER)
            ->where('subject_id', $validated['subject_id'])
            ->where('class_id', $validated['class_id'])
            ->where('teaching_mode', $validated['teaching_mode'])
            ->where('hours_per_day', $validated['hours_per_day'])
            ->where('days_per_week', $validated['days_per_week'])
            ->where('student_count', $validated['student_count'])
            ->exists();

        if ($duplicate) {
            return back()->withErrors([
                'fee_rate' => 'A fee already exists for this subject, class, mode, hours, and student count.',
            ])->withInput();
        }

        $teacher->trainingFeeRates()->create([
            ...$validated,
            'rate_type' => TrainingFeeRate::TYPE_TEACHER,
        ]);

        return back()->with('success', 'Your monthly training fee was added.');
    }

    public function update(Request $request, TrainingFeeRate $rate): RedirectResponse
    {
        $teacher = $this->teacher($request);
        $this->authorizeRate($teacher, $rate);
        $subjectIds = collect($teacher->preferred_subject_ids ?? [])->map(fn ($id) => (int) $id)->all();
        $classIds = collect($teacher->preferred_class_ids ?? [])->map(fn ($id) => (int) $id)->all();
        $modes = $teacher->teaching_modes ?? [];

        $validated = $request->validate([
            'subject_id' => ['required', 'integer', Rule::in($subjectIds)],
            'class_id' => ['required', 'integer', Rule::in($classIds)],
            'teaching_mode' => ['required', Rule::in($modes)],
            'hours_per_day' => ['required', 'numeric', 'gt:0', 'max:16', 'decimal:0,2'],
            'days_per_week' => ['required', 'integer', 'min:1', 'max:7'],
            'student_count' => ['required', 'integer', 'min:1', 'max:100'],
            'monthly_fee' => ['required', 'numeric', 'gt:0', 'max:9999999999.99', 'decimal:0,2'],
        ]);

        $duplicate = $teacher->trainingFeeRates()
            ->where('rate_type', TrainingFeeRate::TYPE_TEACHER)
            ->where('id', '!=', $rate->getKey())
            ->where('subject_id', $validated['subject_id'])
            ->where('class_id', $validated['class_id'])
            ->where('teaching_mode', $validated['teaching_mode'])
            ->where('hours_per_day', $validated['hours_per_day'])
            ->where('days_per_week', $validated['days_per_week'])
            ->where('student_count', $validated['student_count'])
            ->exists();

        if ($duplicate) {
            return back()->withErrors([
                'fee_rate' => 'A fee already exists for this subject, class, mode, hours, and student count.',
            ])->withInput();
        }

        $rate->fill([
            ...$validated,
            'rate_type' => TrainingFeeRate::TYPE_TEACHER,
        ])->save();

        return redirect()->route('teacher.training-fees.index')->with('success', 'Your monthly training fee was updated.');
    }

    public function delete(Request $request, TrainingFeeRate $rate): RedirectResponse
    {
        $teacher = $this->teacher($request);
        $this->authorizeRate($teacher, $rate);

        $rate->delete();

        return back()->with('success', 'Your training fee was removed.');
    }

    private function authorizeRate(TeacherProfile $teacher, TrainingFeeRate $rate): void
    {
        abort_unless(
            (int) $rate->teacher_profile_id === (int) $teacher->getKey()
                && $rate->rate_type === TrainingFeeRate::TYPE_TEACHER,
            404,
        );
    }

    private function teacher(Request $request): TeacherProfile
    {
        abort_unless($request->user()->canAccessRoleFeature('teacher'), 403);

        return $request->user()->teacherProfile()->where('status', 'approved')->firstOrFail();
    }
}
