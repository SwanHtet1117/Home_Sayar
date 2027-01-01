<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teacher_request_resubmissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('teacher_request_id');
            $table->uuid('user_id');
            $table->foreignId('selected_teacher_profile_id')->nullable();
            $table->json('request_data');
            $table->timestamp('resubmitted_at');
            $table->timestamps();

            $table->index(['teacher_request_id', 'resubmitted_at'], 'tr_resubmit_request_time_idx');
            $table->foreign('teacher_request_id', 'tr_resubmit_request_fk')
                ->references('id')->on('teacher_requests')->cascadeOnDelete();
            $table->foreign('user_id', 'tr_resubmit_user_fk')
                ->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('selected_teacher_profile_id', 'tr_resubmit_teacher_fk')
                ->references('id')->on('teacher_profiles')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_request_resubmissions');
    }
};
