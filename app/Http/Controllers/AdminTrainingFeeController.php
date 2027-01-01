<?php

namespace App\Http\Controllers;

use App\Models\TeacherLevel;
use App\Models\TeacherProfile;
use App\Models\TrainingFeeRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminTrainingFeeController extends Controller
{
    public function index(): View
    {
        $this->ensureAdmin();

        $levels = TeacherLevel::query()->orderBy('name')->get();
        $teachers = TeacherProfile::query()->with('teacherLevel')->orderBy('name')->get(['id', 'name', 'teacher_code', 'teacher_level_id']);
        $subjects = DB::table('subjects')->orderBy('name')->get(['id', 'name']);
        $classes = DB::table('classes')->orderBy('name')->get(['id', 'name']);
        $rates = TrainingFeeRate::query()
            ->with(['subject', 'schoolClass', 'teacherLevel', 'teacherProfile'])
            ->orderByDesc('created_at')
            ->paginate(25);

        return view('admin.training_fees', compact('levels', 'teachers', 'subjects', 'classes', 'rates'));
    }

    public function storeLevel(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:teacher_levels,name'],
        ]);

        TeacherLevel::query()->create($validated);

        return back()->with('success', 'Teacher pricing level added.');
    }

    public function updateLevel(Request $request, TeacherLevel $level): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('teacher_levels', 'name')->ignore($level->id)],
            'is_active' => ['required', 'boolean'],
        ]);

        $level->update($validated);

        return back()->with('success', 'Teacher pricing level updated.');
    }

    public function deleteLevel(TeacherLevel $level): RedirectResponse
    {
        $this->ensureAdmin();

        if ($level->teacherProfiles()->exists() || $level->trainingFeeRates()->exists()) {
            return back()->withErrors([
                'level' => 'This level is assigned to a teacher or fee rule. Deactivate it instead.',
            ]);
        }

        $level->delete();

        return back()->with('success', 'Teacher pricing level deleted.');
    }

    public function assignLevel(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'teacher_profile_id' => ['required', 'integer', 'exists:teacher_profiles,id'],
            'teacher_level_id' => ['required', 'integer', Rule::exists('teacher_levels', 'id')->where('is_active', true)],
        ]);

        $profile = TeacherProfile::query()->findOrFail($validated['teacher_profile_id']);
        $profile->update(['teacher_level_id' => $validated['teacher_level_id']]);

        return back()->with('success', 'Teacher pricing level assigned.');
    }

    public function storeRate(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $this->validateRate($request);
        $validated['rate_type'] = $validated['rate_type'] === TrainingFeeRate::TYPE_ADMIN_OVERRIDE
            ? TrainingFeeRate::TYPE_ADMIN_OVERRIDE
            : TrainingFeeRate::TYPE_DEFAULT;
        $validated['teacher_profile_id'] = $validated['rate_type'] === TrainingFeeRate::TYPE_ADMIN_OVERRIDE
            ? $validated['teacher_profile_id']
            : null;
        $validated['teacher_level_id'] = $validated['rate_type'] === TrainingFeeRate::TYPE_DEFAULT
            ? ($validated['teacher_level_id'] ?? null)
            : null;
        $this->assertRateIsUnique($validated);

        TrainingFeeRate::query()->create($validated);

        return back()->with('success', 'Training fee rule added.');
    }

    public function updateRate(Request $request, TrainingFeeRate $rate): RedirectResponse
    {
        $this->ensureAdmin();
        $validated = $request->validate([
            'monthly_fee' => ['required', 'numeric', 'gt:0', 'max:9999999999.99', 'decimal:0,2'],
        ]);

        $rate->update($validated);

        return back()->with('success', 'Training fee rule updated.');
    }

    public function deleteRate(TrainingFeeRate $rate): RedirectResponse
    {
        $this->ensureAdmin();
        $rate->delete();

        return back()->with('success', 'Training fee rule deleted.');
    }

    private function validateRate(Request $request): array
    {
        return $request->validate([
            'rate_type' => ['required', Rule::in([TrainingFeeRate::TYPE_DEFAULT, TrainingFeeRate::TYPE_ADMIN_OVERRIDE])],
            'teacher_profile_id' => [
                Rule::requiredIf($request->input('rate_type') === TrainingFeeRate::TYPE_ADMIN_OVERRIDE),
                'nullable',
                'integer',
                'exists:teacher_profiles,id',
            ],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'teacher_level_id' => [
                'nullable',
                'integer',
                Rule::exists('teacher_levels', 'id')->where('is_active', true),
            ],
            'teaching_mode' => ['nullable', Rule::in(['onsite', 'online'])],
            'hours_per_day' => ['required', 'numeric', 'gt:0', 'max:16', 'decimal:0,2'],
            'student_count' => ['required', 'integer', 'min:1', 'max:100'],
            'monthly_fee' => ['required', 'numeric', 'gt:0', 'max:9999999999.99', 'decimal:0,2'],
        ]);
    }

    private function assertRateIsUnique(array $attributes): void
    {
        $query = TrainingFeeRate::query()
            ->where('rate_type', $attributes['rate_type'])
            ->where('subject_id', $attributes['subject_id'])
            ->where('class_id', $attributes['class_id'])
            ->where('hours_per_day', $attributes['hours_per_day'])
            ->where('student_count', $attributes['student_count']);

        foreach (['teacher_profile_id', 'teacher_level_id', 'teaching_mode'] as $column) {
            $value = $attributes[$column] ?? null;
            $query->when($value === null, fn ($builder) => $builder->whereNull($column), fn ($builder) => $builder->where($column, $value));
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'rate' => 'A fee rule already exists for these settings. Edit or remove it instead.',
            ]);
        }
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);
    }
}
