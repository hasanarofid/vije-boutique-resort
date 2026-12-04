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
        return [
            ...parent::share($request),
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
            ],
            'footer' => [
                'newsletter_title' => \App\Models\Setting::getValue('footer_newsletter_title', 'Receive quiet stories and seasonal privileges.'),
                'instagram' => \App\Models\Setting::getValue('footer_instagram', 'https://instagram.com/vijeboutiqueresort'),
                'facebook' => \App\Models\Setting::getValue('footer_facebook', ''),
                'youtube' => \App\Models\Setting::getValue('footer_youtube', ''),
                'whatsapp' => \App\Models\Setting::getValue('footer_whatsapp', 'https://wa.me/628814959247'),
            ],
        ];
    }
}
