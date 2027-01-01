<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teacher_profiles', function (Blueprint $table): void {
            $table->string('teacher_code', 20)->nullable()->unique();
        });

        DB::table('teacher_profiles')
            ->select('id')
            ->orderBy('id')
            ->chunkById(500, function ($profiles): void {
                foreach ($profiles as $profile) {
                    DB::table('teacher_profiles')
                        ->where('id', $profile->id)
                        ->update([
                            'teacher_code' => sprintf('TCH-%06d', $profile->id),
                        ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('teacher_profiles', function (Blueprint $table): void {
            $table->dropUnique(['teacher_code']);
            $table->dropColumn('teacher_code');
        });
    }
};
