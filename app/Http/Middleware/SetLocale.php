<?php

namespace App\Http\Middleware;

use App\Models\Language;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale') ?: $request->segment(1);

        if ($locale && $this->isSupported($locale)) {
            $request->session()->put('locale', $locale);
        } elseif ($request->session()->has('locale') && $this->isSupported($request->session()->get('locale'))) {
            $locale = $request->session()->get('locale');
        } else {
            $locale = $this->getDefaultLocale();
        }

        App::setLocale($locale);

        return $next($request);
    }

    protected function isSupported(?string $code): bool
    {
        if (!$code) {
            return false;
        }

        try {
            if (Schema::hasTable('languages')) {
                return Language::where('code', $code)->where('is_active', true)->exists();
            }
        } catch (\Throwable) {
            // Fallback if migrations haven't run yet
        }

        return in_array($code, ['en', 'fr', 'zh'], true);
    }

    protected function getDefaultLocale(): string
    {
        try {
            if (Schema::hasTable('languages')) {
                $default = Language::where('is_default', true)->where('is_active', true)->value('code');
                if ($default) {
                    return $default;
                }
            }
        } catch (\Throwable) {
            // Fallback
        }

        return 'en';
    }
}
