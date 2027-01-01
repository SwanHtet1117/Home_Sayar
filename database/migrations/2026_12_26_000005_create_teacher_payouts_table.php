<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teacher_payouts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('wallet_transaction_id')->unique()->constrained('wallet_transactions')->cascadeOnDelete();
            $table->foreignUuid('teacher_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('parent_deposit_id')->nullable()->constrained('parent_deposits')->nullOnDelete();
            $table->string('teacher_code', 20);
            $table->string('teacher_name');
            $table->string('training_code', 32);
            $table->string('training_name');
            $table->string('source_transaction_code', 100)->nullable();
            $table->string('payment_method', 32);
            $table->decimal('amount', 14, 2);
            $table->date('payment_date');
            $table->string('sender_account', 100)->nullable();
            $table->string('transaction_code', 100)->unique();
            $table->string('receipt_path')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['teacher_user_id', 'created_at']);
            $table->index(['parent_deposit_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_payouts');
    }
};
