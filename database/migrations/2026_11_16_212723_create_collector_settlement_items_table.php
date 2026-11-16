<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collector_settlement_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collector_settlement_id')->constrained('collector_settlements')->cascadeOnDelete();
            $table->foreignId('collector_cash_movement_id')->nullable()->constrained('collector_cash_movements')->nullOnDelete();
            $table->decimal('amount', 14, 2);
            $table->timestamps();

            $table->index('collector_settlement_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collector_settlement_items');
    }
};