<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('code', 40)->unique();
            $table->string('name');
            $table->string('hsn_sac', 20)->nullable();
            $table->string('unit', 20)->default('Pcs');
            $table->decimal('gst_rate', 5, 2)->default(0);
            $table->decimal('purchase_rate', 12, 2)->default(0);
            $table->decimal('sale_rate', 12, 2)->default(0);
            $table->decimal('opening_stock', 12, 3)->default(0);
            $table->foreignId('opening_godown_id')->nullable()->constrained('godowns')->nullOnDelete();
            $table->decimal('min_stock', 12, 3)->default(0);
            $table->string('status', 20)->default('Active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
