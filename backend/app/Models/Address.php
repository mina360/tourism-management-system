<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_id',
        'address',
        'image_path'
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function attractions()
    {
        return $this->hasMany(Attraction::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function startTrips()
    {
        return $this->hasMany(Trip::class, 'start_address_id');
    }

    public function endTrips()
    {
        return $this->hasMany(Trip::class, 'end_address_id');
    }

    public function hotels()
    {
        return $this->hasMany(Hotel::class);
    }

    public function privateTrips()
    {
        return $this->hasMany(PrivateTripsRequests::class);
    }
}
