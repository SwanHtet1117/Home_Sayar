<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('teacher_profiles', 'other_subjects')) {
            Schema::table('teacher_profiles', function (Blueprint $table) {
                $table->text('other_subjects')->nullable()->after('preferred_subject_ids');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('teacher_profiles', 'other_subjects')) {
            Schema::table('teacher_profiles', function (Blueprint $table) {
                $table->dropColumn('other_subjects');
            });
        }
    }
};
