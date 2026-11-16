<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collector_settlements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collector_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('cash_session_id')->nullable()->constrained('cash_sessions')->nullOnDelete();
            $table->uuid('operation_uuid')->unique();
            $table->decimal('expected_amount', 14, 2);
            $table->decimal('delivered_amount', 14, 2);
            $table->decimal('difference_amount', 14, 2)->default(0);
            $table->enum('status', ['draft','submitted','accepted','rejected'])->default('draft');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('collector_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collector_settlements');
    }
};