<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            DB::connection()->getDriverName() === 'mysql'
            && Schema::hasColumn('teacher_profiles', 'other_certificates')
            && Schema::hasColumn('teacher_profiles', 'other_files')
        ) {
            DB::statement('ALTER TABLE teacher_profiles MODIFY other_certificates JSON NULL AFTER degree_file');
        }
    }

    public function down(): void
    {
        if (
            DB::connection()->getDriverName() === 'mysql'
            && Schema::hasColumn('teacher_profiles', 'other_certificates')
            && Schema::hasColumn('teacher_profiles', 'other_files')
        ) {
            DB::statement('ALTER TABLE teacher_profiles MODIFY other_certificates JSON NULL AFTER other_files');
        }
    }
};
