<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teacher_requests', function (Blueprint $table): void {
            $table->foreignId('selected_teacher_profile_id')
                ->nullable()
                ->after('status')
                ->constrained('teacher_profiles')
                ->nullOnDelete();
            $table->string('teacher_response_status')->nullable()->after('selected_teacher_profile_id');
            $table->timestamp('teacher_responded_at')->nullable()->after('teacher_response_status');
        });
    }

    public function down(): void
    {
        Schema::table('teacher_requests', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('selected_teacher_profile_id');
            $table->dropColumn(['teacher_response_status', 'teacher_responded_at']);
        });
    }
};
