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
            || ! Schema::hasColumn('teacher_profiles', 'fees')
            || ! Schema::hasColumn('teacher_profiles', 'nrc_file')
            || ! Schema::hasColumn('teacher_profiles', 'degree_file')
            || ! Schema::hasColumn('teacher_profiles', 'other_certificates')
            || ! Schema::hasColumn('teacher_profiles', 'other_files')
        ) {
            return;
        }

        DB::statement('ALTER TABLE teacher_profiles MODIFY nrc_file JSON NULL AFTER fees');
        DB::statement('ALTER TABLE teacher_profiles MODIFY degree_file JSON NULL AFTER nrc_file');
        DB::statement('ALTER TABLE teacher_profiles MODIFY other_certificates JSON NULL AFTER degree_file');
        DB::statement('ALTER TABLE teacher_profiles MODIFY other_files JSON NULL AFTER other_certificates');
    }

    public function down(): void
    {
        if (
            DB::connection()->getDriverName() !== 'mysql'
            || ! Schema::hasColumn('teacher_profiles', 'status')
            || ! Schema::hasColumn('teacher_profiles', 'nrc_file')
            || ! Schema::hasColumn('teacher_profiles', 'degree_file')
            || ! Schema::hasColumn('teacher_profiles', 'other_certificates')
            || ! Schema::hasColumn('teacher_profiles', 'other_files')
        ) {
            return;
        }

        DB::statement('ALTER TABLE teacher_profiles MODIFY other_certificates JSON NULL AFTER fees');
        DB::statement('ALTER TABLE teacher_profiles MODIFY other_files JSON NULL AFTER other_certificates');
        DB::statement('ALTER TABLE teacher_profiles MODIFY nrc_file JSON NULL AFTER status');
        DB::statement('ALTER TABLE teacher_profiles MODIFY degree_file JSON NULL AFTER nrc_file');
    }
};
