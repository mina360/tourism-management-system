<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    protected $fillable = [
        'address_id',
        'name',
        'website',
        'contact_num',
        'image_path',
    ];

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function address() {
        return $this->belongsTo(Address::class);
    }
}
