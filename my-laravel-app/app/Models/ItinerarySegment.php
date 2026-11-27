<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItinerarySegment extends Model
{
    protected $fillable = [
        'plan_id', 'segment_order', 'transport_type', 'from_name', 'to_name',
        'provider', 'departure_at', 'arrival_at', 'price', 'currency',
        'booking_url', 'data_source', 'details',
    ];

    protected $casts = [
        'departure_at' => 'datetime',
        'arrival_at' => 'datetime',
        'price' => 'decimal:2',
        'details' => 'array',
    ];
}
