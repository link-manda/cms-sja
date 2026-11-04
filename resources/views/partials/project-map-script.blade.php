{{-- Leaflet + single project pin. Loaded only on the project detail page. --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha384-cxOPjt7s7Iz04uaHJceBmS+qpjv2JkIHNVcuOrM+YHwZOmJGBXI00mdUXEq65HTH" crossorigin=""></script>
<script>
    (function () {
        var mapElement = document.getElementById('project-location-map');

        if (!mapElement) {
            return;
        }

        if (typeof L === 'undefined') {
            mapElement.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;padding:1rem;text-align:center;color:#5C6B7A;font-size:12px;">Interactive map is unavailable. Use the Visit Location button below.</div>';
            return;
        }

        var latitude = Number.parseFloat(mapElement.dataset.latitude);
        var longitude = Number.parseFloat(mapElement.dataset.longitude);

        if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) {
            return;
        }

        function initMap() {
            var map = L.map(mapElement, {
                scrollWheelZoom: false,
                zoomControl: false,
                attributionControl: true,
            }).setView([latitude, longitude], 15);

            // Keep the top-left free for the location badge.
            L.control.zoom({ position: 'topright' }).addTo(map);

            var tileUrl = mapElement.dataset.tileUrl || 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
            var tileAttribution = mapElement.dataset.tileAttribution || '&copy; OpenStreetMap contributors';
            var tileMaxZoom = Number.parseInt(mapElement.dataset.tileMaxZoom, 10) || 19;

            L.tileLayer(tileUrl, {
                attribution: tileAttribution,
                subdomains: 'abcd',
                maxZoom: tileMaxZoom,
            }).addTo(map);

            var icon = L.divIcon({
                className: 'sja-map-marker',
                html: '<div class="sja-map-pin" aria-hidden="true">' +
                    '<svg viewBox="0 0 34 44" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                    '<path d="M17 43C17 43 32 27.5 32 15.5C32 6.94 25.28 0 17 0C8.72 0 2 6.94 2 15.5C2 27.5 17 43 17 43Z" fill="#D9531E"/>' +
                    '<circle cx="17" cy="15.5" r="6" fill="#FAF9F6"/>' +
                    '</svg></div>',
                iconSize: [34, 44],
                iconAnchor: [17, 44],
                popupAnchor: [0, -40],
            });

            var marker = L.marker([latitude, longitude], {
                icon: icon,
                keyboard: true,
                title: mapElement.dataset.title || 'Project location',
            }).addTo(map);

            var popup = document.createElement('div');
            var popupTitle = document.createElement('span');
            popupTitle.className = 'sja-map-popup-title';
            popupTitle.textContent = mapElement.dataset.title || 'Project location';
            var popupLocation = document.createElement('span');
            popupLocation.className = 'sja-map-popup-location';
            popupLocation.textContent = mapElement.dataset.location || 'Indonesia';
            popup.appendChild(popupTitle);
            popup.appendChild(popupLocation);
            marker.bindPopup(popup);

            // Keep page scrolling predictable, but allow zoom once the map is
            // explicitly focused by keyboard or pointer users.
            map.on('focus', function () {
                map.scrollWheelZoom.enable();
            });
            map.on('blur', function () {
                map.scrollWheelZoom.disable();
            });

            window.setTimeout(function () {
                map.invalidateSize();
            }, 200);
        }

        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                if (entries.some(function (entry) { return entry.isIntersecting; })) {
                    observer.disconnect();
                    initMap();
                }
            }, { rootMargin: '200px' });

            observer.observe(mapElement);
        } else {
            initMap();
        }
    })();
</script>
