<?php

namespace App\Http\Controllers;

use App\Models\NavigationMenu;
use App\Models\Post;
use App\Models\Room;
use App\Services\TranslationService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EditorialPageController extends Controller
{
    /**
     * Render a published News & Stories article by pretty slug.
     */
    public function showPost(Request $request): Response
    {
        $slug = (string) $request->route('slug');
        $post = Post::with('category')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $locale = app()->getLocale();
        if ($locale !== 'en') {
            $stored = $post->translations[$locale] ?? [];
            $post->title = !empty($stored['title']) ? $stored['title'] : TranslationService::translateText($post->title, $locale);
            $post->content = !empty($stored['content']) ? $stored['content'] : TranslationService::translateText($post->content, $locale);
            if ($post->category) {
                $post->category->name = TranslationService::translateText($post->category->name, $locale);
            }
        }

        return Inertia::render('PostShow', [
            'post' => $post,
        ]);
    }

    /**
     * Render any of the 42 sub-pages defined in PRD V2 using a unified Quiet Luxury template.
     */
    public function show(Request $request): Response
    {
        $category = (string) $request->route('category');
        $slug = $request->route('slug');
        $subslug = $request->route('subslug');
        $path = trim(implode('/', array_filter([$category, $slug, $subslug])), '/');
        $pages = $this->getPageCatalog();

        $menuRecord = NavigationMenu::where('url', '/' . $path)
            ->where('is_active', true)
            ->with('parent')
            ->first();

        $room = null;
        if ($category === 'suites-villas' && $slug && !$subslug) {
            $code = array_search($slug, Room::EDITORIAL_SLUGS, true);
            $room = Room::where($code === false ? 'slug' : 'room_code', $code === false ? $slug : $code)->first();

            abort_if(($code !== false && !$room) || ($room && !$room->is_available), 404);
            if ($room && $room->editorialPath() !== '/' . $path) {
                abort(404);
            }
        }

        if (!isset($pages[$path]) && !$menuRecord && !$room) {
            abort(404);
        }

        $pageData = $pages[$path] ?? [
            'category' => $room ? 'Suites & Villas' : ($menuRecord->parent?->title ?? 'Vije Boutique Resort'),
            'title' => $menuRecord?->title ?? $room->name,
            'subtitle' => $menuRecord ? ($menuRecord->subtitle ?: "Discover {$menuRecord->title} at Vije Boutique Resort, Ubud — Bali.") : '',
            'description' => '',
            'event' => 'view_page',
            'cta_label' => 'Reserve Your Stay',
        ];

        if ($menuRecord) {
            $pageData['title'] = $menuRecord->title;
            if ($menuRecord->subtitle) {
                $pageData['subtitle'] = $menuRecord->subtitle;
            }
            $pageData['blocks'] = $menuRecord->blocks ?? [];
        }

        if ($room) {
            $pageData['event'] = 'view_room';
            $pageData['room_code'] = $room->room_code;
            $pageData['description'] = $room->description;
            $pageData['subtitle'] = implode(' · ', array_filter([$room->size_sqm, $room->capacity, $room->bed_type]));
        }

        $locale = app()->getLocale();
        if ($locale !== 'en') {
            foreach (['category', 'title', 'subtitle', 'description', 'cta_label'] as $field) {
                if (!empty($pageData[$field])) {
                    $pageData[$field] = TranslationService::translateText($pageData[$field], $locale);
                }
            }
            if (!empty($pageData['blocks']) && is_array($pageData['blocks'])) {
                $pageData['blocks'] = array_map(function ($blk) use ($locale) {
                    if (!empty($blk['heading'])) {
                        $blk['heading'] = TranslationService::translateText($blk['heading'], $locale);
                    }
                    if (!empty($blk['body'])) {
                        $blk['body'] = TranslationService::translateText($blk['body'], $locale);
                    }
                    if (!empty($blk['caption'])) {
                        $blk['caption'] = TranslationService::translateText($blk['caption'], $locale);
                    }
                    return $blk;
                }, $pageData['blocks']);
            }
        }

        $posts = $path === 'overview/news-stories'
            ? Post::with('category')->where('status', 'published')->latest()->get()
            : [];

        if ($locale !== 'en' && $posts instanceof \Illuminate\Support\Collection) {
            $posts->transform(function ($post) use ($locale) {
                $stored = $post->translations[$locale] ?? [];
                $post->title = !empty($stored['title']) ? $stored['title'] : TranslationService::translateText($post->title, $locale);
                if ($post->category) {
                    $post->category->name = TranslationService::translateText($post->category->name, $locale);
                }
                return $post;
            });
        }

        return Inertia::render('EditorialPage', [
            'pageData' => $pageData,
            'currentPath' => '/' . $path,
            'posts' => $posts,
            'room' => $room ? [
                'image_url' => $room->image_url,
                'gallery' => $room->photos(),
                'price_per_night' => $room->price_per_night,
                'amenities' => $room->amenities ?? [],
                'max_adults' => $room->max_adults,
                'alaric_room_id' => Room::ALARIC_ROOM_IDS[$room->room_code] ?? null,
            ] : null,
        ]);
    }

    /**
     * Complete 42 sub-page catalog (plus Homepage = 43 pages total per PRD V2).
     *
     * @return array<string, array<string, mixed>>
     */
    private function getPageCatalog(): array
    {
        return [
            // Overview (4)
            'overview/our-heritage' => [
                'category' => 'Overview',
                'title' => 'Our Heritage',
                'subtitle' => 'Rooted in Ubud’s sacred river valley and timeless Balinese artistry.',
                'description' => 'Vije Boutique Resort was conceived as a quiet sanctuary where traditional Balinese craftsmanship meets understated contemporary luxury.',
                'event' => 'view_page',
                'cta_label' => 'Reserve Your Sanctuary',
            ],
            'overview/facilities' => [
                'category' => 'Overview',
                'title' => 'Resort Facilities',
                'subtitle' => 'Thoughtfully curated spaces for stillness, movement, and connection.',
                'description' => 'From our infinity jungle pool and holistic wellness pavilion to private dining terraces overlooking the canopy.',
                'event' => 'view_page',
                'cta_label' => 'Book Your Stay',
            ],
            'overview/discover-ubud' => [
                'category' => 'Overview',
                'title' => 'Discover Ubud',
                'subtitle' => 'The spiritual and cultural heart of Bali, moments from your suite.',
                'description' => 'Explore emerald rice terraces, ancient water temples, and artisan villages curated by our local concierge.',
                'event' => 'view_page',
                'cta_label' => 'Plan Your Journey',
            ],
            'overview/news-stories' => [
                'category' => 'Overview',
                'title' => 'News & Stories',
                'subtitle' => 'Seasonal journals, cultural notes, and quiet moments from Vije.',
                'description' => 'Read the latest stories from our culinary kitchen, wellness practitioners, and Ubud community.',
                'event' => 'view_page',
                'cta_label' => 'Explore Stays',
            ],

            // Exclusive Offers (4)
            'offers/romantic-escape' => [
                'category' => 'Exclusive Offers',
                'title' => 'Romantic Escape',
                'subtitle' => 'An intimate retreat for two amidst Ubud’s misty jungle.',
                'description' => 'Includes private candlelit dinner, couples Balinese massage, and late check-out.',
                'event' => 'view_offer',
                'cta_label' => 'Book Romantic Escape',
            ],
            'offers/extended-stay' => [
                'category' => 'Exclusive Offers',
                'title' => 'Extended Stay',
                'subtitle' => 'Linger longer in stillness with preferential nightly rates.',
                'description' => 'Stay 5 nights or more and enjoy complimentary airport transfers, daily breakfast, and wellness credits.',
                'event' => 'view_offer',
                'cta_label' => 'Book Extended Stay',
            ],
            'offers/early-bird' => [
                'category' => 'Exclusive Offers',
                'title' => 'Early Bird Privilege',
                'subtitle' => 'Plan ahead and enjoy exclusive savings on direct reservations.',
                'description' => 'Reserve at least 30 days in advance via our direct booking engine for up to 20% off.',
                'event' => 'view_offer',
                'cta_label' => 'Claim Early Bird',
            ],
            'offers/seasonal-offers' => [
                'category' => 'Exclusive Offers',
                'title' => 'Seasonal Offers',
                'subtitle' => 'Curated privileges aligned with Bali’s festive and serene seasons.',
                'description' => 'Discover limited-time packages crafted for Nyepi, Galungan, and year-end retreats.',
                'event' => 'view_offer',
                'cta_label' => 'View Seasonal Rates',
            ],

            // Restaurant (3)
            'restaurant/menu' => [
                'category' => 'Restaurant',
                'title' => 'Culinary Menu',
                'subtitle' => 'Farm-to-table Balinese heritage and refined modern plates.',
                'description' => 'Sourced daily from organic Bedugul farms and local fishermen, celebrating pure, honest flavors.',
                'event' => 'view_page',
                'cta_label' => 'Reserve a Table',
            ],
            'restaurant/private-dinner-experience' => [
                'category' => 'Restaurant',
                'title' => 'Private Dinner Experience',
                'subtitle' => 'Candlelit tasting menus under the Ubud stars.',
                'description' => 'An intimate multi-course dinner set beside the river valley or in the privacy of your villa.',
                'event' => 'view_page',
                'cta_label' => 'Inquire Private Dining',
            ],
            'restaurant/reservation' => [
                'category' => 'Restaurant',
                'title' => 'Restaurant Reservation',
                'subtitle' => 'Join us for breakfast, afternoon tea, or evening dining.',
                'description' => 'Reserve your preferred seating overlooking the jungle canopy.',
                'event' => 'view_page',
                'cta_label' => 'Book Now',
            ],

            // Wellness (4)
            'wellness/spa' => [
                'category' => 'Wellness',
                'title' => 'Vije Spa Sanctuary',
                'subtitle' => 'Ancient Balinese healing rituals using organic botanicals.',
                'description' => 'Restore balance with warm stone therapies, herbal compresses, and bespoke aromatherapy.',
                'event' => 'view_page',
                'cta_label' => 'Book Wellness Stay',
            ],
            'wellness/yoga' => [
                'category' => 'Wellness',
                'title' => 'Yoga Pavilion',
                'subtitle' => 'Mindful movement in open-air stillness.',
                'description' => 'Daily guided Hatha, Vinyasa, and breathwork sessions overlooking the morning mist.',
                'event' => 'view_page',
                'cta_label' => 'Explore Retreats',
            ],
            'wellness/energy-healing' => [
                'category' => 'Wellness',
                'title' => 'Energy Healing',
                'subtitle' => 'Reiki, sound bath, and chakra alignment.',
                'description' => 'Private sessions with our resident Balinese healer to release tension and restore clarity.',
                'event' => 'view_page',
                'cta_label' => 'Book Your Stay',
            ],
            'wellness/balinese-purification' => [
                'category' => 'Wellness',
                'title' => 'Balinese Purification (Melukat)',
                'subtitle' => 'Sacred water cleansing ritual for renewal.',
                'description' => 'Experience a traditional Melukat ceremony guided by a local priest at a sacred spring.',
                'event' => 'view_page',
                'cta_label' => 'Reserve Experience',
            ],

            // Experiences Categories (4)
            'experiences/celebrations' => [
                'category' => 'Experiences',
                'title' => 'Celebrations',
                'subtitle' => 'Intimate milestones crafted with quiet elegance.',
                'description' => 'From milestone birthdays to elopement weddings, our team curates unforgettable gatherings.',
                'event' => 'view_page',
                'cta_label' => 'Plan Your Celebration',
            ],
            'experiences/explore-bali' => [
                'category' => 'Experiences',
                'title' => 'Explore Bali',
                'subtitle' => 'Curated excursions beyond the beaten path.',
                'description' => 'Discover Bali’s culinary, adventure, and cultural treasures with our private guides.',
                'event' => 'view_page',
                'cta_label' => 'Book Your Stay',
            ],
            'experiences/complimentary-experiences' => [
                'category' => 'Experiences',
                'title' => 'Complimentary Experiences',
                'subtitle' => 'Daily cultural & wellness rituals included with every stay.',
                'description' => 'Immerse yourself in Balinese offerings, jamu elixirs, morning yoga, and traditional music.',
                'event' => 'view_page',
                'cta_label' => 'Reserve Your Suite',
            ],
            'experiences/curate-your-stay' => [
                'category' => 'Experiences',
                'title' => 'Curate Your Stay',
                'subtitle' => 'Bespoke itineraries tailored to your rhythm.',
                'description' => 'Let our concierge design a seamless blend of rest, culture, and culinary discovery.',
                'event' => 'view_page',
                'cta_label' => 'Book Direct',
            ],

            // Experiences Sub-Pages: Celebrations (3)
            'experiences/celebrations/birthday-party' => [
                'category' => 'Celebrations',
                'title' => 'Birthday Party',
                'subtitle' => 'Celebrate another year surrounded by nature and loved ones.',
                'description' => 'Bespoke floral styling, private chef tasting menu, and acoustic Balinese music.',
                'event' => 'view_page',
                'cta_label' => 'Book Celebration Stay',
            ],
            'experiences/celebrations/gender-reveal-party' => [
                'category' => 'Celebrations',
                'title' => 'Gender Reveal Party',
                'subtitle' => 'An intimate, joyful gathering in a private garden pavilion.',
                'description' => 'Thoughtfully styled moments with organic refreshments and dedicated photography.',
                'event' => 'view_page',
                'cta_label' => 'Inquire Now',
            ],
            'experiences/celebrations/elopement-wedding' => [
                'category' => 'Celebrations',
                'title' => 'Elopement Wedding',
                'subtitle' => 'Sacred vows exchanged above the Ubud valley.',
                'description' => 'An intimate ceremony for two with Balinese blessing, floral arch, and private celebratory dinner.',
                'event' => 'view_page',
                'cta_label' => 'Plan Your Elopement',
            ],

            // Experiences Sub-Pages: Explore Bali (3)
            'experiences/explore-bali/culinary' => [
                'category' => 'Explore Bali',
                'title' => 'Culinary Journey',
                'subtitle' => 'Market visits, spice gardens, and Balinese cooking classes.',
                'description' => 'Learn the secrets of Base Genep from our executive chef.',
                'event' => 'view_page',
                'cta_label' => 'Book Your Stay',
            ],
            'experiences/explore-bali/adventure' => [
                'category' => 'Explore Bali',
                'title' => 'Island Adventure',
                'subtitle' => 'Sunrise volcano treks, cycling, and hidden waterfalls.',
                'description' => 'Private guided adventures tailored to your pace.',
                'event' => 'view_page',
                'cta_label' => 'Book Your Stay',
            ],
            'experiences/explore-bali/destination-bucket-list' => [
                'category' => 'Explore Bali',
                'title' => 'Destination Bucket List',
                'subtitle' => 'Iconic temples, UNESCO rice terraces, and coastal cliffs.',
                'description' => 'Our concierge’s curated list of Bali’s most inspiring landmarks.',
                'event' => 'view_page',
                'cta_label' => 'Book Your Stay',
            ],

            // Experiences Sub-Pages: Complimentary (7)
            'experiences/complimentary/sacred-offering-ritual' => [
                'category' => 'Complimentary',
                'title' => 'Sacred Offering Ritual',
                'subtitle' => 'Craft traditional Canang Sari with our resort team.',
                'description' => 'A meditative morning ritual of gratitude and Balinese artistry.',
                'event' => 'view_page',
                'cta_label' => 'Book Your Stay',
            ],
            'experiences/complimentary/healing-jamu-elixir' => [
                'category' => 'Complimentary',
                'title' => 'Healing Jamu Elixir',
                'subtitle' => 'Traditional Indonesian herbal tonics.',
                'description' => 'Discover turmeric, ginger, and tamarind elixirs prepared fresh each afternoon.',
                'event' => 'view_page',
                'cta_label' => 'Book Your Stay',
            ],
            'experiences/complimentary/balinese-mixology' => [
                'category' => 'Complimentary',
                'title' => 'Balinese Mixology',
                'subtitle' => 'Botanical infusions and island-inspired aperitifs.',
                'description' => 'An interactive sunset session with our head bartender.',
                'event' => 'view_page',
                'cta_label' => 'Book Your Stay',
            ],
            'experiences/complimentary/balinese-herbal-scrub' => [
                'category' => 'Complimentary',
                'title' => 'Balinese Herbal Scrub',
                'subtitle' => 'Make your own Boreh spice scrub.',
                'description' => 'Learn traditional warming body scrub recipes using clove, nutmeg, and sandalwood.',
                'event' => 'view_page',
                'cta_label' => 'Book Your Stay',
            ],
            'experiences/complimentary/morning-serenity-yoga' => [
                'category' => 'Complimentary',
                'title' => 'Morning Serenity Yoga',
                'subtitle' => 'Gentle sunrise practice in the open-air pavilion.',
                'description' => 'Complimentary for all in-house guests every morning.',
                'event' => 'view_page',
                'cta_label' => 'Book Your Stay',
            ],
            'experiences/complimentary/balinese-dance' => [
                'category' => 'Complimentary',
                'title' => 'Balinese Dance',
                'subtitle' => 'Graceful classical performances at dusk.',
                'description' => 'Witness the storytelling of Legong and Baris by local village performers.',
                'event' => 'view_page',
                'cta_label' => 'Book Your Stay',
            ],
            'experiences/complimentary/balinese-flute' => [
                'category' => 'Complimentary',
                'title' => 'Balinese Flute (Suling)',
                'subtitle' => 'Soothing bamboo melodies echoing through the valley.',
                'description' => 'Live acoustic Suling performances during afternoon tea and sunset.',
                'event' => 'view_page',
                'cta_label' => 'Book Your Stay',
            ],

            // Footer Dedicated Pages (4)
            'getting-here' => [
                'category' => 'Guest Information',
                'title' => 'Getting Here',
                'subtitle' => 'Private transfers from Ngurah Rai International Airport (DPS) to Ubud.',
                'description' => 'Located approximately 75 minutes from Bali’s international airport. Private chauffeur transfers are available upon request.',
                'event' => 'view_page',
                'cta_label' => 'Book Direct',
            ],
            'contact-us' => [
                'category' => 'Guest Information',
                'title' => 'Contact Us',
                'subtitle' => 'Our concierge and reservations team are at your service.',
                'description' => 'Reach us via email at concierge@vijeboutiqueresort.com or WhatsApp for bespoke inquiries.',
                'event' => 'view_page',
                'cta_label' => 'Book Direct',
            ],
            'price-match-promise' => [
                'category' => 'Guest Information',
                'title' => 'Price Match Promise',
                'subtitle' => 'Best Rate Guarantee when you book directly with Vije.',
                'description' => 'Booking directly through our Alaric reservation engine guarantees the lowest available rate and exclusive direct-booking privileges.',
                'event' => 'view_page',
                'cta_label' => 'Book Direct Now',
            ],
            'careers' => [
                'category' => 'Guest Information',
                'title' => 'Careers',
                'subtitle' => 'Join our dedicated hospitality team in Ubud, Bali.',
                'description' => 'We welcome passionate individuals who share our commitment to quiet luxury and heartfelt Balinese hospitality.',
                'event' => 'view_page',
                'cta_label' => 'Explore Resort',
            ],
        ];
    }
}

