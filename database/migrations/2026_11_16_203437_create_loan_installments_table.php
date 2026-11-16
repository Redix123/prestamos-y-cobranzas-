<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_schedule_version_id')->constrained('loan_schedule_versions')->cascadeOnDelete();
            $table->unsignedInteger('installment_number');
            $table->date('due_date');
            $table->unsignedInteger('days_in_period');
            $table->decimal('opening_principal', 14, 2);
            $table->decimal('scheduled_principal', 14, 2);
            $table->decimal('scheduled_interest', 14, 2);
            $table->decimal('scheduled_total', 14, 2);
            $table->decimal('closing_principal', 14, 2);
            $table->timestamps();

            $table->index('loan_schedule_version_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_installments');
    }
};