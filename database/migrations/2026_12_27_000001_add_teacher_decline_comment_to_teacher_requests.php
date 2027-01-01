<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teacher_requests', function (Blueprint $table): void {
            $table->text('teacher_decline_comment')->nullable()->after('teacher_responded_at');
        });
    }

    public function down(): void
    {
        Schema::table('teacher_requests', function (Blueprint $table): void {
            $table->dropColumn('teacher_decline_comment');
        });
    }
};
