<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrivateTripsBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'private_trips_id',
        'payment_status',
        'stripe_customer_id',
        'stripe_payment_method_id',
        'stripe_payment_intent_id',
        'stripe_refund_id',
        'payment_method',
        'paid_at',
    ];

    public function trip()
    {
        return $this->belongsTo(PrivateTrips::class, 'private_trips_id');
    }
}
