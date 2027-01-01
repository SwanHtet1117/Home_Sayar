<?php

use App\Notifications\TeacherApplicationSubmittedNotification;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    private const BACKFILL_KEY = 'teacher-application-notification-backfill-v1';

    public function up(): void
    {
        $adminIds = DB::table('users')
            ->join('user_role', 'users.user_role_id', '=', 'user_role.id')
            ->where('user_role.role', 'admin')
            ->pluck('users.id');

        DB::table('teacher_profiles')
            ->where('status', 'pending')
            ->orderBy('id')
            ->chunkById(250, function ($profiles) use ($adminIds): void {
                $notifications = [];
                $now = now();

                foreach ($profiles as $profile) {
                    foreach ($adminIds as $adminId) {
                        if ($this->notificationExists((string) $adminId, (int) $profile->id)) {
                            continue;
                        }

                        $notifications[] = [
                            'id' => (string) Str::uuid(),
                            'type' => TeacherApplicationSubmittedNotification::class,
                            'notifiable_type' => 'App\Models\User',
                            'notifiable_id' => $adminId,
                            'data' => json_encode([
                                'title' => 'New teacher application',
                                'message' => $profile->name.' submitted a teacher application ('
                                    .$profile->teacher_code.').',
                                'url' => route('admin.teachers.show', $profile->id, false),
                                'teacher_profile_id' => (string) $profile->id,
                                'migration_key' => self::BACKFILL_KEY,
                            ], JSON_THROW_ON_ERROR),
                            'read_at' => null,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }

                if ($notifications !== []) {
                    DB::table('notifications')->insert($notifications);
                }
            });
    }

    public function down(): void
    {
        DB::table('notifications')
            ->whereJsonContains('data->migration_key', self::BACKFILL_KEY)
            ->delete();
    }

    private function notificationExists(string $adminId, int $teacherProfileId): bool
    {
        return DB::table('notifications')
            ->where('notifiable_type', 'App\Models\User')
            ->where('notifiable_id', $adminId)
            ->where('type', TeacherApplicationSubmittedNotification::class)
            ->whereJsonContains('data->teacher_profile_id', (string) $teacherProfileId)
            ->exists();
    }
};
