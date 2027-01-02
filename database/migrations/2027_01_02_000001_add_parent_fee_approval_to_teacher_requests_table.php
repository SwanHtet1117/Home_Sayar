<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teacher_requests', function (Blueprint $table): void {
            $table->timestamp('parent_fee_approved_at')->nullable()->after('fee_agreed_at');
        });
    }

    public function down(): void
    {
        Schema::table('teacher_requests', function (Blueprint $table): void {
            $table->dropColumn('parent_fee_approved_at');
        });
    }
};
