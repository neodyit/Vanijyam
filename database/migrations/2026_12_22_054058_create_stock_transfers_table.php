<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('transfer_no', 40)->unique();
            $table->date('transfer_date');
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('from_godown_id')->constrained('godowns')->cascadeOnDelete();
            $table->foreignId('to_godown_id')->constrained('godowns')->cascadeOnDelete();
            $table->decimal('qty', 12, 3);
            $table->string('notes', 255)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transfers');
    }
};
