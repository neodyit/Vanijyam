<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_bills', function (Blueprint $table) {
            $table->json('bank_splits')->nullable()->after('pay_bank');
        });
        Schema::table('purchase_bills', function (Blueprint $table) {
            $table->json('bank_splits')->nullable()->after('pay_bank');
        });
    }

    public function down(): void
    {
        Schema::table('sales_bills', function (Blueprint $table) {
            $table->dropColumn('bank_splits');
        });
        Schema::table('purchase_bills', function (Blueprint $table) {
            $table->dropColumn('bank_splits');
        });
    }
};
