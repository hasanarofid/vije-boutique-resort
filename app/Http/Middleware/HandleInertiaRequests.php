<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $locale = app()->getLocale();
        $langPath = lang_path("{$locale}.json");
        $translations = file_exists($langPath) ? (json_decode(file_get_contents($langPath), true) ?? []) : [];

        $languages = [];
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('languages')) {
                $languages = \App\Models\Language::where('is_active', true)
                    ->orderBy('sort_order')
                    ->get(['code', 'name', 'native_name', 'is_default']);
            }
        } catch (\Throwable) {
            $languages = [];
        }

        $navigationMenus = [];
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('navigation_menus')) {
                $navigationMenus = \App\Models\NavigationMenu::whereNull('parent_id')
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->with(['children' => function ($q) {
                        $q->where('is_active', true)->orderBy('sort_order')->orderBy('id');
                    }])
                    ->get()
                    ->map(function ($menu) use ($locale) {
                        return [
                            'id' => $menu->id,
                            'title' => $locale === 'en'
                                ? $menu->title
                                : \App\Services\TranslationService::translateText($menu->title, $locale),
                            'children' => $menu->children->map(function ($child) use ($locale) {
                                return [
                                    'id' => $child->id,
                                    'title' => $locale === 'en'
                                        ? $child->title
                                        : \App\Services\TranslationService::translateText($child->title, $locale),
                                    'url' => '/' . $locale . '/' . ltrim((string) $child->url, '/'),
                                ];
                            })->values(),
                        ];
                    })->values();
            }
        } catch (\Throwable) {
            $navigationMenus = [];
        }

        return [
            ...parent::share($request),
            'locale' => $locale,
            'languages' => $languages,
            'translations' => $translations,
            'navigationMenus' => $navigationMenus,
            'optimizedUploads' => fn () => is_file(storage_path('app/images-webp.json'))
                ? json_decode(file_get_contents(storage_path('app/images-webp.json')), true, flags: JSON_THROW_ON_ERROR)
                : [],
            'auth' => [
                'user' => $request->user(),
            ],
            'flash' => [
                'success'    => fn () => $request->session()->get('success'),
                'error'      => fn () => $request->session()->get('error'),
                'snap_token' => fn () => $request->session()->get('snap_token'),
            ],
            'alaric' => [
                'booking_url' => \App\Models\Setting::getValue('alaric_booking_url', config('services.alaric.booking_url')),
                'modify_url'  => \App\Models\Setting::getValue('alaric_modify_url', config('services.alaric.modify_url')),
                'property_id' => config('services.alaric.property_id', 'VBRH'),
            ],
            'footer' => [
                'newsletter_title' => \App\Models\Setting::getValue('footer_newsletter_title', 'Receive quiet stories and seasonal privileges.'),
                'instagram' => \App\Models\Setting::getValue('footer_instagram', 'https://www.instagram.com/vijeboutiqueresort/'),
                'facebook' => \App\Models\Setting::getValue('footer_facebook', 'https://www.facebook.com/vijeboutiqueresort/'),
                'youtube' => \App\Models\Setting::getValue('footer_youtube', ''),
                'whatsapp' => \App\Models\Setting::getValue('footer_whatsapp', 'https://wa.me/6281138117814'),
            ],
        ];
    }
}
