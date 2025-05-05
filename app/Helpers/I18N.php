<?php

namespace App\Helpers;

use Illuminate\Support\Arr;

class I18N
{
    public static function trans($path, $key, $replace = [], $locale = null)
    {
        static $translationsCache = [];

        $locale = $locale ?: app()->getLocale();
        $cacheKey = "{$locale}.{$path}";

        // Load translations from cache if available
        if (!isset($translationsCache[$cacheKey])) {
            $translationsCache[$cacheKey] = self::loadTranslations($locale, $path);
        }

        $translations = $translationsCache[$cacheKey];
        $translation = Arr::get($translations, $key, trans("module/{$path}.{$key}", $replace, $locale));

        return $translation;
    }

    public static function loadTranslations($locale, $path)
    {
        $translations = [];
        $segments = explode('/', $path);
        $currentPath = '';

        // Load translations from the most general to the most specific file
        foreach ($segments as $segment) {
            $currentPath = ltrim("{$currentPath}/{$segment}", '/');
            $filePath = resource_path("lang/{$locale}/module/{$currentPath}.json");

            if (file_exists($filePath)) {
                $currentTranslations = json_decode(file_get_contents($filePath), true);
                if (is_array($currentTranslations)) {
                    $translations = array_merge($translations, $currentTranslations);
                }
            }
        }

        return $translations;
    }
}
