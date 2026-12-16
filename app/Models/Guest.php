<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guest extends Model
{
    protected $fillable = [
        'full_name',
        'city',
        'province',
        'telephone',
        'email',
        'preferred_contact',

    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'guest_id');
    }
}
