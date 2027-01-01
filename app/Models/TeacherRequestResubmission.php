<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherRequestResubmission extends Model
{
    protected $fillable = [
        'teacher_request_id',
        'user_id',
        'selected_teacher_profile_id',
        'request_data',
        'resubmitted_at',
    ];

    protected function casts(): array
    {
        return [
            'request_data' => 'array',
            'resubmitted_at' => 'datetime',
        ];
    }

    public function teacherRequest(): BelongsTo
    {
        return $this->belongsTo(TeacherRequest::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function selectedTeacher(): BelongsTo
    {
        return $this->belongsTo(TeacherProfile::class, 'selected_teacher_profile_id');
    }
}
