<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;
use App\Models\Booking;
use Carbon\Carbon;

class HotelSeeder extends Seeder
{
    /**
     * Seed real Master Room Types adopted from WordPress (vijereso_vije.sql mphb_room_type).
     */
    public function run(): void
    {
        $roomsData = [
            // 1. Suite Room Garden View (WP ID: 2430, 4 units)
            [
                'wp_post_id' => 2430,
                'name' => 'Suite Room Garden View',
                'slug' => 'suite-room-garden-view',
                'room_code' => 'SGV',
                'category' => 'SUITE',
                'view_type' => 'Garden View',
                'badge' => 'Botanical Serenity',
                'description' => 'Bathed in warm natural light, our 54 m² Suite Room Garden View opens onto manicured Balinese tropical gardens with handcrafted teak furnishings and an intimate private terrace.',
                'price_per_night' => 2500000.00,
                'size_sqm' => '54 m²',
                'capacity' => '2 Adults, 1 Child',
                'max_adults' => 2,
                'max_children' => 1,
                'bed_type' => 'Double Bed',
                'image_url' => '/images/rooms/suite-garden-view.jpg',
                'gallery' => ['/images/rooms/suite-garden-view.jpg'],
                'amenities' => [
                    'Private Garden Terrace',
                    'Handcrafted Teak Furnishings',
                    'Rain Shower & Bathtub',
                    'Daily Breakfast Included',
                    'Complimentary High-Speed WiFi',
                ],
                'total_units' => 4,
                'is_available' => true,
                'sort_order' => 1,
            ],
            // 2. Suite with Jungle View (WP ID: 2422, 3 units)
            [
                'wp_post_id' => 2422,
                'name' => 'Suite with Jungle View',
                'slug' => 'suite-with-valley-view',
                'room_code' => 'SJV',
                'category' => 'SUITE',
                'view_type' => 'Jungle View',
                'badge' => 'Rainforest Canopy',
                'description' => 'Wake to the gentle chorus of the Ubud rainforest from an expansive 68.8 m² timber balcony overlooking the emerald river valley.',
                'price_per_night' => 3000000.00,
                'size_sqm' => '68.8 m²',
                'capacity' => '2 Adults',
                'max_adults' => 2,
                'max_children' => 0,
                'bed_type' => 'Double Bed',
                'image_url' => '/images/rooms/suite-jungle-view.jpg',
                'gallery' => ['/images/rooms/suite-jungle-view.jpg', '/images/rooms/suite-garden-view.jpg'],
                'amenities' => [
                    'Elevated Jungle Balcony',
                    'Rainforest Canopy View',
                    'Artisan Coffee & Tea Bar',
                    'Daily Breakfast Included',
                    'Complimentary High-Speed WiFi',
                ],
                'total_units' => 3,
                'is_available' => true,
                'sort_order' => 2,
            ],
            // 3. Private Pool Villa Garden View (WP ID: 2418, 3 units)
            [
                'wp_post_id' => 2418,
                'name' => 'Private Pool Villa Garden View',
                'slug' => 'private-pool-villa-garden-view',
                'room_code' => 'PVG',
                'category' => 'POOL VILLA',
                'view_type' => 'Garden View',
                'badge' => 'Walled Sanctuary',
                'description' => 'A secluded 154 m² walled haven featuring a private stone plunge pool, lush tropical garden courtyard, outdoor rain shower, and shaded daybed.',
                'price_per_night' => 4500000.00,
                'size_sqm' => '154 m²',
                'capacity' => '2 Adults',
                'max_adults' => 2,
                'max_children' => 0,
                'bed_type' => 'Double Bed',
                'image_url' => '/images/rooms/private-pool-villa.jpg',
                'gallery' => ['/images/rooms/private-pool-villa.jpg'],
                'amenities' => [
                    'Private Plunge Pool',
                    'Walled Tropical Garden',
                    'Outdoor Rain Shower & Soaking Tub',
                    'Daily Breakfast Included',
                    'Complimentary High-Speed WiFi',
                ],
                'total_units' => 3,
                'is_available' => true,
                'sort_order' => 3,
            ],
            // 4. Private Pool Villa Jungle View (WP ID: 2412, 4 units)
            [
                'wp_post_id' => 2412,
                'name' => 'Private Pool Villa Jungle View',
                'slug' => 'private-pool-villa-valley-view',
                'room_code' => 'PVJ',
                'category' => 'POOL VILLA',
                'view_type' => 'Jungle View',
                'badge' => 'Signature Residence',
                'description' => 'Suspended above the emerald ravine at 104.5 m², offering an infinity plunge pool, uninterrupted Ubud jungle vistas, and complete privacy.',
                'price_per_night' => 5200000.00,
                'size_sqm' => '104.5 m²',
                'capacity' => '2-3 Guests',
                'max_adults' => 2,
                'max_children' => 1,
                'bed_type' => 'Double Bed',
                'image_url' => '/images/rooms/private-pool-villa.jpg',
                'gallery' => ['/images/rooms/private-pool-villa.jpg', '/images/rooms/suite-jungle-view.jpg'],
                'amenities' => [
                    'Infinity Jungle Plunge Pool',
                    'Valley Horizon Deck',
                    'Personal Concierge Service',
                    'Daily Breakfast Included',
                    'Evening Turndown Ritual',
                ],
                'total_units' => 4,
                'is_available' => true,
                'sort_order' => 4,
            ],
            // 5. One Bedroom Family Jungle View (WP ID: 2435, 3 units)
            [
                'wp_post_id' => 2435,
                'name' => 'One Bedroom Family Jungle View',
                'slug' => 'one-bedroom-family-jungle-view',
                'room_code' => '1BFJV',
                'category' => 'FAMILY VILLA',
                'view_type' => 'Jungle View',
                'badge' => 'Family Retreat',
                'description' => 'Generous 135 m² sanctuary designed for small families seeking spacious living areas, connecting jungle terraces, and a comfortable sofa bed.',
                'price_per_night' => 5800000.00,
                'size_sqm' => '135 m²',
                'capacity' => '2 Adults, 1 Child',
                'max_adults' => 2,
                'max_children' => 1,
                'bed_type' => 'Double Bed & 1 Sofa Bed',
                'image_url' => '/images/rooms/family-jungle-view.jpg',
                'gallery' => ['/images/rooms/family-jungle-view.jpg'],
                'amenities' => [
                    'Spacious Living Pavilion',
                    'Private Jungle Balcony',
                    'Convertible Sofa Bed for Family',
                    'Daily Breakfast Included',
                    'Complimentary High-Speed WiFi',
                ],
                'total_units' => 3,
                'is_available' => true,
                'sort_order' => 5,
            ],
            // 6. Two Bedroom Royal Family Jungle View (WP ID: 2426, 3 units)
            [
                'wp_post_id' => 2426,
                'name' => 'Two Bedroom Royal Family Jungle View',
                'slug' => 'two-bedroom-family-jungle-view',
                'room_code' => '2BRFJV',
                'category' => 'FAMILY ESTATE',
                'view_type' => 'Jungle View',
                'badge' => 'Ultimate Haven',
                'description' => 'Our flagship 160 m² residence for families or close companions, featuring two master bedrooms, panoramic jungle views, and expansive dining and lounge space.',
                'price_per_night' => 7800000.00,
                'size_sqm' => '160 m²',
                'capacity' => '4 Adults',
                'max_adults' => 4,
                'max_children' => 0,
                'bed_type' => '2 Double Beds',
                'image_url' => '/images/rooms/royal-family-villa.jpg',
                'gallery' => ['/images/rooms/royal-family-villa.jpg', '/images/rooms/family-jungle-view.jpg'],
                'amenities' => [
                    'Two Independent Master Bedrooms',
                    'Panoramic Rainforest Terrace',
                    'Dedicated Living & Dining Space',
                    'Daily Breakfast for 4 Guests',
                    'Priority Resort Concierge',
                ],
                'total_units' => 3,
                'is_available' => true,
                'sort_order' => 6,
            ],
            // 7-9. Additional WP Entries (Preserved in DB as inactive for 1:1 WP audit parity; editable in Admin CMS)
            [
                'wp_post_id' => 4326,
                'name' => 'Suite Room Garden View (WP Draft 2026)',
                'slug' => 'suite-room-garden-view-2',
                'room_code' => 'SGV-2',
                'category' => 'SUITE',
                'view_type' => 'Garden',
                'badge' => 'WP Legacy Variant',
                'description' => 'Varian duplikat dari WordPress (post ID 4326) — dinonaktifkan secara default agar tidak tampil ganda di landing page.',
                'price_per_night' => 2500000.00,
                'size_sqm' => '54 m²',
                'capacity' => '2 Adults, 1 Child',
                'max_adults' => 2,
                'max_children' => 1,
                'bed_type' => 'Double Bed',
                'image_url' => '/images/rooms/suite-garden-view.jpg',
                'gallery' => ['/images/rooms/suite-garden-view.jpg'],
                'amenities' => ['Private Garden Terrace'],
                'total_units' => 1,
                'is_available' => false,
                'sort_order' => 7,
            ],
            [
                'wp_post_id' => 4328,
                'name' => 'Suite with Jungle View (WP Draft 2026)',
                'slug' => 'suite-with-jungle-view',
                'room_code' => 'SJV-2',
                'category' => 'SUITE',
                'view_type' => 'Jungle',
                'badge' => 'WP Legacy Variant',
                'description' => 'Varian duplikat dari WordPress (post ID 4328) — dinonaktifkan secara default agar tidak tampil ganda di landing page.',
                'price_per_night' => 3000000.00,
                'size_sqm' => '68.8 m²',
                'capacity' => '2 Adults',
                'max_adults' => 2,
                'max_children' => 0,
                'bed_type' => 'Double Bed',
                'image_url' => '/images/rooms/suite-jungle-view.jpg',
                'gallery' => ['/images/rooms/suite-jungle-view.jpg'],
                'amenities' => ['Jungle Balcony'],
                'total_units' => 2,
                'is_available' => false,
                'sort_order' => 8,
            ],
            [
                'wp_post_id' => 4088,
                'name' => 'Test Room (WP Legacy)',
                'slug' => 'test-room',
                'room_code' => 'TEST',
                'category' => 'ARCHIVE',
                'view_type' => 'Legacy',
                'badge' => 'Archived',
                'description' => 'Data kamar pengujian dari WordPress (post ID 4088). Dinonaktifkan untuk publik.',
                'price_per_night' => 1000000.00,
                'size_sqm' => '50 m²',
                'capacity' => '1 Adult, 2 Children',
                'max_adults' => 1,
                'max_children' => 2,
                'bed_type' => 'Double Bed',
                'image_url' => '/images/rooms/royal-family-villa.jpg',
                'gallery' => ['/images/rooms/royal-family-villa.jpg'],
                'amenities' => [],
                'total_units' => 1,
                'is_available' => false,
                'sort_order' => 9,
            ],
        ];

        // Remove old dummy rooms if they have no bookings
        $dummySlugs = [
            'grand-ocean-pool-villa',
            'sanctuary-garden-suite',
            'royal-two-bedroom-residence',
            'cliffside-horizon-villa',
        ];
        Room::whereIn('slug', $dummySlugs)->doesntHave('bookings')->delete();
        // If any dummy room still has bookings, hide it from public
        Room::whereIn('slug', $dummySlugs)->update(['is_available' => false]);

        foreach ($roomsData as $rData) {
            Room::updateOrCreate(['slug' => $rData['slug']], $rData);
        }

        // Seed sample bookings only if bookings table is empty
        if (Booking::count() === 0) {
            $poolVillaJungle = Room::where('slug', 'private-pool-villa-valley-view')->first();
            $gardenSuite = Room::where('slug', 'suite-room-garden-view')->first();
            $royalFamily = Room::where('slug', 'two-bedroom-family-jungle-view')->first();

            if ($poolVillaJungle && $gardenSuite && $royalFamily) {
                $sampleBookings = [
                    [
                        'booking_code' => 'VBR-202612-001',
                        'room_id' => $poolVillaJungle->id,
                        'guest_name' => 'Elena Rostova',
                        'guest_email' => 'elena.rostova@zurich.ch',
                        'guest_phone' => '+41 79 123 4567',
                        'check_in' => Carbon::now()->addDays(2),
                        'check_out' => Carbon::now()->addDays(5),
                        'guests_count' => 2,
                        'nights_count' => 3,
                        'total_price' => 15600000.00,
                        'payment_status' => 'paid',
                        'payment_method' => 'ALARIC_DIRECT',
                        'special_requests' => 'Honeymoon setup with fresh lotus flowers.',
                    ],
                    [
                        'booking_code' => 'VBR-202612-002',
                        'room_id' => $gardenSuite->id,
                        'guest_name' => 'Julian Vance',
                        'guest_email' => 'julian.vance@london.uk',
                        'guest_phone' => '+44 20 7946 0912',
                        'check_in' => Carbon::now()->subDays(1),
                        'check_out' => Carbon::now()->addDays(3),
                        'guests_count' => 2,
                        'nights_count' => 4,
                        'total_price' => 10000000.00,
                        'payment_status' => 'checked_in',
                        'payment_method' => 'ALARIC_DIRECT',
                        'special_requests' => 'Quiet corner suite near tropical garden.',
                    ],
                    [
                        'booking_code' => 'VBR-202612-003',
                        'room_id' => $royalFamily->id,
                        'guest_name' => 'Dr. Bambang Suryo',
                        'guest_email' => 'bambang.suryo@jakarta.id',
                        'guest_phone' => '+62 812 9876 5432',
                        'check_in' => Carbon::now()->addDays(10),
                        'check_out' => Carbon::now()->addDays(13),
                        'guests_count' => 4,
                        'nights_count' => 3,
                        'total_price' => 23400000.00,
                        'payment_status' => 'pending',
                        'payment_method' => 'ALARIC_DIRECT',
                        'special_requests' => 'Airport transfer pick up at 14:00 WITA.',
                    ],
                ];

                foreach ($sampleBookings as $bData) {
                    Booking::updateOrCreate(['booking_code' => $bData['booking_code']], $bData);
                }
            }
        }
    }
}
