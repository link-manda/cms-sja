<?php

namespace App\Support;

class MapTiles
{
    /**
     * CARTO retired anonymous raster tiles in September 2026. With a free
     * CARTO key we keep the muted Positron/Dark Matter look; without one we
     * fall back to the keyless OpenStreetMap standard tile server.
     */
    public static function usesCarto(): bool
    {
        return filled(config('services.carto.key'));
    }

    public static function provider(): string
    {
        return self::usesCarto() ? 'carto' : 'osm';
    }

    public static function rasterUrl(bool $dark = false): string
    {
        if (self::usesCarto()) {
            $style = $dark ? 'dark_all' : 'light_all';

            return 'https://{s}.basemaps.cartocdn.com/'.$style.'/{z}/{x}/{y}{r}.png?key='.rawurlencode((string) config('services.carto.key'));
        }

        return 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
    }

    public static function attribution(): string
    {
        if (self::usesCarto()) {
            return '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>';
        }

        return '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors';
    }

    public static function maxZoom(): int
    {
        return self::usesCarto() ? 20 : 19;
    }
}
