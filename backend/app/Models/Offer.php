<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'title',
        'discount_percentage',
        'start_date',
        'end_date',
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
