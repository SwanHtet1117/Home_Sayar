<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'preferred_teacher',
        'budget',
        'teaching_days',
        'teaching_time',
        'notes',
        'attachment',
        'status',
        'selected_teacher_profile_id',
        'teacher_response_status',
        'teacher_responded_at',
    ];

    protected function casts(): array
    {
        return [
            'teacher_responded_at' => 'datetime',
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

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function township(): BelongsTo
    {
        return $this->belongsTo(Township::class);
    }
}
