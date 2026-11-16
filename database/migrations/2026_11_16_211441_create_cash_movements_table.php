<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_session_id')->constrained('cash_sessions')->cascadeOnDelete();
            $table->uuid('operation_uuid')->unique();
            $table->string('movement_number', 30)->unique();
            $table->enum('movement_type', ['opening_adjustment','loan_payment','loan_disbursement','authorized_adjustment','reversal']);
            $table->enum('direction', ['inflow','outflow']);
            $table->decimal('amount', 14, 2);
            $table->string('source_type', 50)->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('recorded_at');
            $table->foreignId('reversal_of_id')->nullable()->constrained('cash_movements')->nullOnDelete();
            $table->timestamps();

            $table->index('cash_session_id');
            $table->index(['source_type', 'source_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_movements');
    }
};