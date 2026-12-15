<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 32)->unique();
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles')->nullOnDelete();
            $table->string('unit_name');
            $table->string('service_type', 64);
            $table->string('duration_label', 64);
            $table->string('pickup_location');
            $table->string('return_location')->nullable();
            $table->dateTime('start_at')->index();
            $table->dateTime('end_at')->nullable();
            $table->string('flight_or_ferry_number')->nullable();
            $table->string('customer_name', 120);
            $table->string('customer_phone', 32);
            $table->string('customer_email')->nullable();
            $table->text('notes')->nullable();
            $table->string('ktp_sim_path')->nullable();
            $table->unsignedBigInteger('estimated_total')->default(0);
            $table->string('status', 32)->default('Baru')->index(); // Baru, Dikonfirmasi, Berjalan, Selesai, Batal
            $table->timestamp('whatsapp_sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('blocked_dates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('reason');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['vehicle_id', 'start_date', 'end_date'], 'blocked_dates_range_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blocked_dates');
        Schema::dropIfExists('bookings');
    }
};
