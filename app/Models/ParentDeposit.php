<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParentDeposit extends Model
{
    protected $fillable = [
        'user_id',
        'teacher_request_id',
        'training_code',
        'payment_method',
        'amount',
        'payment_date',
        'sender_account',
        'transaction_code',
        'receipt_path',
        'notes',
        'status',
        'teacher_approved_by',
        'teacher_approved_at',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'date',
            'teacher_approved_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function teacherRequest(): BelongsTo
    {
        return $this->belongsTo(TeacherRequest::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function teacherApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_approved_by');
    }
}
