<?php

namespace Database\Seeders;

use App\Models\NavigationMenu;
use Illuminate\Database\Seeder;

class NavigationMenuSeeder extends Seeder
{
    public function run(): void
    {
        $tree = [
            'Overview' => [
                ['title' => 'Our Heritage', 'url' => '/overview/our-heritage'],
                ['title' => 'Facilities', 'url' => '/overview/facilities'],
                ['title' => 'Discover Ubud', 'url' => '/overview/discover-ubud'],
                ['title' => 'News & Stories', 'url' => '/overview/news-stories'],
            ],
            'Exclusive Offers' => [
                ['title' => 'Romantic Escape', 'url' => '/offers/romantic-escape'],
                ['title' => 'Extended Stay', 'url' => '/offers/extended-stay'],
                ['title' => 'Early Bird', 'url' => '/offers/early-bird'],
                ['title' => 'Seasonal Offers', 'url' => '/offers/seasonal-offers'],
            ],
            'Suites & Villas' => [
                ['title' => 'Suite Garden View', 'url' => '/suites-villas/suite-garden-view'],
                ['title' => 'Suite Jungle View', 'url' => '/suites-villas/suite-jungle-view'],
                ['title' => 'Pool Villa Garden View', 'url' => '/suites-villas/pool-villa-garden-view'],
                ['title' => 'Pool Villa Jungle View', 'url' => '/suites-villas/pool-villa-jungle-view'],
                ['title' => 'One Bedroom Family Jungle View', 'url' => '/suites-villas/one-bedroom-family-jungle-view'],
                ['title' => 'Two Bedrooms Royal Family Jungle View', 'url' => '/suites-villas/two-bedrooms-royal-family-jungle-view'],
            ],
            'Restaurant' => [
                ['title' => 'Menu', 'url' => '/restaurant/menu'],
                ['title' => 'Private Dinner Experience', 'url' => '/restaurant/private-dinner-experience'],
                ['title' => 'Reservation', 'url' => '/restaurant/reservation'],
            ],
            'Wellness' => [
                ['title' => 'Spa', 'url' => '/wellness/spa'],
                ['title' => 'Yoga', 'url' => '/wellness/yoga'],
                ['title' => 'Energy Healing', 'url' => '/wellness/energy-healing'],
                ['title' => 'Balinese Purification', 'url' => '/wellness/balinese-purification'],
            ],
            'Experiences' => [
                ['title' => 'Celebrations', 'url' => '/experiences/celebrations'],
                ['title' => 'Explore Bali', 'url' => '/experiences/explore-bali'],
                ['title' => 'Complimentary Experiences', 'url' => '/experiences/complimentary-experiences'],
                ['title' => 'Curate Your Stay', 'url' => '/experiences/curate-your-stay'],
            ],
        ];

        $sampleImages = [
            'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=1600&q=80',
            'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1600&q=80',
            'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1600&q=80',
            'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=1600&q=80',
        ];

        $mainOrder = 1;
        foreach ($tree as $mainTitle => $children) {
            $parent = NavigationMenu::updateOrCreate(
                ['parent_id' => null, 'title' => $mainTitle],
                ['url' => null, 'is_active' => true, 'sort_order' => $mainOrder++]
            );

            $childOrder = 1;
            foreach ($children as $idx => $child) {
                $existing = NavigationMenu::where('parent_id', $parent->id)
                    ->where('title', $child['title'])
                    ->first();

                $defaultBlocks = [
                    [
                        'id' => 'blk_text_' . ($idx + 1),
                        'type' => 'text',
                        'heading' => $child['title'] . ' — Sanctuary Experience',
                        'body' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
                    ],
                    [
                        'id' => 'blk_img_' . ($idx + 1),
                        'type' => 'image',
                        'url' => $sampleImages[$idx % count($sampleImages)],
                        'caption' => 'Vije Boutique Resort Ubud — ' . $child['title'],
                    ],
                    [
                        'id' => 'blk_text2_' . ($idx + 1),
                        'type' => 'text',
                        'heading' => 'Curated Details & Tranquility',
                        'body' => 'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Curabitur pretium tincidunt lacus, at pharetra felis ultricies sed.',
                    ],
                ];

                NavigationMenu::updateOrCreate(
                    ['parent_id' => $parent->id, 'title' => $child['title']],
                    [
                        'url' => $child['url'],
                        'subtitle' => $existing?->subtitle ?: "Discover {$child['title']} at Vije Boutique Resort, Ubud — Bali.",
                        'blocks' => (!empty($existing?->blocks)) ? $existing->blocks : $defaultBlocks,
                        'is_active' => true,
                        'sort_order' => $childOrder++,
                    ]
                );
            }
        }
    }
}
