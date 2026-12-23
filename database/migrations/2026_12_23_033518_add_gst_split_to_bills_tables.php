<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_bills', function (Blueprint $table) {
            $table->decimal('cgst_total', 12, 2)->default(0)->after('gst_total');
            $table->decimal('sgst_total', 12, 2)->default(0)->after('cgst_total');
            $table->decimal('igst_total', 12, 2)->default(0)->after('sgst_total');
        });
        Schema::table('purchase_bills', function (Blueprint $table) {
            $table->decimal('cgst_total', 12, 2)->default(0)->after('gst_total');
            $table->decimal('sgst_total', 12, 2)->default(0)->after('cgst_total');
            $table->decimal('igst_total', 12, 2)->default(0)->after('sgst_total');
        });
    }

    public function down(): void
    {
        Schema::table('sales_bills', function (Blueprint $table) {
            $table->dropColumn(['cgst_total', 'sgst_total', 'igst_total']);
        });
        Schema::table('purchase_bills', function (Blueprint $table) {
            $table->dropColumn(['cgst_total', 'sgst_total', 'igst_total']);
        });
    }
};
