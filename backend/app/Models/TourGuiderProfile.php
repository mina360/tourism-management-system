<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourGuiderProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'experiences',
        'specializations'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
