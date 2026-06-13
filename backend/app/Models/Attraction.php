<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attraction extends Model
{
    use HasFactory;

    protected $fillable = [
        'address_id',
        'attraction_name',
        'info',
        'image_path'
    ];

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function activities() {
        return $this->hasMany(Activity::class);
    }
}
