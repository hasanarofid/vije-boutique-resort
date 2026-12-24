<?php

use App\Models\NavigationMenu;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $pages = [
            '/overview/our-heritage' => [
                'subtitle' => 'Rooted in Bentuyung, Ubud — where Javanese Pendopo heritage meets Balinese tranquility.',
                'blocks' => [
                    [
                        'id' => 'blk_heritage_1',
                        'type' => 'text',
                        'heading' => 'A Sanctuary Crafted in Bentuyung, Ubud',
                        'body' => '<p>Tucked along Jalan Suweta in the tranquil village of Bentuyung, just fifteen minutes from central Ubud, Vije Boutique Resort was envisioned as an intimate retreat where slow living and cultural craftsmanship naturally converge.</p><p>Every pathway, carved timber doorway, and tropical garden courtyard honors traditional Indonesian artistry while offering effortless contemporary comfort.</p>',
                    ],
                    [
                        'id' => 'blk_heritage_img',
                        'type' => 'image',
                        'url' => '/images/gallery/vije-pendopo-dining.jpg',
                        'caption' => 'The iconic wooden Pendopo at Vije Boutique Resort — a timeless gathering pavilion in Ubud.',
                    ],
                    [
                        'id' => 'blk_heritage_2',
                        'type' => 'text',
                        'heading' => 'The Spirit of Quiet Hospitality',
                        'body' => '<p>At the heart of the resort stands our heritage teak Pendopo, surrounded by lotus ponds and emerald forest canopies. Designed for unhurried mornings and serene evenings, Vije invites guests to experience Bali with warmth, privacy, and authenticity.</p>',
                    ],
                ],
            ],
            '/overview/discover-ubud' => [
                'subtitle' => 'Fifteen minutes from central Ubud, surrounded by sacred temples, rice terraces, and river valleys.',
                'blocks' => [
                    [
                        'id' => 'blk_ubud_1',
                        'type' => 'text',
                        'heading' => 'Beyond the Emerald Canopy',
                        'body' => '<p>Ubud is the cultural and spiritual heart of Bali. From morning walks through terraced paddies in Bentuyung to sacred temple ceremonies and artisan workshops, every journey begins right outside your sanctuary.</p>',
                    ],
                    [
                        'id' => 'blk_ubud_img',
                        'type' => 'image',
                        'url' => '/images/gallery/vije-infinity-pool.jpg',
                        'caption' => 'Jungle-facing infinity pool overlooking Ubud’s lush tropical valley.',
                    ],
                    [
                        'id' => 'blk_ubud_2',
                        'type' => 'text',
                        'heading' => 'Curated Local Exploration',
                        'body' => '<p>Our concierge team arranges private guided excursions to hidden waterfalls, traditional markets, and highland vistas tailored to your pace.</p>',
                    ],
                ],
            ],
            '/overview/facilities' => [
                'subtitle' => 'Thoughtful spaces designed for rest, dining, and quiet connection with nature.',
                'blocks' => [
                    [
                        'id' => 'blk_fac_1',
                        'type' => 'text',
                        'heading' => 'Infinity Pool, Pendopo & Resort Grounds',
                        'body' => '<p>Unwind beside our jungle-facing infinity pool, savor Balinese and international cuisine at Vije Restaurant &amp; Pendopo, or enjoy quiet afternoon tea rituals surrounded by tropical gardens.</p>',
                    ],
                    [
                        'id' => 'blk_fac_img',
                        'type' => 'image',
                        'url' => '/images/gallery/vije-pool-bar.jpg',
                        'caption' => 'Poolside lounge and sun deck at Vije Boutique Resort.',
                    ],
                ],
            ],
            '/wellness/spa' => [
                'subtitle' => 'Restorative Balinese spa rituals amidst the soothing sounds of Ubud’s rainforest.',
                'blocks' => [
                    [
                        'id' => 'blk_spa_1',
                        'type' => 'text',
                        'heading' => 'Holistic Balinese Healing',
                        'body' => '<p>Reconnect body and mind through traditional Balinese massage, botanical body scrubs, and aromatic floral bath rituals prepared with natural island ingredients.</p>',
                    ],
                    [
                        'id' => 'blk_spa_img',
                        'type' => 'image',
                        'url' => '/images/gallery/vije-villa-bedroom.jpg',
                        'caption' => 'Serene private sanctuary spaces designed for deep rest and renewal.',
                    ],
                ],
            ],
            '/wellness/yoga' => [
                'subtitle' => 'Mindful movement and breathwork under the open sky of Ubud.',
                'blocks' => [
                    [
                        'id' => 'blk_yoga_1',
                        'type' => 'text',
                        'heading' => 'Morning & Sunset Practice',
                        'body' => '<p>Begin your day with guided Hatha or Vinyasa sessions on our open-air deck surrounded by tropical greenery, tailored for both beginners and seasoned practitioners.</p>',
                    ],
                    [
                        'id' => 'blk_yoga_img',
                        'type' => 'image',
                        'url' => '/images/vije-yoga.webp',
                        'caption' => 'Open-air yoga session at Vije Boutique Resort Ubud.',
                    ],
                ],
            ],
            '/experiences/explore-bali' => [
                'subtitle' => 'Guided walks, sacred temples, and authentic countryside trails around Ubud.',
                'blocks' => [
                    [
                        'id' => 'blk_exp_bali_1',
                        'type' => 'text',
                        'heading' => 'Walk Through Living Heritage',
                        'body' => '<p>Step off the beaten path with our local guides through quiet rice ridges, village temples, and emerald jungle trails surrounding Bentuyung and Ubud.</p>',
                    ],
                    [
                        'id' => 'blk_exp_bali_img',
                        'type' => 'image',
                        'url' => '/images/vije-explore-bali.webp',
                        'caption' => 'Guided morning trek along Ubud’s scenic countryside ridges.',
                    ],
                ],
            ],
            '/experiences/curate-your-stay' => [
                'subtitle' => 'Personalized culinary, wellness, and cultural experiences crafted around your stay.',
                'blocks' => [
                    [
                        'id' => 'blk_curate_1',
                        'type' => 'text',
                        'heading' => 'Bespoke Ubud Moments',
                        'body' => '<p>From hands-on Balinese cooking classes using fresh market spices to private candlelight dinners by the pool, our team tailors every experience to your preferences.</p>',
                    ],
                    [
                        'id' => 'blk_curate_img',
                        'type' => 'image',
                        'url' => '/images/vije-cooking-class.webp',
                        'caption' => 'Traditional Balinese cooking class with Vije’s culinary team.',
                    ],
                ],
            ],
            '/experiences/celebrations' => [
                'subtitle' => 'Intimate honeymoons, anniversaries, and private poolside celebrations in Ubud.',
                'blocks' => [
                    [
                        'id' => 'blk_cel_1',
                        'type' => 'text',
                        'heading' => 'Celebrate Life’s Quiet Milestones',
                        'body' => '<p>Whether marking a honeymoon, anniversary, or intimate family gathering, our team prepares bespoke floral turndowns, private dining setups, and serene villa experiences.</p>',
                    ],
                    [
                        'id' => 'blk_cel_img',
                        'type' => 'image',
                        'url' => '/images/hero/hero-2-private-pool.jpg',
                        'caption' => 'Private Pool Villa Garden View prepared for romantic stays.',
                    ],
                ],
            ],
            '/experiences/complimentary-experiences' => [
                'subtitle' => 'Daily privileges included with your direct stay at Vije Boutique Resort.',
                'blocks' => [
                    [
                        'id' => 'blk_comp_1',
                        'type' => 'text',
                        'heading' => 'Complimentary Daily Privileges',
                        'body' => '<p>Guests enjoy daily à la carte breakfast, afternoon tea rituals, seasonal fresh fruits upon arrival, and scheduled resort activities designed to enrich your stay.</p>',
                    ],
                    [
                        'id' => 'blk_comp_img',
                        'type' => 'image',
                        'url' => '/images/gallery/vije-royal-living.jpg',
                        'caption' => 'Spacious living pavilion at Vije Boutique Resort Ubud.',
                    ],
                ],
            ],
        ];

        foreach ($pages as $url => $payload) {
            NavigationMenu::where('url', $url)->update([
                'subtitle' => $payload['subtitle'],
                'blocks' => $payload['blocks'],
            ]);
        }
    }

    public function down(): void
    {
        //
    }
};
