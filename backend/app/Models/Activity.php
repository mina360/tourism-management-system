<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'address_id',
        'attraction_id',
        'name',
        'description',
        'image_path',
        'duration',
        'adult_price',
        'child_price',
    ];

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function attraction()
    {
        return $this->belongsTo(Attraction::class);
    }

    public function trips() {
        return $this->belongsToMany(Trip::class, 'activity_trips', 'activity_id', 'trip_id');
    }
}
