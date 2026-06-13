<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;


class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'start_address_id',
        'end_address_id',
        'category_id',
        'type_id',
        'duration',
        'adult_price',
        'child_price',
        'capacity',
        'status',
        'hotel_id',
        'guider_id',
        'image_path',
    ];

    protected $appends = ['final_adult_price', 'final_child_price'];

    public function activities()
    {
        return $this->belongsToMany(Activity::class, 'activity_trips', 'trip_id', 'activity_id')
            ->withPivot('activity_type');
    }


    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function type()
    {
        return $this->belongsTo(Type::class);
    }
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function guider()
    {
        return $this->belongsTo(User::class, 'guider_id');
    }

    public function startAddress()
    {
        return $this->belongsTo(Address::class, 'start_address_id');
    }
    public function endAddress()
    {
        return $this->belongsTo(Address::class, 'end_address_id');
    }

    public function availabilities()
    {
        return $this->hasMany(Availability::class);
    }

    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'favorites', 'trip_id', 'tourist_id');
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function averageRatings()
    {
        return $this->ratings()->avg('rating');
    }

    public function offer()
    {
        return $this->hasOne(Offer::class);
    }

    public function getFinalAdultPriceAttribute()
    {
        $offer = $this->offer;

        if ($offer && $offer->start_date <= now() && $offer->end_date >= now()) {
            $discount = ($this->adult_price * $offer->discount_percentage) / 100;
            return $this->adult_price - $discount;
        }

        return $this->adult_price;
    }

    public function getFinalChildPriceAttribute()
    {
        $offer = $this->offer;

        if ($offer && $offer->start_date <= now() && $offer->end_date >= now()) {
            $discount = ($this->child_price * $offer->discount_percentage) / 100;
            return $this->child_price - $discount;
        }

        return $this->child_price;
    }
}
