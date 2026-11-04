@php
    $project = $project ?? null;
    $nearbyPlaces = old('nearby_places', $nearbyPlaces ?? []);
    if (! is_array($nearbyPlaces)) {
        $nearbyPlaces = [];
    }
    $nearbyPlaces = array_values($nearbyPlaces);
    $nearbyCategories = config('nearby.categories');
    $latitudeValue = old('latitude', $project->latitude ?? '');
    $longitudeValue = old('longitude', $project->longitude ?? '');
    $googleMapsUrlValue = old('google_maps_url', $project->google_maps_url ?? '');
@endphp

<div class="border-t border-default-200 pt-5" x-data="{
    places: @js($nearbyPlaces).map((place, index) => ({ ...place, _key: 'existing-' + index })),
    nextKey: 0,
    addPlace() {
        if (this.places.length >= 8) {
            return;
        }
        this.places.push({
            _key: 'new-' + this.nextKey++,
            category: 'other',
            name: '',
            distance_meters: '',
            travel_time_minutes: '',
        });
    },
    removePlace(index) {
        this.places.splice(index, 1);
    },
    movePlace(index, direction) {
        const target = index + direction;
        if (target < 0 || target >= this.places.length) {
            return;
        }
        const [row] = this.places.splice(index, 1);
        this.places.splice(target, 0, row);
    },
}">
    <h6 class="text-sm font-semibold text-default-800 mb-1 flex items-center gap-1.5">
        <i class="size-4" data-lucide="map-pinned"></i> Location &amp; Nearby Facilities
    </h6>
    <p class="text-xs text-default-500 mb-4">
        Set the exact map pin and curate the facilities around the project. Coordinates are optional for legacy projects.
    </p>

    <!-- Coordinates -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block font-medium text-default-900 text-sm mb-2" for="latitude">Latitude</label>
            <input class="form-input" id="latitude" name="latitude" type="number" step="any" min="-90" max="90"
                inputmode="decimal" value="{{ $latitudeValue }}" placeholder="-8.6478000">
            <x-input-error :messages="$errors->get('latitude')" class="mt-2" />
        </div>
        <div>
            <label class="block font-medium text-default-900 text-sm mb-2" for="longitude">Longitude</label>
            <input class="form-input" id="longitude" name="longitude" type="number" step="any" min="-180" max="180"
                inputmode="decimal" value="{{ $longitudeValue }}" placeholder="115.1385000">
            <x-input-error :messages="$errors->get('longitude')" class="mt-2" />
        </div>
    </div>

    <!-- Map picker -->
    <div class="mt-4">
        <div id="project-location-picker"
            class="h-64 w-full rounded-lg border border-default-200 bg-default-100 dark:bg-zinc-800 {{ \App\Support\MapTiles::usesCarto() ? '' : 'sja-map-osm' }}"
            data-tile-url-light="{{ \App\Support\MapTiles::rasterUrl(false) }}"
            data-tile-url-dark="{{ \App\Support\MapTiles::rasterUrl(true) }}"
            data-tile-attribution="{{ \App\Support\MapTiles::attribution() }}"
            data-tile-max-zoom="{{ \App\Support\MapTiles::maxZoom() }}"
            aria-label="Project location picker. Click the map to set the project pin."></div>
        <div class="mt-2 flex flex-wrap items-center justify-between gap-2">
            <p class="text-xs text-default-500 flex items-center gap-1.5">
                <i class="size-3.5" data-lucide="mouse-pointer-click"></i>
                Click the map or drag the pin to set the exact project location.
            </p>
            <button type="button" id="clear-location-pin"
                class="text-xs text-danger hover:underline cursor-pointer">
                Clear pin
            </button>
        </div>
        <p class="text-[11px] text-default-400 mt-1.5">
            Tip: open Google Maps, right-click the exact point, then copy the coordinates shown.
        </p>
    </div>

    <!-- Optional Google Maps override -->
    <div class="mt-4">
        <label class="block font-medium text-default-900 text-sm mb-2" for="google_maps_url">Google Maps URL (optional)</label>
        <input class="form-input" id="google_maps_url" name="google_maps_url" type="url"
            value="{{ $googleMapsUrlValue }}" placeholder="https://maps.app.goo.gl/...">
        <p class="text-xs text-default-500 mt-1.5">Leave empty to generate the link automatically from the coordinates.</p>
        <x-input-error :messages="$errors->get('google_maps_url')" class="mt-2" />
    </div>

    <!-- Nearby repeatable rows -->
    <div class="mt-6 pt-5 border-t border-default-200">
        <input type="hidden" name="nearby_places_present" value="1" disabled
            x-init="$el.removeAttribute('disabled')">

        <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
            <div>
                <h6 class="text-sm font-semibold text-default-800 flex items-center gap-1.5">
                    <i class="size-4" data-lucide="sparkles"></i> Nearby Amenities
                </h6>
                <p class="text-xs text-default-500 mt-0.5">Max. 8 places. Drag order with the arrows after adding.</p>
            </div>
            <button type="button" @click="addPlace()" :disabled="places.length >= 8"
                class="btn btn-sm bg-primary/10 text-primary hover:bg-primary hover:text-white disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-1.5 cursor-pointer">
                <i class="size-3.5" data-lucide="plus"></i> Add Nearby Place
            </button>
        </div>

        @if ($errors->has('nearby_places') || $errors->has('nearby_places_present'))
            <div class="mb-3 rounded-lg border border-rose-500/20 bg-rose-500/10 p-3 text-xs text-rose-700 dark:text-rose-400">
                {{ $errors->first('nearby_places') }}
            </div>
        @endif

        @foreach ($errors->getMessages() as $errorKey => $messages)
            @if (str_starts_with($errorKey, 'nearby_places.'))
                <div class="mb-3 rounded-lg border border-rose-500/20 bg-rose-500/10 p-3 text-xs text-rose-700 dark:text-rose-400">
                    @foreach ($messages as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif
        @endforeach

        <div x-show="places.length === 0" x-cloak
            class="rounded-lg border-2 border-dashed border-default-200 bg-default-50/50 p-6 text-center">
            <i class="size-6 text-default-400 mx-auto mb-2" data-lucide="map"></i>
            <p class="text-sm font-medium text-default-700">No nearby places yet</p>
            <p class="text-xs text-default-500 mt-1">Add schools, hospitals, beaches, shopping, or transport access around this project.</p>
        </div>

        <div class="space-y-3">
            <template x-for="(place, index) in places" :key="place._key">
                <div class="rounded-lg border border-default-200 bg-default-50/50 p-3 sm:p-4 space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-xs font-semibold text-default-700" x-text="`Nearby place ${index + 1}`"></span>
                        <div class="flex items-center gap-1">
                            <button type="button" @click="movePlace(index, -1)" :disabled="index === 0"
                                class="size-7 inline-flex items-center justify-center rounded border border-default-200 text-default-500 hover:bg-default-100 disabled:opacity-30 disabled:cursor-not-allowed cursor-pointer"
                                aria-label="Move nearby place up">&uarr;</button>
                            <button type="button" @click="movePlace(index, 1)" :disabled="index === places.length - 1"
                                class="size-7 inline-flex items-center justify-center rounded border border-default-200 text-default-500 hover:bg-default-100 disabled:opacity-30 disabled:cursor-not-allowed cursor-pointer"
                                aria-label="Move nearby place down">&darr;</button>
                            <button type="button" @click="removePlace(index)"
                                class="size-7 inline-flex items-center justify-center rounded border border-rose-200 text-rose-500 hover:bg-rose-50 cursor-pointer"
                                aria-label="Remove nearby place">&times;</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-default-700 mb-1">Category</label>
                            <select :name="`nearby_places[${index}][category]`" x-model="place.category" class="form-input">
                                @foreach ($nearbyCategories as $categoryKey => $category)
                                    <option value="{{ $categoryKey }}">{{ $category['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-default-700 mb-1">Facility Name</label>
                            <input type="text" :name="`nearby_places[${index}][name]`" x-model="place.name"
                                class="form-input" placeholder="e.g. Ngurah Rai International Airport">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-default-700 mb-1">Distance (meters)</label>
                            <input type="number" min="0" step="1" :name="`nearby_places[${index}][distance_meters]`"
                                x-model="place.distance_meters" class="form-input" placeholder="e.g. 1200">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-default-700 mb-1">Travel Time (minutes)</label>
                            <input type="number" min="0" step="1" :name="`nearby_places[${index}][travel_time_minutes]`"
                                x-model="place.travel_time_minutes" class="form-input" placeholder="e.g. 5">
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
