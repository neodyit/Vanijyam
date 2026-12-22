<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('pur_prefix', 20)->default('PUR')->after('bill_footer_note');
            $table->unsignedTinyInteger('pur_padding')->default(4)->after('pur_prefix');
            $table->boolean('pur_include_fy')->default(false)->after('pur_padding');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['pur_prefix', 'pur_padding', 'pur_include_fy']);
        });
    }
};
