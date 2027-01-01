<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teacher_levels', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('teacher_profiles', function (Blueprint $table): void {
            $table->foreignId('teacher_level_id')
                ->nullable()
                ->after('career_level')
                ->constrained('teacher_levels')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('teacher_profiles', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('teacher_level_id');
        });

        Schema::dropIfExists('teacher_levels');
    }
};
