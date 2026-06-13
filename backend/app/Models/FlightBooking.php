<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'flight_class_id',
        'passenger_count',
        'total_flight_price'
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
    public function flightClass()
    {
        return $this->belongsTo(FlightClass::class, 'flight_class_id');
    }
}
