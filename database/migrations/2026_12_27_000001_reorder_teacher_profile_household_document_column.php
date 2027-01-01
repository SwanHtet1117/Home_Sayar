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
            || ! Schema::hasColumn('teacher_profiles', 'nrc_file')
            || ! Schema::hasColumn('teacher_profiles', 'household_registration_file')
            || ! Schema::hasColumn('teacher_profiles', 'degree_file')
        ) {
            return;
        }

        DB::statement('ALTER TABLE teacher_profiles MODIFY household_registration_file JSON NULL AFTER nrc_file');
        DB::statement('ALTER TABLE teacher_profiles MODIFY degree_file JSON NULL AFTER household_registration_file');
    }

    public function down(): void
    {
        if (
            DB::connection()->getDriverName() !== 'mysql'
            || ! Schema::hasColumn('teacher_profiles', 'nrc_file')
            || ! Schema::hasColumn('teacher_profiles', 'household_registration_file')
            || ! Schema::hasColumn('teacher_profiles', 'degree_file')
        ) {
            return;
        }

        DB::statement('ALTER TABLE teacher_profiles MODIFY degree_file JSON NULL AFTER nrc_file');
        DB::statement('ALTER TABLE teacher_profiles MODIFY household_registration_file JSON NULL AFTER degree_file');
    }
};
