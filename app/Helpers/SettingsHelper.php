<?php

use App\Models\Category;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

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

if (! function_exists('localized_route')) {
    /**
     * Generate the route for the active public locale.
     */
    function localized_route(string $name, $parameters = [], bool $absolute = true): string
    {
        $target = app()->getLocale() === 'id' ? 'id.'.$name : $name;

        if (! Route::has($target)) {
            $target = $name;
        }

        return route($target, $parameters, $absolute);
    }
}

if (! function_exists('localized_home_url')) {
    function localized_home_url(): string
    {
        return app()->getLocale() === 'id' ? route('id.home') : route('home');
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
            return $locale === 'id' ? route('id.home') : route('home');
        }

        $base = str_starts_with($current, 'id.') ? substr($current, 3) : $current;
        $target = $locale === 'id' ? 'id.'.$base : $base;

        if (! Route::has($target)) {
            return $locale === 'id' ? route('id.home') : route('home');
        }

        return route($target, $parameters ?: request()->route()->parameters());
    }
}

if (! function_exists('locale_alternates')) {
    /**
     * Return the reciprocal hreflang URLs for the current page.
     *
     * @return array<string, string>
     */
    function locale_alternates(): array
    {
        $current = request()->route()?->getName();

        if (! $current) {
            return [];
        }

        $base = str_starts_with($current, 'id.') ? substr($current, 3) : $current;

        if (! Route::has($base) || ! Route::has('id.'.$base)) {
            return [];
        }

        $parameters = request()->route()->parameters();

        return [
            'en' => route($base, $parameters),
            'id' => route('id.'.$base, $parameters),
            'x-default' => route($base, $parameters),
        ];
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
