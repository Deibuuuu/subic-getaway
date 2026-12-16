<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Booking extends Model
{
    protected $fillable = [
        'guest_id',
        'room_id',
        'desired_destination',
        'date_of_arrival',
        'date_of_return',
        'adults_count',
        'children_count',
        'notes'       
    ];

    protected $casts = [
        'date_of_arrival' => 'date',
        'date_of_return' => 'date',
        'adults_count' => 'integer',
        'children_count' => 'integer'
    ];

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class, 'guest_id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    public function activities(): BelongsToMany
    {
        return $this->belongsToMany(Activity::class, 'booking_activities', 'booking_id',
        'activity_id');
    }
}
