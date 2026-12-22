<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('finished_product_id')->constrained('products')->cascadeOnDelete();
            $table->decimal('base_qty', 12, 3)->default(1);
            $table->timestamps();

            $table->unique(['company_id', 'finished_product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boms');
    }
};
