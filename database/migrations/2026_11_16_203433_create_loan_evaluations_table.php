<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_application_id')->constrained('loan_applications')->cascadeOnDelete();
            $table->foreignId('evaluator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('declared_monthly_income', 14, 2)->default(0);
            $table->decimal('declared_monthly_expenses', 14, 2)->default(0);
            $table->decimal('existing_monthly_obligations', 14, 2)->default(0);
            $table->decimal('estimated_payment_capacity', 14, 2)->default(0);
            $table->enum('recommendation', ['approve','reject','review'])->default('review');
            $table->text('observations')->nullable();
            $table->timestamp('evaluated_at')->nullable();
            $table->timestamps();

            $table->index('loan_application_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_evaluations');
    }
};