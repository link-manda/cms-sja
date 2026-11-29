<?php

use App\Models\Category;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

if (! function_exists('setting')) {
    /**
     * Get a setting value by key.
     *
     * @param  mixed  $default
     * @return mixed
     */
    function setting(string $key, $default = null)
    {
        $settings = Cache::rememberForever('global_settings', function () {
            return Setting::all()->pluck('value', 'key')->toArray();
        });

        return $settings[$key] ?? $default;
    }
}

if (! function_exists('format_wa_number')) {
    /**
     * Format a phone number for WhatsApp link (e.g., 6281234567890).
     */
    function format_wa_number(?string $number): string
    {
        if (empty($number)) {
            return '';
        }

        // Remove all non-numeric characters
        $number = preg_replace('/[^0-9]/', '', $number);

        // If it starts with 0, replace with 62
        if (str_starts_with($number, '0')) {
            $number = '62'.substr($number, 1);
        }

        return $number;
    }
}

if (! function_exists('locale_config')) {
    /**
     * Get the configuration for a supported locale.
     *
     * @return array<string, string>
     */
    function locale_config(?string $locale = null): array
    {
        $locale ??= app()->getLocale();

        return config('locales.supported.'.$locale, config('locales.supported.en', []));
    }
}

if (! function_exists('locale_base_route_name')) {
    /**
     * Strip a locale prefix from a route name.
     */
    function locale_base_route_name(string $name): string
    {
        foreach (array_keys(config('locales.supported')) as $locale) {
            if ($locale !== 'en' && str_starts_with($name, $locale.'.')) {
                return substr($name, strlen($locale) + 1);
            }
        }

        return $name;
    }
}

if (! function_exists('localized_route')) {
    /**
     * Generate the route for a public locale.
     */
    function localized_route(string $name, $parameters = [], bool $absolute = true, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $target = $locale === 'en' ? $name : $locale.'.'.$name;

        if (! Route::has($target)) {
            $target = $name;
        }

        return route($target, $parameters, $absolute);
    }
}

if (! function_exists('localized_home_url')) {
    function localized_home_url(?string $locale = null): string
    {
        return localized_route('home', [], true, $locale);
    }
}

if (! function_exists('locale_route')) {
    /**
     * Switch the current public page to another locale.
     */
    function locale_route(string $locale, ?string $name = null, array $parameters = []): string
    {
        $current = $name ?? request()->route()?->getName();

        if (! $current) {
            return localized_home_url($locale);
        }

        $base = locale_base_route_name($current);
        $target = $locale === 'en' ? $base : $locale.'.'.$base;

        if (! Route::has($target)) {
            return localized_home_url($locale);
        }

        $url = route($target, $parameters ?: request()->route()->parameters());
        $query = request()->getQueryString();

        return $query ? $url.'?'.$query : $url;
    }
}

if (! function_exists('locale_alternates')) {
    /**
     * Return the reciprocal hreflang URLs for the current page.
     *
     * @param  array<int, string>|null  $locales
     * @return array<string, string>
     */
    function locale_alternates(?array $locales = null): array
    {
        $current = request()->route()?->getName();

        if (! $current) {
            return [];
        }

        $base = locale_base_route_name($current);

        if (! Route::has($base)) {
            return [];
        }

        $locales ??= array_keys(config('locales.supported'));
        $parameters = request()->route()->parameters();
        $alternates = [];

        foreach ($locales as $locale) {
            $target = $locale === 'en' ? $base : $locale.'.'.$base;

            if (Route::has($target)) {
                $alternates[$locale] = route($target, $parameters);
            }
        }

        if (isset($alternates['en'])) {
            $alternates['x-default'] = $alternates['en'];
        }

        return $alternates;
    }
}

if (! function_exists('public_route_is')) {
    /**
     * Match a public route name regardless of its locale prefix.
     */
    function public_route_is(string $pattern): bool
    {
        $name = request()->route()?->getName();

        return $name !== null && Str::is($pattern, locale_base_route_name($name));
    }
}

if (! function_exists('category_label')) {
    function category_label(?Category $category): string
    {
        if (! $category) {
            return __('public.categories.unknown');
        }

        $key = 'public.categories.'.$category->slug;
        $label = __($key);

        return $label === $key ? $category->name : $label;
    }
}

if (! function_exists('status_label')) {
    function status_label(?string $status): string
    {
        if (! $status) {
            return '';
        }

        $key = 'public.status.'.strtolower($status);
        $label = __($key);

        return $label === $key ? $status : $label;
    }
}

if (! function_exists('nearby_category_label')) {
    function nearby_category_label(?string $category): string
    {
        if (! $category) {
            return __('public.nearby.other');
        }

        $key = 'public.nearby.'.$category;
        $label = __($key);

        return $label === $key ? (config("nearby.categories.{$category}.label") ?? __('public.nearby.other')) : $label;
    }
}

if (! function_exists('client_label')) {
    function client_label(?string $client): string
    {
        if (! $client) {
            return '';
        }

        $key = 'public.clients.'.strtolower(str_replace(' ', '_', $client));
        $label = __($key);

        return $label === $key ? $client : $label;
    }
}

if (! function_exists('team_label')) {
    function team_label(?string $team): string
    {
        if (! $team) {
            return '';
        }

        $key = 'public.teams.'.strtolower(str_replace([' ', '-'], '_', $team));
        $label = __($key);

        return $label === $key ? $team : $label;
    }
}
