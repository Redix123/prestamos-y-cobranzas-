<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_promises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained('loans')->cascadeOnDelete();
            $table->foreignId('collector_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('collection_action_id')->nullable()->constrained('collection_actions')->nullOnDelete();
            $table->decimal('promised_amount', 14, 2);
            $table->date('promised_date');
            $table->enum('status', ['pending','fulfilled','broken','cancelled'])->default('pending');
            $table->timestamps();

            $table->index('loan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_promises');
    }
};