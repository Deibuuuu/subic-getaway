<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Activity extends Model
{
    protected $fillable = [
        'name',
        'category'
    ];

    public function bookings():BelongsToMany
    {
        return $this->belongsToMany(Booking::class, 'booking_activities', 'activity_id',
        'booking_id');
    }
}
