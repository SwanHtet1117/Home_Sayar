<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            DB::connection()->getDriverName() !== 'mysql'
            || ! Schema::hasTable('teacher_profiles')
            || ! Schema::hasColumn('teacher_profiles', 'status')
            || ! Schema::hasColumn('teacher_profiles', 'payout_payment_method')
            || ! Schema::hasColumn('teacher_profiles', 'payout_account_name')
            || ! Schema::hasColumn('teacher_profiles', 'payout_account_number')
            || ! Schema::hasColumn('teacher_profiles', 'payout_bank_name')
            || ! Schema::hasColumn('teacher_profiles', 'payout_other_details')
        ) {
            return;
        }

        DB::statement('ALTER TABLE teacher_profiles MODIFY payout_payment_method VARCHAR(32) NULL AFTER status');
        DB::statement('ALTER TABLE teacher_profiles MODIFY payout_account_name TEXT NULL AFTER payout_payment_method');
        DB::statement('ALTER TABLE teacher_profiles MODIFY payout_account_number TEXT NULL AFTER payout_account_name');
        DB::statement('ALTER TABLE teacher_profiles MODIFY payout_bank_name VARCHAR(120) NULL AFTER payout_account_number');
        DB::statement('ALTER TABLE teacher_profiles MODIFY payout_other_details TEXT NULL AFTER payout_bank_name');
    }

    public function down(): void
    {
        if (
            DB::connection()->getDriverName() !== 'mysql'
            || ! Schema::hasTable('teacher_profiles')
            || ! Schema::hasColumn('teacher_profiles', 'updated_at')
            || ! Schema::hasColumn('teacher_profiles', 'payout_payment_method')
            || ! Schema::hasColumn('teacher_profiles', 'payout_account_name')
            || ! Schema::hasColumn('teacher_profiles', 'payout_account_number')
            || ! Schema::hasColumn('teacher_profiles', 'payout_bank_name')
            || ! Schema::hasColumn('teacher_profiles', 'payout_other_details')
        ) {
            return;
        }

        DB::statement('ALTER TABLE teacher_profiles MODIFY payout_other_details TEXT NULL AFTER updated_at');
        DB::statement('ALTER TABLE teacher_profiles MODIFY payout_bank_name VARCHAR(120) NULL AFTER payout_other_details');
        DB::statement('ALTER TABLE teacher_profiles MODIFY payout_account_number TEXT NULL AFTER payout_bank_name');
        DB::statement('ALTER TABLE teacher_profiles MODIFY payout_account_name TEXT NULL AFTER payout_account_number');
        DB::statement('ALTER TABLE teacher_profiles MODIFY payout_payment_method VARCHAR(32) NULL AFTER payout_account_name');
    }
};
