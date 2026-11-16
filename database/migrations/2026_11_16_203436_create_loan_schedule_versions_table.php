<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_schedule_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained('loans')->cascadeOnDelete();
            $table->unsignedInteger('version_number');
            $table->json('calculation_snapshot');
            $table->decimal('total_principal', 14, 2);
            $table->decimal('total_interest', 14, 2);
            $table->decimal('total_scheduled', 14, 2);
            $table->enum('status', ['draft','active','superseded'])->default('active');
            $table->timestamp('generated_at');
            $table->timestamps();

            $table->unique(['loan_id', 'version_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_schedule_versions');
    }
};