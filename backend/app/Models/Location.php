<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'country',
        'city',
        'image_path'
    ];

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }
}
