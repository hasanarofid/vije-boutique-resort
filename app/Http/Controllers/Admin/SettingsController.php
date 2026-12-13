<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    /**
     * Keys managed by Super Admin in System, SEO & GEO Settings.
     *
     * @var array<string, string>
     */
    private const SETTING_KEYS = [
        // SEO & GEO
        'seo_meta_title' => 'text',
        'seo_meta_description' => 'textarea',
        'seo_og_image' => 'text',
        'geo_latitude' => 'text',
        'geo_longitude' => 'text',
        'geo_address' => 'text',
        'geo_phone' => 'text',
        'geo_ai_summary' => 'textarea',

        // Alaric & GTM
        'alaric_booking_url' => 'text',
        'alaric_modify_url' => 'text',
        'gtm_container_id' => 'text',

        // Meta Ads & Pixel
        'meta_pixel_id' => 'text',
        'meta_capi_token' => 'text',
        'meta_ad_account_id' => 'text',
        'ga4_measurement_id' => 'text',

        // Finance API
        'finance_api_enabled' => 'boolean',
        'finance_api_base_url' => 'text',
        'finance_api_auth_type' => 'text',
        'finance_api_token' => 'text',

        // Footer & Social Media
        'footer_newsletter_title' => 'text',
        'footer_instagram' => 'text',
        'footer_facebook' => 'text',
        'footer_youtube' => 'text',
        'footer_whatsapp' => 'text',
    ];

    public function index(): Response
    {
        $settings = [
            'seo_meta_title' => Setting::getValue('seo_meta_title', 'Vije Boutique Resort — Quiet Luxury Sanctuary in Ubud, Bali'),
            'seo_meta_description' => Setting::getValue('seo_meta_description', 'An intimate boutique resort in Ubud, Bali offering private pool villas, holistic wellness, and timeless Balinese hospitality.'),
            'seo_og_image' => Setting::getValue('seo_og_image', ''),
            'geo_latitude' => Setting::getValue('geo_latitude', '-8.5069'),
            'geo_longitude' => Setting::getValue('geo_longitude', '115.2625'),
            'geo_address' => Setting::getValue('geo_address', 'Ubud, Gianyar, Bali 80571, Indonesia'),
            'geo_phone' => Setting::getValue('geo_phone', '+62 361 000 000'),
            'geo_ai_summary' => Setting::getValue('geo_ai_summary', 'Vije Boutique Resort is a 5-star quiet luxury sanctuary in Ubud, Bali featuring 6 suite & pool villa categories, farm-to-table dining, and Balinese wellness rituals.'),

            'alaric_booking_url' => Setting::getValue('alaric_booking_url', config('services.alaric.booking_url')),
            'alaric_modify_url' => Setting::getValue('alaric_modify_url', config('services.alaric.modify_url')),
            'gtm_container_id' => Setting::getValue('gtm_container_id', config('services.gtm.container_id')),

            'meta_pixel_id' => Setting::getValue('meta_pixel_id', ''),
            'meta_capi_token' => Setting::getValue('meta_capi_token', ''),
            'meta_ad_account_id' => Setting::getValue('meta_ad_account_id', ''),
            'ga4_measurement_id' => Setting::getValue('ga4_measurement_id', ''),

            'finance_api_enabled' => Setting::getValue('finance_api_enabled', config('services.finance_api.enabled') ? '1' : '0'),
            'finance_api_base_url' => Setting::getValue('finance_api_base_url', config('services.finance_api.base_url')),
            'finance_api_auth_type' => Setting::getValue('finance_api_auth_type', config('services.finance_api.auth_type', 'bearer')),
            'finance_api_token' => Setting::getValue('finance_api_token', ''),

            'footer_newsletter_title' => Setting::getValue('footer_newsletter_title', 'Receive quiet stories and seasonal privileges.'),
            'footer_instagram' => Setting::getValue('footer_instagram', 'https://www.instagram.com/vijeboutiqueresort/'),
            'footer_facebook' => Setting::getValue('footer_facebook', 'https://www.facebook.com/vijeboutiqueresort/'),
            'footer_youtube' => Setting::getValue('footer_youtube', ''),
            'footer_whatsapp' => Setting::getValue('footer_whatsapp', 'https://wa.me/6281138117814'),
        ];

        return Inertia::render('Admin/Settings/Index', [
            'settings' => $settings,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'seo_meta_title' => ['nullable', 'string', 'max:255'],
            'seo_meta_description' => ['nullable', 'string', 'max:500'],
            'seo_og_image' => ['nullable', 'string', 'max:500'],
            'seo_og_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:4096'],
            'geo_latitude' => ['nullable', 'string', 'max:50'],
            'geo_longitude' => ['nullable', 'string', 'max:50'],
            'geo_address' => ['nullable', 'string', 'max:255'],
            'geo_phone' => ['nullable', 'string', 'max:50'],
            'geo_ai_summary' => ['nullable', 'string', 'max:1000'],
            'alaric_booking_url' => ['nullable', 'url', 'max:500'],
            'alaric_modify_url' => ['nullable', 'url', 'max:500'],
            'gtm_container_id' => ['nullable', 'string', 'max:50'],
            'meta_pixel_id' => ['nullable', 'string', 'max:100'],
            'meta_capi_token' => ['nullable', 'string', 'max:500'],
            'meta_ad_account_id' => ['nullable', 'string', 'max:100'],
            'ga4_measurement_id' => ['nullable', 'string', 'max:50'],
            'finance_api_enabled' => ['nullable', 'in:0,1'],
            'finance_api_base_url' => ['nullable', 'string', 'max:500'],
            'finance_api_auth_type' => ['nullable', 'in:bearer,api_key,basic'],
            'finance_api_token' => ['nullable', 'string', 'max:500'],
            'footer_newsletter_title' => ['nullable', 'string', 'max:255'],
            'footer_instagram' => ['nullable', 'string', 'max:255'],
            'footer_facebook' => ['nullable', 'string', 'max:255'],
            'footer_youtube' => ['nullable', 'string', 'max:255'],
            'footer_whatsapp' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->hasFile('seo_og_image_file')) {
            $oldImage = Setting::getValue('seo_og_image');
            if ($oldImage && str_starts_with($oldImage, '/storage/seo/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $oldImage));
            }
            $path = $request->file('seo_og_image_file')->store('seo', 'public');
            $validated['seo_og_image'] = '/storage/' . $path;
        }

        foreach (self::SETTING_KEYS as $key => $type) {
            if (array_key_exists($key, $validated)) {
                Setting::setValue($key, (string) ($validated[$key] ?? ''), $type);
            }
        }

        return redirect()->back()->with('success', 'Konfigurasi SEO, GEO & Sistem berhasil disimpan.');
    }
}

