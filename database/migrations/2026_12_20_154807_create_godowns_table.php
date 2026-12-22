<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('godowns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('code', 40)->unique();
            $table->string('name');
            $table->string('status', 20)->default('Active'); // Active, Closed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('godowns');
    }
};
