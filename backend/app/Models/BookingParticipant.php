<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingParticipant extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'name',
        'birth_date',
        'national_num',
        'passport_num',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
