<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_disbursements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained('loans')->cascadeOnDelete();
            $table->uuid('operation_uuid')->unique();
            $table->string('idempotency_key', 100)->unique();
            $table->decimal('amount', 14, 2);
            $table->string('method', 50)->default('cash');
            $table->string('external_reference', 150)->nullable();
            $table->string('evidence_path', 500)->nullable();
            $table->enum('status', ['pending','confirmed','cancelled'])->default('pending');
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('recorded_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();

            $table->index('loan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_disbursements');
    }
};