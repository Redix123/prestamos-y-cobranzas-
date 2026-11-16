<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_number', 30)->unique();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('credit_product_id')->constrained('credit_products')->restrictOnDelete();
            $table->foreignId('credit_product_version_id')->constrained('credit_product_versions')->restrictOnDelete();
            $table->decimal('requested_amount', 14, 2);
            $table->unsignedInteger('requested_installments');
            $table->date('proposed_disbursement_date');
            $table->text('purpose')->nullable();
            $table->enum('status', ['draft','submitted','under_review','approved','rejected','cancelled'])->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('customer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_applications');
    }
};