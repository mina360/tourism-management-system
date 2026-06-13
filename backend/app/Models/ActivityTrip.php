<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityTrip extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'trip_id',
        'activity_type',
    ];

    public function bookingActivities()
    {
        return $this->hasMany(BookingActivity::class);
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
