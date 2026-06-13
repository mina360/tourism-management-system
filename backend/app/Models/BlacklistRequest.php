<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlacklistRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'guider_id',
        'tourist_id',
        'availability_id',
        'reason',
        'notes',
        'status',
        'block_globally',
    ];

    public function guider()
    {
        return $this->belongsTo(User::class, 'guider_id');
    }

    public function tourist()
    {
        return $this->belongsTo(User::class, 'tourist_id');
    }

    public function availability()
    {
        return $this->belongsTo(Availability::class);
    }

    // In BlacklistRequest.php

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopeDenied($query)
    {
        return $query->where('status', 'denied');
    }

    public function trip()
    {
        return $this->availability ? $this->availability->trip() : null;
    }
}
