<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('teacher_profiles')) {
            return;
        }

        Schema::table('teacher_profiles', function (Blueprint $table): void {
            $table->string('payout_payment_method', 32)->nullable();
            $table->text('payout_account_name')->nullable();
            $table->text('payout_account_number')->nullable();
            $table->string('payout_bank_name', 120)->nullable();
            $table->text('payout_other_details')->nullable();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('teacher_profiles')) {
            return;
        }

        Schema::table('teacher_profiles', function (Blueprint $table): void {
            $table->dropColumn([
                'payout_payment_method',
                'payout_account_name',
                'payout_account_number',
                'payout_bank_name',
                'payout_other_details',
            ]);
        });
    }
};
