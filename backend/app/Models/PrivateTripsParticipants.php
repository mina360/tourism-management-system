<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrivateTripsParticipants extends Model
{
    use HasFactory;

    protected $fillable = [
        'private_trips_requests_id',
        'name',
        'birth_date',
        'national_num',
        'passport_num',
    ];

    public function request()
    {
        return $this->belongsTo(PrivateTripsRequests::class, 'private_trips_requests_id');
    }
}
