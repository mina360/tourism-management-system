<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'image_path',
        'phone_num',
        'passport_num',
        'national_num',
        'points_balance'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function guidedTrips()
    {
        return $this->hasMany(Trip::class, 'guider_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function favoriteTrips()
    {
        return $this->belongsToMany(Trip::class, 'favorites', 'tourist_id', 'trip_id');
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function tourGuiderProfile()
    {
        return $this->hasOne(TourGuiderProfile::class);
    }

    public function languages()
    {
        return $this->belongsToMany(Language::class, 'language_users');
    }

    // As Guider - requests they created
    public function blacklistRequestsMade()
    {
        return $this->hasMany(BlacklistRequest::class, 'guider_id');
    }

    // As Tourist - requests made against this user
    public function blacklistRequestsAgainst()
    {
        return $this->hasMany(BlacklistRequest::class, 'tourist_id');
    }

    // In User.php
    public function isBlacklistedFromTrip(Trip $trip): bool
    {
        return BlacklistRequest::where('tourist_id', $this->id)
            ->where('status', 'accepted')
            ->where(function ($query) use ($trip) {
                $query->where('block_globally', true)
                    ->orWhereHas('availability', function ($q) use ($trip) {
                        $q->where('trip_id', $trip->id);
                    });
            })
            ->exists();
    }

    public function privateTripsAsTourist()
    {
        return $this->hasMany(PrivateTripsRequests::class, 'tourist_id');
    }

    public function privateTripsAsGuider()
    {
        return $this->hasMany(PrivateTripsRequests::class, 'guider_id');
    }

    public function guidedPrivateTrips()
    {
        return $this->hasMany(PrivateTripsRequests::class, 'guider_id');
    }
}
