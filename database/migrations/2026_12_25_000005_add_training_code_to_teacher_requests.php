<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teacher_requests', function (Blueprint $table): void {
            $table->string('training_code', 32)->nullable()->unique()->after('teacher_responded_at');
        });

        DB::table('teacher_requests')
            ->where('teacher_response_status', 'accepted')
            ->orderBy('id')
            ->chunkById(500, function ($teacherRequests): void {
                foreach ($teacherRequests as $teacherRequest) {
                    DB::table('teacher_requests')
                        ->where('id', $teacherRequest->id)
                        ->update(['training_code' => self::codeFor((int) $teacherRequest->id)]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('teacher_requests', function (Blueprint $table): void {
            $table->dropUnique(['training_code']);
            $table->dropColumn('training_code');
        });
    }

    private static function codeFor(int $teacherRequestId): string
    {
        return 'HS-TR-'.str_pad((string) $teacherRequestId, 8, '0', STR_PAD_LEFT);
    }
};
