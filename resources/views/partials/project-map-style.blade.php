{{-- Leaflet base styles + brand-specific map styling. --}}
<link rel="stylesheet" href="{{ asset('assets/maps/leaflet/leaflet.css') }}" media="print" onload="this.media='all'">
<noscript><link rel="stylesheet" href="{{ asset('assets/maps/leaflet/leaflet.css') }}"></noscript>

<style>
    #project-location-map {
        background: #F4F2ED;
    }

    #project-location-map.leaflet-container {
        font-family: inherit;
        font-size: 12px;
    }

    /* OSM's standard tiles are more saturated than CARTO Positron. Mute them
       slightly when no CARTO key is configured. */
    #project-location-map.sja-map-osm .leaflet-tile-pane {
        filter: grayscale(0.35) saturate(0.72) contrast(0.94) brightness(1.02);
    }

    .sja-map-marker {
        background: transparent;
        border: 0;
    }

    .sja-map-pin {
        position: relative;
        width: 34px;
        height: 44px;
        filter: drop-shadow(0 8px 10px rgba(17, 22, 27, 0.28));
    }

    .sja-map-pin svg {
        display: block;
        width: 34px;
        height: 44px;
    }

    .sja-map-pin::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: -3px;
        width: 20px;
        height: 7px;
        background: rgba(17, 22, 27, 0.2);
        border-radius: 9999px;
        transform: translateX(-50%);
        filter: blur(2px);
    }

    #project-location-map .leaflet-control-attribution {
        font-size: 9px;
        background: rgba(255, 255, 255, 0.82);
        backdrop-filter: blur(6px);
    }

    #project-location-map .leaflet-control-attribution a {
        color: #5C6B7A;
    }

    #project-location-map .leaflet-bar {
        border: 1px solid rgba(17, 22, 27, 0.08);
        box-shadow: 0 8px 20px -8px rgba(17, 22, 27, 0.25);
        overflow: hidden;
        border-radius: 10px;
    }

    #project-location-map .leaflet-bar a {
        color: #11161B;
        border-bottom-color: rgba(17, 22, 27, 0.06);
    }

    #project-location-map .leaflet-control-zoom a:hover {
        background: #FAF9F6;
        color: #D9531E;
    }

    #project-location-map .leaflet-popup-content-wrapper {
        border-radius: 14px;
        box-shadow: 0 16px 36px -14px rgba(17, 22, 27, 0.35);
    }

    #project-location-map .leaflet-popup-content {
        margin: 12px 16px;
        line-height: 1.45;
    }

    #project-location-map .sja-map-popup-title {
        display: block;
        color: #11161B;
        font-weight: 700;
        font-size: 12px;
    }

    #project-location-map .sja-map-popup-location {
        display: block;
        margin-top: 2px;
        color: #5C6B7A;
        font-size: 10px;
        font-weight: 600;
    }
</style>
