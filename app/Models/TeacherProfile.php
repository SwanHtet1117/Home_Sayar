<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TeacherProfile extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'gender',
        'dob',
        'nationality',
        'nrc',
        'phone',
        'email',
        'social_media_link',
        'city_id',
        'township_id',
        'detail_address',
        'degree',
        'graduated_at',
        'university_school',
        'career_level',
        'teacher_level_id',
        'experience_year',
        'preferred_subject_ids',
        'other_subjects',
        'preferred_class_ids',
        'preferred_township_ids',
        'experience',
        'teaching_video',
        'teaching_modes',
        'fees',
        'payout_payment_method',
        'payout_account_name',
        'payout_account_number',
        'payout_bank_name',
        'payout_other_details',
        'nrc_file',
        'degree_file',
        'household_registration_file',
        'other_files',
        'other_certificates',
        'status',
        'annual_membership_expires_at',
        'profile_photo',
    ];

    protected $hidden = [
        'payout_payment_method',
        'payout_account_name',
        'payout_account_number',
        'payout_bank_name',
        'payout_other_details',
    ];

    protected static function booted(): void
    {
        static::created(function (self $profile): void {
            if ($profile->teacher_code === null) {
                $profile->forceFill([
                    'teacher_code' => sprintf('TCH-%06d', $profile->getKey()),
                ])->saveQuietly();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'graduated_at' => 'date',
            'annual_membership_expires_at' => 'date',
            'preferred_subject_ids' => 'array',
            'preferred_class_ids' => 'array',
            'preferred_township_ids' => 'array',
            'teaching_modes' => 'array',
            'payout_account_name' => 'encrypted',
            'payout_account_number' => 'encrypted',
            'payout_other_details' => 'encrypted',
            'nrc_file' => 'array',
            'degree_file' => 'array',
            'household_registration_file' => 'array',
            'other_files' => 'array',
            'other_certificates' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function township(): BelongsTo
    {
        return $this->belongsTo(Township::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(TeacherRating::class);
    }

    public function teacherLevel(): BelongsTo
    {
        return $this->belongsTo(TeacherLevel::class);
    }

    public function trainingFeeRates(): HasMany
    {
        return $this->hasMany(TrainingFeeRate::class);
    }

    public function membershipPayments(): HasMany
    {
        return $this->hasMany(TeacherMembershipPayment::class);
    }

    public function hasActiveAnnualMembership(): bool
    {
        return $this->annual_membership_expires_at?->greaterThanOrEqualTo(today()) ?? false;
    }

    public function isAnnualMembershipExpired(): bool
    {
        return $this->annual_membership_expires_at?->isBefore(today()) ?? false;
    }
}
