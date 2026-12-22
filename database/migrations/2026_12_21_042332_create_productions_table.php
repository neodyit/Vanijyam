<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('production_no', 40)->unique();
            $table->date('production_date');
            $table->foreignId('finished_product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('output_godown_id')->constrained('godowns')->cascadeOnDelete();
            $table->decimal('output_qty', 12, 3);
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('Completed');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productions');
    }
};
