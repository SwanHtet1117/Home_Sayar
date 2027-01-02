<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TeacherRequest extends Model
{
    protected $fillable = [
        'user_id',
        'subject',
        'class',
        'gender',
        'student_count',
        'teaching_mode',
        'city_id',
        'township_id',
        'name',
        'phone',
        'email',
        'address',
        'latitude',
        'longitude',
        'preferred_teacher',
        'budget',
        'hours_per_day',
        'parent_proposed_monthly_fee',
        'teacher_quote_monthly_fee',
        'teacher_proposed_monthly_fee',
        'agreed_monthly_fee',
        'fee_snapshot',
        'fee_agreed_by',
        'fee_agreed_at',
        'parent_fee_approved_at',
        'fee_negotiation_notes',
        'teaching_days',
        'teaching_time',
        'notes',
        'attachment',
        'status',
        'selected_teacher_profile_id',
        'teacher_response_status',
        'teacher_responded_at',
        'teacher_decline_comment',
        'resubmitted_at',
        'training_code',
    ];

    protected function casts(): array
    {
        return [
            'hours_per_day' => 'decimal:2',
            'parent_proposed_monthly_fee' => 'decimal:2',
            'teacher_quote_monthly_fee' => 'decimal:2',
            'teacher_proposed_monthly_fee' => 'decimal:2',
            'agreed_monthly_fee' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'fee_snapshot' => 'array',
            'fee_agreed_at' => 'datetime',
            'parent_fee_approved_at' => 'datetime',
            'teacher_responded_at' => 'datetime',
            'resubmitted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function selectedTeacher(): BelongsTo
    {
        return $this->belongsTo(TeacherProfile::class, 'selected_teacher_profile_id');
    }

    public function parentDeposits(): HasMany
    {
        return $this->hasMany(ParentDeposit::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function township(): BelongsTo
    {
        return $this->belongsTo(Township::class);
    }

    public function resubmissions(): HasMany
    {
        return $this->hasMany(TeacherRequestResubmission::class);
    }
}
