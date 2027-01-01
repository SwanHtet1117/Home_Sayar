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
            || ! Schema::hasColumn('teacher_profiles', 'teacher_code')
        ) {
            return;
        }

        DB::statement('ALTER TABLE teacher_profiles MODIFY teacher_code VARCHAR(20) NULL AFTER id');
    }

    public function down(): void
    {
        if (
            DB::connection()->getDriverName() !== 'mysql'
            || ! Schema::hasTable('teacher_profiles')
            || ! Schema::hasColumn('teacher_profiles', 'teacher_code')
            || ! Schema::hasColumn('teacher_profiles', 'updated_at')
        ) {
            return;
        }

        DB::statement('ALTER TABLE teacher_profiles MODIFY teacher_code VARCHAR(20) NULL AFTER updated_at');
    }
};
