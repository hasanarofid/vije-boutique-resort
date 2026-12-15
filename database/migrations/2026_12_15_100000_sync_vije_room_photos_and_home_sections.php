<?php

use App\Models\Page;
use App\Models\Room;
use App\Models\Section;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $roomPhotos = [
            'Suite Room Garden View' => [
                'image_url' => '/images/rooms/suite-garden-view.jpg',
                'gallery' => [
                    '/images/rooms/suite-garden-view.jpg',
                    '/images/rooms/suite-garden-view-2.jpg',
                    '/images/rooms/suite-garden-view-3.jpg',
                    '/images/rooms/suite-garden-view-4.jpg',
                ],
            ],
            'Suite with Jungle View' => [
                'image_url' => '/images/rooms/suite-jungle-view.jpg',
                'gallery' => [
                    '/images/rooms/suite-jungle-view.jpg',
                    '/images/rooms/suite-jungle-view-2.jpg',
                    '/images/rooms/suite-jungle-view-3.jpg',
                    '/images/rooms/suite-jungle-view-4.jpg',
                ],
            ],
            'Private Pool Villa Garden View' => [
                'image_url' => '/images/rooms/pool-villa-garden-view.jpg',
                'gallery' => [
                    '/images/rooms/pool-villa-garden-view.jpg',
                    '/images/rooms/pool-villa-garden-view-2.jpg',
                    '/images/rooms/pool-villa-garden-view-3.jpg',
                    '/images/rooms/pool-villa-garden-view-4.jpg',
                ],
            ],
            'Private Pool Villa Jungle View' => [
                'image_url' => '/images/rooms/pool-villa-jungle-view.jpg',
                'gallery' => [
                    '/images/rooms/pool-villa-jungle-view.jpg',
                    '/images/rooms/pool-villa-jungle-view-2.jpg',
                    '/images/rooms/pool-villa-jungle-view-3.jpg',
                    '/images/rooms/pool-villa-jungle-view-4.jpg',
                ],
            ],
            'One Bedroom Family Jungle View' => [
                'image_url' => '/images/rooms/one-bedroom-family-jungle.jpg',
                'gallery' => [
                    '/images/rooms/one-bedroom-family-jungle.jpg',
                    '/images/rooms/one-bedroom-family-jungle-2.jpg',
                    '/images/rooms/one-bedroom-family-jungle-3.jpg',
                    '/images/rooms/one-bedroom-family-jungle-4.jpg',
                ],
            ],
            'Two Bedroom Royal Family Jungle View' => [
                'image_url' => '/images/rooms/two-bedroom-royal-family.jpg',
                'gallery' => [
                    '/images/rooms/two-bedroom-royal-family.jpg',
                    '/images/rooms/two-bedroom-royal-family-2.jpg',
                    '/images/rooms/two-bedroom-royal-family-3.jpg',
                    '/images/rooms/two-bedroom-royal-family-4.jpg',
                ],
            ],
        ];

        foreach ($roomPhotos as $name => $photos) {
            Room::where('name', $name)->update([
                'image_url' => $photos['image_url'],
                'gallery' => json_encode($photos['gallery']),
            ]);
        }

        $homePage = Page::firstOrCreate(
            ['slug' => 'home'],
            [
                'title' => 'Home',
                'meta_description' => 'Experience quiet luxury and natural serenity at Vije Boutique Resort in Ubud, Bali.',
                'is_active' => true,
            ]
        );

        $sections = [
            [
                'key' => 'hero',
                'title' => 'Hero Slider',
                'order' => 1,
                'is_active' => true,
                'content' => [
                    'slides' => [
                        [
                            'label' => 'Jungle Sanctuary',
                            'eyebrow' => 'UBUD, BALI — INDONESIA',
                            'title' => 'Where Luxury Meets Serenity',
                            'subtitle' => 'An intimate sanctuary in the lush hills of Ubud designed for slow living and timeless elegance.',
                            'image_url' => '/images/hero/hero-1-jungle-sanctuary.jpg',
                            'video_url' => '',
                            'primary_cta_text' => 'Explore Residences',
                            'primary_cta_link' => '#villas',
                            'secondary_cta_text' => 'Book Your Stay',
                            'secondary_cta_link' => '#booking',
                        ],
                        [
                            'label' => 'Private Pool Villas',
                            'eyebrow' => 'QUIET LUXURY RETREAT',
                            'title' => 'Private Sanctuaries in Nature',
                            'subtitle' => 'Handcrafted Balinese teak, serene infinity pools, and uninterrupted rainforest views.',
                            'image_url' => '/images/hero/hero-2-private-pool.jpg',
                            'video_url' => '',
                            'primary_cta_text' => 'View Pool Villas',
                            'primary_cta_link' => '#villas',
                            'secondary_cta_text' => 'Reserve Direct',
                            'secondary_cta_link' => '#booking',
                        ],
                        [
                            'label' => 'Royal Family Living',
                            'eyebrow' => 'TIMELESS HOSPITALITY',
                            'title' => 'Crafted for Unhurried Stays',
                            'subtitle' => 'Spacious two-bedroom royal residences and bespoke wellness journeys in the heart of Bali.',
                            'image_url' => '/images/hero/hero-3-royal-villa.jpg',
                            'video_url' => '',
                            'primary_cta_text' => 'Discover Experiences',
                            'primary_cta_link' => '#experiences',
                            'secondary_cta_text' => 'Book Your Stay',
                            'secondary_cta_link' => '#booking',
                        ],
                    ],
                ],
            ],
            [
                'key' => 'editorial',
                'title' => 'Editorial Introduction',
                'order' => 2,
                'is_active' => true,
                'content' => [
                    'eyebrow' => 'Sanctuary of Calm',
                    'title' => 'An intimate retreat designed for those who appreciate the beauty of slow living.',
                    'description' => 'Tucked away along Suweta in Ubud, Vije Boutique Resort blends warm Balinese artistry, lush tropical gardens, and bespoke hospitality with seamless direct booking.',
                ],
            ],
            [
                'key' => 'features',
                'title' => 'Resort Highlights',
                'order' => 3,
                'is_active' => true,
                'content' => [
                    'items' => [
                        ['value' => '6', 'label' => 'Sanctuary Residences'],
                        ['value' => '24/7', 'label' => 'Personal Butler'],
                        ['value' => '100%', 'label' => 'Direct Best Rate'],
                    ],
                ],
            ],
            [
                'key' => 'testimonials',
                'title' => 'Guest Testimonials',
                'order' => 4,
                'is_active' => true,
                'content' => [
                    'eyebrow' => 'Guest Reflections',
                    'title' => 'Moments Remembered',
                    'items' => [
                        [
                            'quote' => 'Vije Boutique Resort is the epitome of quiet luxury. From the breathtaking pool sunset to the impeccably warm butler service, every detail felt like a dream.',
                            'author' => 'Elena Rostova',
                            'location' => 'Zurich, Switzerland',
                        ],
                        [
                            'quote' => 'If you appreciate slow living, organic architecture, and genuine Balinese hospitality, this is paradise. We left completely renewed.',
                            'author' => 'Julian & Marcus Vance',
                            'location' => 'London, United Kingdom',
                        ],
                    ],
                ],
            ],
            [
                'key' => 'location',
                'title' => 'Location & Contact',
                'order' => 5,
                'is_active' => true,
                'content' => [
                    'eyebrow' => 'Location & Arrival',
                    'title' => 'Jalan Suweta, Ubud',
                    'description' => 'Just 15 minutes from central Ubud yet surrounded by serene tropical forest and rice terraces.',
                    'address' => 'Jalan Suweta, Ubud, Gianyar, Bali 80571',
                    'phone' => '+62 811 3811 7814',
                    'email' => 'reservation@vijeboutiqueresort.com',
                ],
            ],
        ];

        foreach ($sections as $sec) {
            Section::updateOrCreate(
                ['page_id' => $homePage->id, 'key' => $sec['key']],
                [
                    'title' => $sec['title'],
                    'order' => $sec['order'],
                    'is_active' => $sec['is_active'],
                    'content' => $sec['content'],
                ]
            );
        }
    }

    public function down(): void
    {
        //
    }
};
