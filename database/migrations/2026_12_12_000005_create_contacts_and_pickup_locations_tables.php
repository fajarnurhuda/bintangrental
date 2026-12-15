<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name');
            $table->string('short_name');
            $table->string('tagline')->nullable();
            $table->string('phone_display', 32);
            $table->string('phone_intl', 32);
            $table->string('whatsapp_number', 32);
            $table->string('email');
            $table->text('address');
            $table->string('short_address');
            $table->string('operating_hours');
            $table->text('map_embed_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('pickup_locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category', 32)->default('bandara'); // bandara, pelabuhan, hotel, wisata
            $table->unsignedBigInteger('delivery_fee')->default(0);
            $table->string('notes')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('phone', 32);
            $table->string('email')->nullable();
            $table->string('subject')->nullable();
            $table->text('message');
            $table->string('status', 32)->default('Baru')->index(); // Baru, Dibalas, Arsip
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('pickup_locations');
        Schema::dropIfExists('contacts');
    }
};
