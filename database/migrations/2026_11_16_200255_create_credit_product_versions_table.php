<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credit_product_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('credit_product_id')->constrained('credit_products')->cascadeOnDelete();
            $table->unsignedInteger('version_number');
            $table->enum('status', ['draft', 'published', 'superseded'])->default('draft');
            $table->enum('payment_frequency', ['daily', 'weekly', 'monthly']);
            $table->enum('amortization_method', ['french', 'constant_principal']);
            $table->decimal('annual_effective_rate', 10, 6);
            $table->decimal('min_amount', 14, 2);
            $table->decimal('max_amount', 14, 2);
            $table->unsignedInteger('min_installments');
            $table->unsignedInteger('max_installments');
            $table->json('calendar_config')->nullable();
            $table->date('effective_from')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['credit_product_id', 'version_number'], 'cpv_product_version_unique');
            $table->index(['credit_product_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credit_product_versions');
    }
};