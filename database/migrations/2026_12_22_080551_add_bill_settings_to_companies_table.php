<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('bill_prefix', 20)->default('SAL')->after('status');
            $table->unsignedTinyInteger('bill_padding')->default(4)->after('bill_prefix');
            $table->boolean('bill_include_fy')->default(false)->after('bill_padding');
            $table->text('bill_terms')->nullable()->after('bill_include_fy');
            $table->string('bill_footer_note', 255)->nullable()->after('bill_terms');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['bill_prefix', 'bill_padding', 'bill_include_fy', 'bill_terms', 'bill_footer_note']);
        });
    }
};
