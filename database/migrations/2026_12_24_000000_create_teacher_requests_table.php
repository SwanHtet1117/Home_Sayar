<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('teacher_requests')) {
            Schema::create('teacher_requests', function (Blueprint $table) {
                $table->id();
                $table->uuid('user_id');
                $table->string('subject');
                $table->string('class');
                $table->string('gender');
                $table->unsignedInteger('student_count');
                $table->string('teaching_mode');
                $table->unsignedBigInteger('city_id');
                $table->unsignedBigInteger('township_id');
                $table->string('name');
                $table->string('phone', 30);
                $table->string('email');
                $table->text('address');
                $table->string('preferred_teacher')->nullable();
                $table->string('budget')->nullable();
                $table->string('teaching_days');
                $table->string('teaching_time');
                $table->text('notes')->nullable();
                $table->string('attachment')->nullable();
                $table->string('status')->default('pending');
                $table->timestamps();
            });
        } else {
            Schema::table('teacher_requests', function (Blueprint $table) {
                $table->uuid('user_id')->change();
            });
        }

        $foreignKeys = collect(Schema::getForeignKeys('teacher_requests'))
            ->pluck('name')
            ->all();

        if (! in_array('teacher_requests_user_id_foreign', $foreignKeys, true)) {
            Schema::table('teacher_requests', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            });
        }

        if (! in_array('teacher_requests_city_id_foreign', $foreignKeys, true)) {
            Schema::table('teacher_requests', function (Blueprint $table) {
                $table->foreign('city_id')->references('id')->on('cities')->restrictOnDelete();
            });
        }

        if (! in_array('teacher_requests_township_id_foreign', $foreignKeys, true)) {
            Schema::table('teacher_requests', function (Blueprint $table) {
                $table->foreign('township_id')->references('id')->on('townships')->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_requests');
    }
};
