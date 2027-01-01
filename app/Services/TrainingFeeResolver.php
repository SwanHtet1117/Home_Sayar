<?php

namespace App\Services;

use App\Models\TeacherProfile;
use App\Models\TrainingFeeRate;
use Illuminate\Support\Facades\DB;

class TrainingFeeResolver
{
    /**
     * @param  array<string, mixed>  $requestData
     * @return array{amount: float, snapshot: array<string, mixed>}|null
     */
    public function resolve(array $requestData, ?TeacherProfile $teacher = null): ?array
    {
        $subjectId = DB::table('subjects')->where('slug', $requestData['subject'])->value('id');
        $classId = DB::table('classes')->where('slug', $requestData['class'])->value('id');

        if (! $subjectId || ! $classId) {
            return null;
        }

        $rates = TrainingFeeRate::query()
            ->where('subject_id', $subjectId)
            ->where('class_id', $classId)
            ->where('hours_per_day', $requestData['hours_per_day'] ?? 1)
            ->where('student_count', $requestData['student_count'])
            ->where(function ($query) use ($requestData): void {
                $query->whereNull('teaching_mode')
                    ->orWhere('teaching_mode', $requestData['teaching_mode']);
            })
            ->get()
            ->filter(fn (TrainingFeeRate $rate): bool => $this->isApplicable($rate, $teacher))
            ->filter(fn (TrainingFeeRate $rate): bool => $this->matchesWeeklySchedule($rate, $requestData['teaching_days'] ?? ''))
            ->values();

        if ($rates->isEmpty()) {
            return null;
        }

        $bestPriority = $rates->min(fn (TrainingFeeRate $rate): int => $this->ratePriority($rate, $teacher));
        $bestPriorityRates = $rates->filter(fn (TrainingFeeRate $rate): bool => $this->ratePriority($rate, $teacher) === $bestPriority);
        $exactModeRates = $bestPriorityRates->filter(
            fn (TrainingFeeRate $rate): bool => $rate->teaching_mode === $requestData['teaching_mode']
        );
        $bestRates = $exactModeRates->isNotEmpty() ? $exactModeRates : $bestPriorityRates;

        if ($bestRates->count() !== 1) {
            return null;
        }

        $rate = $bestRates->first();

        return [
            'amount' => (float) $rate->monthly_fee,
            'snapshot' => [
                'rate_id' => $rate->getKey(),
                'rate_type' => $rate->rate_type,
                'teacher_level_id' => $rate->teacher_level_id,
                'teacher_profile_id' => $rate->teacher_profile_id,
                'subject_id' => $rate->subject_id,
                'class_id' => $rate->class_id,
                'teaching_mode' => $rate->teaching_mode,
                'hours_per_day' => (float) $rate->hours_per_day,
                'days_per_week' => $rate->days_per_week,
                'student_count' => $rate->student_count,
                'monthly_fee' => (float) $rate->monthly_fee,
            ],
        ];
    }

    private function isApplicable(TrainingFeeRate $rate, ?TeacherProfile $teacher): bool
    {
        if ($rate->rate_type === TrainingFeeRate::TYPE_DEFAULT) {
            return $rate->teacher_profile_id === null
                && ($rate->teacher_level_id === null
                    || ($teacher && (int) $rate->teacher_level_id === (int) $teacher->teacher_level_id));
        }

        return $teacher !== null
            && (int) $rate->teacher_profile_id === (int) $teacher->getKey()
            && in_array($rate->rate_type, [TrainingFeeRate::TYPE_TEACHER, TrainingFeeRate::TYPE_ADMIN_OVERRIDE], true);
    }

    private function ratePriority(TrainingFeeRate $rate, ?TeacherProfile $teacher): int
    {
        return match ($rate->rate_type) {
            TrainingFeeRate::TYPE_ADMIN_OVERRIDE => 0,
            TrainingFeeRate::TYPE_TEACHER => 1,
            TrainingFeeRate::TYPE_DEFAULT => $teacher
                && $rate->teacher_level_id !== null
                && (int) $rate->teacher_level_id === (int) $teacher->teacher_level_id ? 2 : 3,
            default => 4,
        };
    }

    private function matchesWeeklySchedule(TrainingFeeRate $rate, string $teachingDays): bool
    {
        $dayCount = $this->dayCount($teachingDays);

        return $dayCount === null || (int) $rate->days_per_week === $dayCount;
    }

    private function dayCount(string $teachingDays): ?int
    {
        $days = [
            'monday' => 'mon', 'tuesday' => 'tue', 'wednesday' => 'wed',
            'thursday' => 'thu', 'friday' => 'fri', 'saturday' => 'sat', 'sunday' => 'sun',
        ];
        $found = [];
        foreach ($days as $day => $short) {
            if (preg_match('/\b(?:'.$day.'|'.$short.')\b/i', $teachingDays)) {
                $found[] = $short;
            }
        }

        if ($found !== []) {
            return count($found);
        }

        if (preg_match('/\b([1-7])\s+days?\b/i', $teachingDays, $matches)) {
            return (int) $matches[1];
        }

        return null;
    }
}
