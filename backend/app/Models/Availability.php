<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Availability extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'start_date',
        'end_date',
        'capacity',
        'status'
    ];

    // protected $appends = ['final_adult_price', 'final_child_price'];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function blacklistRequests()
    {
        return $this->hasMany(BlacklistRequest::class);
    }

    // public function getFinalAdultPriceAttribute()
    // {
    //     $offer = $this->trip->offer; // singular now

    //     if ($offer && Carbon::parse($offer->start_date) <= now() && Carbon::parse($offer->end_date) >= now()) {
    //         return $this->trip->adult_price * (1 - $offer->discount_percentage / 100);
    //     }

    //     return $this->trip->adult_price;
    // }

    // public function getFinalChildPriceAttribute()
    // {
    //     $offer = $this->trip->offer; // singular now

    //     if ($offer && Carbon::parse($offer->start_date) <= now() && Carbon::parse($offer->end_date) >= now()) {
    //         return $this->trip->child_price * (1 - $offer->discount_percentage / 100);
    //     }

        // return $this->trip->child_price;
    // }
}
