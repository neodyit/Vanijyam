<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('voucher_no', 40)->unique();
            $table->string('type', 20)->index(); // journal, contra, receipt, payment
            $table->date('voucher_date');
            $table->string('narration', 255)->nullable();
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->boolean('is_reconciled')->default(false)->index();
            $table->date('reconciled_at')->nullable();
            $table->string('bank_ref', 80)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
