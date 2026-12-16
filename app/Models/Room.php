<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Room extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'hotel_id',
        'name',
        'price',
        'description',
        'image_path',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image_path) {
            if (file_exists(public_path($this->image_path))) {
                return asset($this->image_path);
            }

            if (Storage::disk('public')->exists($this->image_path)) {
                return asset('storage/'.ltrim($this->image_path, '/'));
            }
        }

        return asset('image/placeholders/room-placeholder.png');
    }
}
