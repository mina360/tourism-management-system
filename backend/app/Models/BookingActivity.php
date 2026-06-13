<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'activity_trip_id',
        'price',
    ];


    public function booking() {
        return $this->belongsTo(Booking::class);
    }

    public function activityTrip() {
        return $this->belongsTo(ActivityTrip::class);
    }
}
