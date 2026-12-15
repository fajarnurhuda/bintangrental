<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'vehicle_id',
        'unit_name',
        'service_type',
        'duration_label',
        'pickup_location',
        'return_location',
        'start_at',
        'end_at',
        'flight_or_ferry_number',
        'customer_name',
        'customer_phone',
        'customer_email',
        'notes',
        'ktp_sim_path',
        'estimated_total',
        'status',
        'whatsapp_sent_at',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'whatsapp_sent_at' => 'datetime',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
