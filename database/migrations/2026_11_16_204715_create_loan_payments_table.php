<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained('loans')->cascadeOnDelete();
            $table->string('payment_number', 30)->unique();
            $table->uuid('operation_uuid')->unique();
            $table->string('idempotency_key', 100)->unique();
            $table->decimal('amount', 14, 2);
            $table->enum('payment_type', ['scheduled','advance','full_settlement']);
            $table->string('payment_method', 50)->default('cash');
            $table->string('external_reference', 150)->nullable();
            $table->date('effective_date');
            $table->timestamp('recorded_at');
            $table->enum('status', ['posted','reversed'])->default('posted');
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reversed_at')->nullable();
            $table->timestamps();

            $table->index('loan_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_payments');
    }
};