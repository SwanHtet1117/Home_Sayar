<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherPayout extends Model
{
    protected $fillable = [
        'wallet_transaction_id',
        'teacher_user_id',
        'parent_deposit_id',
        'teacher_code',
        'teacher_name',
        'training_code',
        'training_name',
        'source_transaction_code',
        'payment_method',
        'amount',
        'payment_date',
        'sender_account',
        'transaction_code',
        'receipt_path',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'date',
        ];
    }

    public function walletTransaction(): BelongsTo
    {
        return $this->belongsTo(WalletTransaction::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_user_id');
    }

    public function parentDeposit(): BelongsTo
    {
        return $this->belongsTo(ParentDeposit::class);
    }
}
