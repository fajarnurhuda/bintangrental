<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('brand');
            $table->string('category', 32)->index(); // city_car, mpv, suv, premium, van
            $table->string('category_label');
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('seats');
            $table->string('transmission');
            $table->string('transmission_short', 32);
            $table->string('fuel', 32);
            $table->string('engine')->nullable();
            $table->string('luggage')->nullable();
            $table->string('badge')->nullable();
            $table->string('badge_color', 32)->default('primary');
            $table->string('status', 32)->default('Tersedia')->index(); // Tersedia, Terbatas, Penuh, Maintenance
            $table->boolean('self_drive')->default(true);
            $table->boolean('with_driver')->default(true);
            $table->text('image')->nullable();
            $table->json('gallery')->nullable();
            $table->text('description')->nullable();
            $table->json('features')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('vehicle_pricings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->string('service_type', 32); // self_drive, with_driver
            $table->string('package_code', 32); // 12h, 24h, weekly, monthly
            $table->string('package_label');
            $table->unsignedBigInteger('price');
            $table->json('included')->nullable();
            $table->json('excluded')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['vehicle_id', 'service_type', 'package_code'], 'vehicle_pricing_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_pricings');
        Schema::dropIfExists('vehicles');
    }
};
