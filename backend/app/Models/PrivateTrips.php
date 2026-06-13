<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrivateTrips extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_id',
        'final_date',
        'final_price',
        'notes',
        'status',
        'rejection_reason',
    ];

    public function request()
    {
        return $this->belongsTo(PrivateTripsRequests::class, 'request_id');
    }

    public function bookings()
    {
        return $this->hasMany(PrivateTripsBooking::class, 'private_trips_id');
    }
}
