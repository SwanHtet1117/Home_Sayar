<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parent_deposits', function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('teacher_request_id')->constrained('teacher_requests')->cascadeOnDelete();
            $table->string('training_code', 32);
            $table->string('payment_method', 32);
            $table->decimal('amount', 12, 2);
            $table->date('payment_date');
            $table->string('sender_account', 100)->nullable();
            $table->string('transaction_code', 100);
            $table->string('receipt_path')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parent_deposits');
    }
};
