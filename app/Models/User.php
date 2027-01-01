<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable; // new insert for UUID support
use App\Models\UserRole;

#[Fillable(['name', 'email', 'password', 'user_role_id', 'banned_at'])]
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    use HasUuids;

    protected $keyType = 'string'; // Primary key is a string (UUID)

    public $incrementing = false;  // Not Auto increment

    public function userRole(): BelongsTo
    {
        return $this->belongsTo(UserRole::class);
    }

    public function parentProfile(): HasOne
    {
        return $this->hasOne(ParentProfile::class);
    }

    public function teacherProfile(): HasOne
    {
        return $this->hasOne(TeacherProfile::class);
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class);
    }

    public function getRoleAttribute(): ?string
    {
        return $this->userRole?->role;
    }

    public function canApplyForRole(string $role): bool
    {
        return $this->hasVerifiedEmail();
    }

    public function canApplyForTeacherProfile(): bool
    {
        if (! $this->hasVerifiedEmail()) {
            return false;
        }

        if (! in_array($this->role, ['basic', 'parent', 'teacher'], true)) {
            return false;
        }

        $profile = $this->teacherProfile()->first();

        return $profile === null
            || $profile->status === 'rejected';
    }

    public function canAccessRoleFeature(string $role): bool
    {
        if (! $this->hasVerifiedEmail() || $this->role !== $role) {
            return false;
        }

        return $role !== 'teacher'
            || ($this->hasApprovedTeacherProfile() && $this->teacherProfile?->hasActiveAnnualMembership());
    }

    public function hasApprovedTeacherProfile(): bool
    {
        return $this->teacherProfile()
            ->where('status', 'approved')
            ->exists();
    }

    public function isBanned(): bool
    {
        return $this->banned_at !== null;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'banned_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
