<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    private const BACKFILL_KEY = 'teacher-request-notification-backfill-v1';

    public function up(): void
    {
        $adminIds = DB::table('users')
            ->join('user_role', 'users.user_role_id', '=', 'user_role.id')
            ->where('user_role.role', 'admin')
            ->pluck('users.id');
        $teacherRequests = DB::table('teacher_requests')
            ->latest('created_at')
            ->limit(8)
            ->get();
        $now = now();
        $notifications = [];

        foreach ($teacherRequests as $teacherRequest) {
            foreach ($adminIds as $adminId) {
                $notifications[] = $this->notification(
                    $adminId,
                    'App\Notifications\TeacherRequestSubmittedNotification',
                    [
                        'title' => 'Parent teacher request submitted',
                        'message' => $teacherRequest->name.' submitted a request for '.$teacherRequest->subject.'.',
                        'url' => route('admin.teacher_request_list', [], false),
                        'migration_key' => self::BACKFILL_KEY,
                    ],
                    $teacherRequest->created_at ?? $now,
                    $now,
                );
            }

            if (! $teacherRequest->selected_teacher_profile_id) {
                continue;
            }

            $teacherProfile = DB::table('teacher_profiles')
                ->where('id', $teacherRequest->selected_teacher_profile_id)
                ->first(['user_id']);
            $responseMessage = match ($teacherRequest->teacher_response_status) {
                'accepted' => 'Your selected teacher accepted your request.',
                'declined' => 'Your selected teacher declined your request.',
                default => 'Your selected teacher has been notified and is awaiting a response.',
            };
            $eventAt = $teacherRequest->teacher_responded_at
                ?? $teacherRequest->updated_at
                ?? $teacherRequest->created_at
                ?? $now;

            $notifications[] = $this->notification(
                $teacherRequest->user_id,
                'App\Notifications\TeacherSelectionStatusNotification',
                [
                    'title' => 'Teacher request update',
                    'message' => $responseMessage,
                    'url' => route('parent.teacher_requests.matches', $teacherRequest->id, false),
                    'migration_key' => self::BACKFILL_KEY,
                ],
                $eventAt,
                $now,
            );

            if ($teacherProfile) {
                $notifications[] = $this->notification(
                    $teacherProfile->user_id,
                    'App\Notifications\TeacherRequestSelectedNotification',
                    [
                        'title' => 'New teacher request',
                        'message' => 'A parent selected you for '.$teacherRequest->subject.' tutoring.',
                        'url' => route('teacher.parent.requests', [], false),
                        'migration_key' => self::BACKFILL_KEY,
                    ],
                    $eventAt,
                    $now,
                );
            }
        }

        foreach (array_chunk($notifications, 500) as $notificationChunk) {
            DB::table('notifications')->insert($notificationChunk);
        }
    }

    public function down(): void
    {
        DB::table('notifications')
            ->whereJsonContains('data->migration_key', self::BACKFILL_KEY)
            ->delete();
    }

    /**
     * @param array<string, string> $data
     * @return array<string, mixed>
     */
    private function notification(
        string $userId,
        string $type,
        array $data,
        mixed $createdAt,
        mixed $updatedAt,
    ): array {
        return [
            'id' => (string) Str::uuid(),
            'type' => $type,
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $userId,
            'data' => json_encode($data, JSON_THROW_ON_ERROR),
            'read_at' => null,
            'created_at' => $createdAt,
            'updated_at' => $updatedAt,
        ];
    }
};
