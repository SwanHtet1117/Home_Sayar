<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teacher_requests', function (Blueprint $table): void {
            $table->decimal('hours_per_day', 4, 2)->default(1)->after('student_count');
            $table->decimal('parent_proposed_monthly_fee', 12, 2)->nullable()->after('budget');
            $table->decimal('teacher_quote_monthly_fee', 12, 2)->nullable()->after('parent_proposed_monthly_fee');
            $table->decimal('teacher_proposed_monthly_fee', 12, 2)->nullable()->after('teacher_quote_monthly_fee');
            $table->decimal('agreed_monthly_fee', 12, 2)->nullable()->after('teacher_proposed_monthly_fee');
            $table->json('fee_snapshot')->nullable()->after('agreed_monthly_fee');
            $table->foreignUuid('fee_agreed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('fee_agreed_at')->nullable();
            $table->text('fee_negotiation_notes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('teacher_requests', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('fee_agreed_by');
            $table->dropColumn([
                'hours_per_day',
                'parent_proposed_monthly_fee',
                'teacher_quote_monthly_fee',
                'teacher_proposed_monthly_fee',
                'agreed_monthly_fee',
                'fee_snapshot',
                'fee_agreed_at',
                'fee_negotiation_notes',
            ]);
        });
    }
};
