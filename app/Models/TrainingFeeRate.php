<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingFeeRate extends Model
{
    public const TYPE_DEFAULT = 'default';

    public const TYPE_TEACHER = 'teacher';

    public const TYPE_ADMIN_OVERRIDE = 'admin_override';

    protected $fillable = [
        'subject_id',
        'class_id',
        'teacher_level_id',
        'teacher_profile_id',
        'rate_type',
        'teaching_mode',
        'hours_per_day',
        'days_per_week',
        'student_count',
        'monthly_fee',
    ];

    protected function casts(): array
    {
        return [
            'hours_per_day' => 'decimal:2',
            'days_per_week' => 'integer',
            'monthly_fee' => 'decimal:2',
        ];
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function teacherLevel(): BelongsTo
    {
        return $this->belongsTo(TeacherLevel::class);
    }

    public function teacherProfile(): BelongsTo
    {
        return $this->belongsTo(TeacherProfile::class);
    }
}
