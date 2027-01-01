<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('training_fee_rates', function (Blueprint $table): void {
            $table->unsignedTinyInteger('days_per_week')->nullable()->after('hours_per_day');
        });
    }

    public function down(): void
    {
        Schema::table('training_fee_rates', function (Blueprint $table): void {
            $table->dropColumn('days_per_week');
        });
    }
};
