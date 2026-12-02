@php
    $hasCoordinates = $project->latitude !== null && $project->longitude !== null;
    $hasNearby = $project->nearbyPlaces->isNotEmpty();
@endphp

@if ($hasCoordinates || $hasNearby)
    <div class="glass-card rounded-[2rem] p-6 sm:p-8 border border-black/5 shadow-ambient">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <h3 class="font-display text-xl sm:text-2xl font-bold text-primary tracking-tight">{{ __('public.nearby.title') }}</h3>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-secondary/10 text-secondary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-2xl" aria-hidden="true">explore</span>
            </div>
        </div>

        @if ($hasCoordinates)
            <div class="relative isolate z-0 overflow-hidden rounded-2xl border border-black/5 bg-surface-alt shadow-inner">
                <div id="project-location-map"
                    class="h-52 w-full {{ \App\Support\MapTiles::usesCarto() ? '' : 'sja-map-osm' }}"
                    data-latitude="{{ $project->latitude }}" data-longitude="{{ $project->longitude }}"
                    data-tile-url="{{ \App\Support\MapTiles::rasterUrl() }}"
                    data-tile-attribution="{{ \App\Support\MapTiles::attribution() }}"
                    data-tile-max-zoom="{{ \App\Support\MapTiles::maxZoom() }}"
                    data-title="{{ $project->translatedTitle() }}" data-location="{{ $project->location ?? 'Indonesia' }}"
                    aria-label="{{ __('public.nearby.map_aria', ['title' => $project->translatedTitle()]) }}"></div>

                <div class="absolute top-3 left-3 z-[500] inline-flex max-w-[80%] items-center gap-1.5 rounded-full bg-white/90 backdrop-blur-md border border-black/5 px-3 py-1.5 shadow-sm pointer-events-none">
                    <span class="material-symbols-outlined text-sm text-secondary shrink-0" aria-hidden="true">location_on</span>
                    <span class="text-[10px] font-bold text-primary uppercase tracking-wider truncate">{{ $project->location ?? 'Indonesia' }}</span>
                </div>
            </div>
        @else
            <div class="rounded-2xl border border-black/5 bg-surface-alt p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-secondary/10 text-secondary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-xl" aria-hidden="true">location_on</span>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-muted">{{ __('public.nearby.project_location') }}</p>
                    <p class="text-sm font-bold text-primary truncate">{{ $project->location ?? 'Indonesia' }}</p>
                </div>
            </div>
        @endif

        @if ($hasNearby)
            <div class="mt-5">
                <div class="flex items-center justify-between mb-2.5">
                    <p class="text-[10px] font-bold text-muted uppercase tracking-[0.18em]">{{ __('public.nearby.amenities') }}</p>
                    <span class="text-[10px] font-bold text-muted">{{ trans_choice('public.nearby.places', $project->nearbyPlaces->count(), ['count' => $project->nearbyPlaces->count()]) }}</span>
                </div>

                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach ($project->nearbyPlaces as $place)
                        <li class="min-w-0 rounded-xl border border-black/5 bg-white/70 p-2.5">
                            <div class="flex items-center gap-2 min-w-0">
                                <div class="w-7 h-7 rounded-lg bg-secondary/10 text-secondary flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-sm" aria-hidden="true">{{ $place->category_icon }}</span>
                                </div>
                                <p class="text-[11px] font-bold text-primary truncate" title="{{ $place->name }}">{{ $place->name }}</p>
                            </div>

                            <div class="mt-2 flex items-center justify-between gap-2">
                                <span class="text-[9px] text-muted font-semibold uppercase tracking-wider truncate">{{ nearby_category_label($place->category) }}</span>
                                <span class="text-[9px] font-bold text-primary whitespace-nowrap">
                                    @if ($place->distance_label)
                                        {{ $place->distance_label }}
                                    @endif
                                    @if ($place->travel_time_minutes !== null)
                                        <span class="text-muted font-medium">&middot; {{ __('public.nearby.minutes', ['count' => $place->travel_time_minutes]) }}</span>
                                    @endif
                                </span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <a href="{{ $project->googleMapsUrl() }}" target="_blank" rel="noopener noreferrer"
            class="mt-5 w-full inline-flex items-center justify-center gap-2 rounded-xl border border-primary/15 bg-white/70 hover:bg-primary hover:border-primary text-primary hover:text-white py-3.5 px-4 text-xs font-bold uppercase tracking-wider transition-all duration-200 shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
            <span class="material-symbols-outlined text-base" aria-hidden="true">map</span>
            <span>{{ __('public.nearby.visit') }}</span>
            <span class="material-symbols-outlined text-sm" aria-hidden="true">north_east</span>
        </a>
    </div>
@endif
