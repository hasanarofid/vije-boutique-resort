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

        $mainOrder = 1;
        foreach ($tree as $mainTitle => $children) {
            $parent = NavigationMenu::updateOrCreate(
                ['parent_id' => null, 'title' => $mainTitle],
                ['url' => null, 'is_active' => true, 'sort_order' => $mainOrder++]
            );

            $childOrder = 1;
            foreach ($children as $child) {
                NavigationMenu::updateOrCreate(
                    ['parent_id' => $parent->id, 'title' => $child['title']],
                    ['url' => $child['url'], 'is_active' => true, 'sort_order' => $childOrder++]
                );
            }
        }
    }
}
