<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collection_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collection_assignment_id')->nullable()->constrained('collection_assignments')->nullOnDelete();
            $table->foreignId('loan_id')->constrained('loans')->cascadeOnDelete();
            $table->foreignId('collector_id')->constrained('users')->cascadeOnDelete();
            $table->enum('action_type', ['visit','contact','no_contact','payment_commitment','other']);
            $table->string('result', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('occurred_at');
            $table->timestamps();

            $table->index('loan_id');
            $table->index('collector_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_actions');
    }
};