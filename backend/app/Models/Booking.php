<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    public const REASONS = ['participants_info', 'rooms_booking'];

    protected $fillable = [
        'user_id',
        'adult_num',
        'child_num',
        'total_price',
        'status',
        'notes',
        'user_is_participant',
        'payment_status',
        'availability_id',

        'stripe_customer_id',
        'stripe_payment_method_id',
        'stripe_payment_intent_id',
        'payment_method',
        'paid_at',
        'stripe_refund_id',
    ];

    public function availability()
    {
        return $this->belongsTo(Availability::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bookingActivities()
    {
        return $this->hasMany(BookingActivity::class);
    }

    public function bookingParticipants()
    {
        return $this->hasMany(BookingParticipant::class);
    }

    public function roomBookings()
    {
        return $this->hasMany(RoomBooking::class);
    }

    public function flightBookings()
    {
        return $this->hasMany(FlightBooking::class);
    }
}
