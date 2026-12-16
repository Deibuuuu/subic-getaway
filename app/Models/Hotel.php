<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Facades\Storage;

class Hotel extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image_path',
    ];

    public function features(): HasMany 
    {
        return $this->hasMany(HotelFeature::class, 'hotel_id');
    }

    public function rooms(): HasMany 
    {
        return $this->hasMany(Room::class, 'hotel_id');
    }

    public function bookings(): HasManyThrough
    {
        return $this->hasManyThrough(Booking::class, Room::class,
        'hotel_id', 'room_id');
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image_path) {
            if (file_exists(public_path($this->image_path))) {
                return asset($this->image_path);
            }

            if (Storage::disk('public')->exists($this->image_path)) {
                return asset('storage/' . ltrim($this->image_path, '/'));
            }
        }

        return asset('image/placeholders/hotel-placeholder.png');
    }
}
