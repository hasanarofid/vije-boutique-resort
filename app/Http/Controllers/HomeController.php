<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Room;
use App\Models\Setting;
use App\Services\TranslationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    /**
     * Display Vije Boutique Resort Public Landing Page with active rooms & booking engine.
     */
    public function index()
    {
        $locale = app()->getLocale();
        $settings = [
            'site_name' => 'Vije Boutique Resort',
            'site_description' => 'Quiet Luxury Boutique Resort in Bali with Exclusive Suites, Private Pool Villas, and Direct Booking Engine',
            'whatsapp_number' => '628814959247',
        ];

        $rooms = Room::where('is_available', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get([
                'id',
                'name',
                'slug',
                'room_code',
                'category',
                'badge',
                'description',
                'size_sqm',
                'capacity',
                'bed_type',
                'price_per_night',
                'amenities',
                'image_url',
                'gallery',
            ]);

        if ($locale !== 'en') {
            $rooms->transform(function ($room) use ($locale) {
                $room->description = TranslationService::translateText($room->description, $locale);
                return $room;
            });
        }

        $homePage = Page::where('slug', 'home')->first();
        $sections = $homePage
            ? $homePage->sections()->orderBy('order')->get()->keyBy('key')
            : collect();

        if ($offers = $sections->get('exclusive_offers')) {
            if (!$offers->is_active) {
                $sections->forget('exclusive_offers');
            } else {
                $content = $offers->content;
                $content['items'] = collect($content['items'] ?? [])->whereStrict('is_active', true)->values()->all();
                $offers->content = $content;
            }
        }

        return Inertia::render('Welcome', [
            'settings' => $settings,
            'rooms' => $rooms->sortBy(fn (Room $room) => $room->featuredPosition() ?? PHP_INT_MAX)->values()
                ->map(fn (Room $room) => [...$room->toArray(), 'gallery' => $room->photos(), 'path' => $room->editorialPath()]),
            'sections' => $sections,
            'navigation' => [],
        ]);
    }
}
