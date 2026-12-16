<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class HotelFeature extends Model
{
    protected $table = 'hotel_features';

    protected $fillable = [
        'hotel_id',
        'title',
        'description',
        'image_path',
    ];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    //returns null when there is no actual image
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image_path) {
           if (file_exists(public_path($this->image_path))) {
                return asset($this->image_path);
            }

            if (Storage::disk('public')->exists($this->image_path)) {
                return asset('storage/' . ltrim($this->image_path, '/'));
            }
        }
        return null;
    }
}
