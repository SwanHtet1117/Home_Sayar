<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teacher_requests', function (Blueprint $table): void {
            $table->timestamp('resubmitted_at')->nullable()->after('teacher_decline_comment');
        });
    }

    public function down(): void
    {
        Schema::table('teacher_requests', function (Blueprint $table): void {
            $table->dropColumn('resubmitted_at');
        });
    }
};
