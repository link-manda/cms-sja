{{-- Leaflet + map picker for the admin project location section. --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha384-cxOPjt7s7Iz04uaHJceBmS+qpjv2JkIHNVcuOrM+YHwZOmJGBXI00mdUXEq65HTH" crossorigin="" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mapElement = document.getElementById('project-location-picker');
        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');
        const clearButton = document.getElementById('clear-location-pin');

        if (!mapElement || !latitudeInput || !longitudeInput) {
            return;
        }

        if (typeof L === 'undefined') {
            mapElement.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;padding:1rem;text-align:center;color:#8E9EAB;font-size:12px;">Interactive map is unavailable. Enter coordinates manually above.</div>';
            return;
        }

        const defaultCenter = [-2.5489, 118.0149];
        const initialLatitude = Number.parseFloat(latitudeInput.value);
        const initialLongitude = Number.parseFloat(longitudeInput.value);
        const hasInitialPoint = Number.isFinite(initialLatitude) && Number.isFinite(initialLongitude);

        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        const tileUrl = isDark
            ? (mapElement.dataset.tileUrlDark || 'https://tile.openstreetmap.org/{z}/{x}/{y}.png')
            : (mapElement.dataset.tileUrlLight || 'https://tile.openstreetmap.org/{z}/{x}/{y}.png');
        const tileAttribution = mapElement.dataset.tileAttribution || '&copy; OpenStreetMap contributors';
        const tileMaxZoom = Number.parseInt(mapElement.dataset.tileMaxZoom, 10) || 19;

        const map = L.map(mapElement, {
            scrollWheelZoom: false,
            zoomControl: true,
        }).setView(hasInitialPoint ? [initialLatitude, initialLongitude] : defaultCenter, hasInitialPoint ? 15 : 5);

        L.tileLayer(tileUrl, {
            attribution: tileAttribution,
            subdomains: 'abcd',
            maxZoom: tileMaxZoom,
        }).addTo(map);

        let marker = null;

        function updateMarker(latitude, longitude, moveMap) {
            if (!marker) {
                marker = L.marker([latitude, longitude], { draggable: true }).addTo(map);

                marker.on('dragend', function () {
                    const position = marker.getLatLng();
                    latitudeInput.value = position.lat.toFixed(7);
                    longitudeInput.value = position.lng.toFixed(7);
                });
            } else {
                marker.setLatLng([latitude, longitude]);
            }

            if (moveMap) {
                map.panTo([latitude, longitude]);
            }
        }

        function setPoint(latitude, longitude) {
            latitudeInput.value = latitude.toFixed(7);
            longitudeInput.value = longitude.toFixed(7);
            updateMarker(latitude, longitude, false);
        }

        function syncFromInputs() {
            const latitude = Number.parseFloat(latitudeInput.value);
            const longitude = Number.parseFloat(longitudeInput.value);

            if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) {
                return;
            }

            if (latitude < -90 || latitude > 90 || longitude < -180 || longitude > 180) {
                return;
            }

            updateMarker(latitude, longitude, true);
        }

        if (hasInitialPoint) {
            updateMarker(initialLatitude, initialLongitude, false);
        }

        map.on('click', function (event) {
            setPoint(event.latlng.lat, event.latlng.lng);
        });

        latitudeInput.addEventListener('input', syncFromInputs);
        longitudeInput.addEventListener('input', syncFromInputs);

        if (clearButton) {
            clearButton.addEventListener('click', function () {
                latitudeInput.value = '';
                longitudeInput.value = '';

                if (marker) {
                    map.removeLayer(marker);
                    marker = null;
                }

                map.setView(defaultCenter, 5);
            });
        }

        // Leaflet needs a valid container size; the admin form may have just
        // finished rendering its layout when this script runs.
        window.setTimeout(function () {
            map.invalidateSize();
        }, 200);
    });
</script>
