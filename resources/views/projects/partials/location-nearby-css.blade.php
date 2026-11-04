{{-- Leaflet assets for the admin project location picker. --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha384-sHL9NAb7lN7rfvG5lfHpm643Xkcjzp4jFvuavGOndn6pjVqS6ny56CAt3nsEVT4H" crossorigin="">

<style>
    [x-cloak] {
        display: none !important;
    }

    #project-location-picker {
        position: relative;
        z-index: 0;
        isolation: isolate;
    }

    #project-location-picker.leaflet-container {
        font-family: inherit;
    }

    #project-location-picker.sja-map-osm .leaflet-tile-pane {
        filter: grayscale(0.3) saturate(0.75) contrast(0.95) brightness(1.02);
    }

    #project-location-picker .leaflet-control-attribution {
        font-size: 9px;
    }
</style>
