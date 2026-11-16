<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_number', 30)->unique();
            $table->foreignId('loan_application_id')->nullable()->constrained('loan_applications')->nullOnDelete();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('credit_product_version_id')->constrained('credit_product_versions')->restrictOnDelete();
            $table->decimal('principal_amount', 14, 2);
            $table->decimal('annual_effective_rate', 10, 6);
            $table->enum('frequency', ['daily','weekly','monthly']);
            $table->enum('amortization_method', ['french','constant_principal']);
            $table->json('calendar_config');
            $table->enum('status', ['pending_disbursement','active','cancelled','closed'])->default('pending_disbursement');
            $table->timestamp('disbursed_at')->nullable();
            $table->date('maturity_date')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('customer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};