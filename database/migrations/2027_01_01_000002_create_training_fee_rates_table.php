<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_fee_rates', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_level_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('teacher_profile_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('rate_type', 20);
            $table->string('teaching_mode', 20)->nullable();
            $table->decimal('hours_per_day', 4, 2);
            $table->unsignedSmallInteger('student_count');
            $table->decimal('monthly_fee', 12, 2);
            $table->timestamps();

            $table->index(
                ['subject_id', 'class_id', 'teacher_level_id', 'teaching_mode', 'hours_per_day', 'student_count'],
                'training_fee_rates_default_lookup_index',
            );
            $table->index(
                ['teacher_profile_id', 'subject_id', 'class_id', 'teaching_mode', 'hours_per_day', 'student_count'],
                'training_fee_rates_teacher_lookup_index',
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_fee_rates');
    }
};
