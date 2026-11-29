<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('teacher_profiles', 'other_certificates')) {
            Schema::table('teacher_profiles', function (Blueprint $table) {
                $table->json('other_certificates')->nullable()->after('other_files');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('teacher_profiles', 'other_certificates')) {
            Schema::table('teacher_profiles', function (Blueprint $table) {
                $table->dropColumn('other_certificates');
            });
        }
    }
};
