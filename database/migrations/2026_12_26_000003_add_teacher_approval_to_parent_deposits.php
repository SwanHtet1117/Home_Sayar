<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parent_deposits', function (Blueprint $table): void {
            $table->foreignUuid('teacher_approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('teacher_approved_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('parent_deposits', function (Blueprint $table): void {
            $table->dropForeign(['teacher_approved_by']);
            $table->dropColumn(['teacher_approved_by', 'teacher_approved_at']);
        });
    }
};
