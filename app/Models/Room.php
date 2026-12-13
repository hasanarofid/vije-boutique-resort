<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'wp_post_id',
        'name',
        'slug',
        'room_code',
        'category',
        'view_type',
        'badge',
        'description',
        'price_per_night',
        'size_sqm',
        'capacity',
        'max_adults',
        'max_children',
        'bed_type',
        'image_url',
        'gallery',
        'amenities',
        'total_units',
        'is_available',
        'sort_order',
    ];

    protected $casts = [
        'wp_post_id' => 'integer',
        'price_per_night' => 'decimal:2',
        'max_adults' => 'integer',
        'max_children' => 'integer',
        'gallery' => 'array',
        'amenities' => 'array',
        'is_available' => 'boolean',
        'total_units' => 'integer',
        'sort_order' => 'integer',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
