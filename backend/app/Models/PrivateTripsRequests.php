<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrivateTripsRequests extends Model
{
    use HasFactory;

    protected $casts = [
        'date' => 'datetime',
    ];

    protected $fillable = [
        'start_address_id',
        'end_address_id',
        'guider_id',
        'tourist_id',
        'hotel_id',
        'adult_num',
        'child_num',
        'duration',
        'date',
        'phone_num',
        'approximate_budget',
        'other_services',
        'other_notes',
        'status',
    ];

    // Relations
    public function guider()
    {
        return $this->belongsTo(User::class, 'guider_id');
    }

    public function tourist()
    {
        return $this->belongsTo(User::class, 'tourist_id');
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    public function startAddress()
    {
        return $this->belongsTo(Address::class, 'start_address_id');
    }

    public function endAddress()
    {
        return $this->belongsTo(Address::class, 'end_address_id');
    }

    public function activities()
    {
        return $this->hasMany(PrivateTripsActivities::class, 'private_trips_requests_id');
    }

    public function participants()
    {
        return $this->hasMany(PrivateTripsParticipants::class, 'private_trips_requests_id');
    }

    public function refinedTrip()
    {
        return $this->hasOne(PrivateTrips::class, 'request_id');
    }
}
