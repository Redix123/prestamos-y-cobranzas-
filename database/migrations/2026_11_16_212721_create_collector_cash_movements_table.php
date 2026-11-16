<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collector_cash_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collector_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('loan_payment_id')->nullable()->constrained('loan_payments')->nullOnDelete();
            $table->enum('movement_type', ['receipt','settlement','adjustment']);
            $table->enum('direction', ['inflow','outflow']);
            $table->decimal('amount', 14, 2);
            $table->string('description', 255)->nullable();
            $table->timestamp('recorded_at');
            $table->timestamps();

            $table->index('collector_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collector_cash_movements');
    }
};