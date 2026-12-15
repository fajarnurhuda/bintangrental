<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->json('gallery')->nullable()->after('image');
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->text('photo')->nullable()->after('customer_role');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('gallery');
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropColumn('photo');
        });
    }
};
