<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const MIGRATION_KEY = 'relative-notification-links-v1';

    /**
     * @var array<int, string>
     */
    private const NOTIFICATION_TYPES = [
        'App\Notifications\TeacherRequestApprovedNotification',
        'App\Notifications\TeacherRequestSelectedNotification',
        'App\Notifications\TeacherRequestSubmittedNotification',
        'App\Notifications\TeacherSelectionStatusNotification',
    ];

    public function up(): void
    {
        DB::table('notifications')
            ->whereIn('type', self::NOTIFICATION_TYPES)
            ->orderBy('id')
            ->get(['id', 'data'])
            ->each(function (object $notification): void {
                $data = json_decode($notification->data, true, flags: JSON_THROW_ON_ERROR);
                $url = $data['url'] ?? null;

                if (! is_string($url)) {
                    return;
                }

                $parts = parse_url($url);
                if (! is_array($parts) || ! isset($parts['host'], $parts['path'])) {
                    return;
                }

                $data['_relative_url_migration_key'] = self::MIGRATION_KEY;
                $data['_absolute_url_backup'] = $url;
                $data['url'] = $parts['path']
                    .(isset($parts['query']) ? '?'.$parts['query'] : '')
                    .(isset($parts['fragment']) ? '#'.$parts['fragment'] : '');

                DB::table('notifications')
                    ->where('id', $notification->id)
                    ->update(['data' => json_encode($data, JSON_THROW_ON_ERROR)]);
            });
    }

    public function down(): void
    {
        DB::table('notifications')
            ->whereIn('type', self::NOTIFICATION_TYPES)
            ->whereJsonContains('data->_relative_url_migration_key', self::MIGRATION_KEY)
            ->orderBy('id')
            ->get(['id', 'data'])
            ->each(function (object $notification): void {
                $data = json_decode($notification->data, true, flags: JSON_THROW_ON_ERROR);
                $data['url'] = $data['_absolute_url_backup'];
                unset($data['_absolute_url_backup'], $data['_relative_url_migration_key']);

                DB::table('notifications')
                    ->where('id', $notification->id)
                    ->update(['data' => json_encode($data, JSON_THROW_ON_ERROR)]);
            });
    }
};
