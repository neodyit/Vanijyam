<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('account_heads', function (Blueprint $table) {
            $table->decimal('credit_limit', 12, 2)->nullable()->after('opening_type');
            $table->unsignedSmallInteger('credit_days')->nullable()->after('credit_limit');
        });
    }

    public function down(): void
    {
        Schema::table('account_heads', function (Blueprint $table) {
            $table->dropColumn(['credit_limit', 'credit_days']);
        });
    }
};
