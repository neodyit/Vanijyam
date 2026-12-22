<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('emp_id', 50)->unique()->after('id');
            $table->string('role', 30)->default('user')->after('password');
            $table->json('company_ids')->nullable()->after('role');
            $table->json('unit_ids')->nullable()->after('company_ids');
            $table->json('permissions')->nullable()->after('unit_ids');
            $table->boolean('can_modify_masters')->default(false)->after('permissions');
            $table->boolean('is_active')->default(true)->after('can_modify_masters');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'emp_id',
                'role',
                'company_ids',
                'unit_ids',
                'permissions',
                'can_modify_masters',
                'is_active',
            ]);
        });
    }
};
