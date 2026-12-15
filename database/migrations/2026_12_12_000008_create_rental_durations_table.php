<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_durations', function (Blueprint $table) {
            $table->id();
            $table->string('label', 80);
            $table->string('package_code', 32)->default('24h'); // 12h, 24h, weekly, monthly
            $table->unsignedSmallInteger('multiplier')->default(1);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_durations');
    }
};
