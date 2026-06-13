<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrivateTripsActivities extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'private_trips_requests_id',
    ];

    // Relations
    public function request()
    {
        return $this->belongsTo(PrivateTripsRequests::class, 'private_trips_requests_id');
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class, 'activity_id');
    }
}
