<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database for Vije Boutique Resort.
     */
    public function run(): void
    {
        // 1. Seed Roles, Permissions, Languages & Navigation Menus
        $this->call(RoleAndPermissionSeeder::class);
        $this->call(LanguageSeeder::class);
        $this->call(NavigationMenuSeeder::class);

        // 2. Seed Default Super Admin User
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@vije.com'],
            [
                'name' => 'Super Administrator Vije',
                'username' => 'superadmin',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->assignRole('super_admin');

        // 3. Seed Default Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@vije.com'],
            [
                'name' => 'General Manager Admin',
                'username' => 'admin',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');

        // 4. Seed Reservation Staff
        $reservationStaff = User::updateOrCreate(
            ['email' => 'reservation@vije.com'],
            [
                'name' => 'Reservation Frontdesk Staff',
                'username' => 'reservation',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $reservationStaff->assignRole('reservation_staff');

        // 5. Seed Finance Officer
        $financeUser = User::updateOrCreate(
            ['email' => 'finance@vije.com'],
            [
                'name' => 'Finance & Accounting Lead',
                'username' => 'finance',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $financeUser->assignRole('finance');

        // 6. Seed Content Creator (Content Manager)
        $contentCreator = User::updateOrCreate(
            ['email' => 'content@vije.com'],
            [
                'name' => 'Content Creator Vije',
                'username' => 'content',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $contentCreator->assignRole('content_manager');

        // Assign 'admin' role to any legacy admin users
        User::where('email', 'admin@vije.com')->get()->each(function ($u) {
            $u->assignRole('admin');
        });

        // Ensure all admin users have email_verified_at set
        User::role('admin')->update(['email_verified_at' => now()]);
        User::role('super_admin')->update(['email_verified_at' => now()]);

        // 6. Seed Hotel Domain Data (Rooms, Villas, Bookings)
        $this->call(HotelSeeder::class);

        // 7. Seed Settings & Pages
        $this->call(SettingSeeder::class);
        $this->call(PageAndSectionSeeder::class);
        $this->call(ExclusiveOffersSeeder::class);

        // 8. Seed Categories & News & Stories Articles
        $wellnessCat = Category::updateOrCreate(['slug' => 'wellness-rituals'], ['name' => 'Wellness & Rituals']);
        $culinaryCat = Category::updateOrCreate(['slug' => 'culinary-heritage'], ['name' => 'Culinary Heritage']);
        $ubudCat = Category::updateOrCreate(['slug' => 'discover-ubud'], ['name' => 'Discover Ubud']);

        $articles = [
            [
                'slug' => 'morning-serenity-in-ubud-river-valley',
                'title' => 'Morning Serenity in the Ubud River Valley',
                'category_id' => $ubudCat->id,
                'status' => 'published',
                'featured_image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1200&q=80',
                'content' => '<p>As dawn breaks over the emerald canopy of Ubud, mist rises gently from the sacred river valley below Vije Boutique Resort. Guests awaken to the soft chorus of tropical birds and the distant chime of morning temple offerings.</p><p>Our Quiet Luxury philosophy invites you to slow down—begin with a cup of warm Balinese ginger tea on your private terrace, followed by sunrise breathwork at our open-air yoga pavilion.</p>',
                'meta_title' => 'Morning Serenity in Ubud River Valley — Vije Boutique Resort',
                'meta_description' => 'Experience quiet luxury mornings surrounded by Ubud’s rainforest canopy, sacred river valley, and sunrise wellness rituals at Vije Boutique Resort.',
            ],
            [
                'slug' => 'farm-to-table-balinese-tasting-menu',
                'title' => 'Farm-to-Table Balinese Tasting Menu',
                'category_id' => $culinaryCat->id,
                'status' => 'published',
                'featured_image' => 'https://images.unsplash.com/photo-1544148103-0773bf10d330?auto=format&fit=crop&w=1200&q=80',
                'content' => '<p>Every dish served at Vije’s dining pavilion begins at dawn in the organic highland farms of Bedugul. Our culinary team works closely with local growers to harvest heirloom spices, wild ferns, and aromatic herbs.</p><p>Each evening, enjoy a curated multi-course tasting menu that honors ancestral Balinese recipes with refined contemporary presentation.</p>',
                'meta_title' => 'Farm-to-Table Balinese Tasting Menu — Vije Boutique Resort',
                'meta_description' => 'Discover organic highland ingredients and refined Balinese heritage cuisine at Vije Boutique Resort in Ubud.',
            ],
            [
                'slug' => 'sacred-melukat-water-purification-ritual',
                'title' => 'Sacred Melukat Water Purification Ritual',
                'category_id' => $wellnessCat->id,
                'status' => 'published',
                'featured_image' => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=1200&q=80',
                'content' => '<p>Rooted in centuries-old Balinese spiritual tradition, the Melukat ceremony is a sacred water cleansing ritual designed to restore emotional clarity and inner balance.</p><p>Guided by our resident priest at a tranquil natural spring, guests are invited to release tension and welcome quiet renewal.</p>',
                'meta_title' => 'Sacred Melukat Water Purification — Vije Boutique Resort',
                'meta_description' => 'Immerse in a traditional Balinese Melukat water purification ceremony curated by Vije Boutique Resort Ubud.',
            ],
            [
                'slug' => 'vije-boutique-resort-ubud-video-tour',
                'title' => 'Vije Boutique Resort Ubud — Sanctuary Video Tour',
                'category_id' => $ubudCat->id,
                'status' => 'published',
                'featured_image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=80',
                'video_url' => 'https://www.youtube.com/watch?v=LXb3EKWsInQ',
                'content' => '<p>Take a serene visual journey through Vije Boutique Resort in Ubud, Bali. From our infinity jungle pool and private pool villas to the tranquil river valley below, experience Quiet Luxury in motion.</p>',
                'meta_title' => 'Vije Boutique Resort Ubud Video Tour',
                'meta_description' => 'Watch the official sanctuary video tour of Vije Boutique Resort in Ubud, Bali.',
            ],
        ];

        foreach ($articles as $article) {
            Post::updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}
