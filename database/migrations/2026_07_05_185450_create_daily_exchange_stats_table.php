<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('daily_exchange_stats', function (Blueprint $table) {
            $table->date('day');
            $table->string('currency', 3);
            $table->bigInteger('total_volume')->default(0);
            $table->integer('transaction_count')->default(0);

            $table->primary(['day', 'currency']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_exchange_stats');
    }
};
