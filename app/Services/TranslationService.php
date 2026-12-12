<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Stichoza\GoogleTranslate\GoogleTranslate;

class TranslationService
{
    public static function getDictionary(string $locale): array
    {
        $path = lang_path("{$locale}.json");
        if (file_exists($path)) {
            return json_decode(file_get_contents($path), true) ?? [];
        }

        return [];
    }

    public static function translateText(?string $text, string $locale): ?string
    {
        if (!$text || $locale === 'en') {
            return $text;
        }

        $dict = self::getDictionary($locale);
        if (isset($dict[$text])) {
            return $dict[$text];
        }

        $cacheKey = 'tr_' . $locale . '_' . md5($text);

        return Cache::rememberForever($cacheKey, function () use ($text, $locale) {
            try {
                $tr = new GoogleTranslate($locale, 'en');
                return $tr->translate($text) ?: $text;
            } catch (\Throwable) {
                return $text;
            }
        });
    }
}
