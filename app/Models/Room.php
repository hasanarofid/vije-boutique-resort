<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    public const EDITORIAL_SLUGS = [
        'SGV' => 'suite-garden-view',
        'SJV' => 'suite-jungle-view',
        'PVG' => 'pool-villa-garden-view',
        'PVJ' => 'pool-villa-jungle-view',
        '1BFJV' => 'one-bedroom-family-jungle-view',
        '2BRFJV' => 'two-bedrooms-royal-family-jungle-view',
    ];

    public const ALARIC_ROOM_IDS = [
        'SGV' => 'DRGB', 'SJV' => 'SRRV', 'PVG' => 'PPGV',
        'PVJ' => 'PRPV', '1BFJV' => 'PRS', '2BRFJV' => 'TBRF',
    ];

    public const FEATURED_CODES = ['SJV', 'PVJ', '1BFJV'];

    public function featuredPosition(): ?int
    {
        $position = array_search($this->room_code, self::FEATURED_CODES, true);

        return $position === false ? null : $position + 1;
    }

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

    public function photos(): array
    {
        return array_values(array_unique(array_filter(
            [$this->image_url, ...($this->gallery ?? [])],
            fn ($url) => is_string($url) && trim($url) !== ''
        )));
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function editorialPath(): string
    {
        return '/suites-villas/' . (self::EDITORIAL_SLUGS[$this->room_code] ?? $this->slug);
    }
}
