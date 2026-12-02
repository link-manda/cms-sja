@php
    $facilities = collect($facilities ?? [])
        ->filter(fn ($facility) => is_array($facility) && ! empty($facility['label'] ?? []))
        ->values();

    $isEmbedded = ($variant ?? 'card') === 'embedded';
@endphp

@if ($facilities->isNotEmpty())
    @if ($isEmbedded)
        <div class="mt-6 mb-6 pt-6 border-t border-emerald-500/15">
            <h4 class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700 mb-4">
                {{ __('public.show.facilities') }}
            </h4>
    @else
        <div id="facilities" class="glass-card rounded-[2rem] p-8 sm:p-10 border border-black/5 shadow-ambient">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-secondary mb-2 inline-block">
                {{ __('public.show.facilities_eyebrow') }}
            </span>
            <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-primary mb-6 border-b border-black/5 pb-4 tracking-tight">
                {{ __('public.show.facilities') }}
            </h2>
    @endif

        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @foreach ($facilities as $facility)
                @php
                    $labels = $facility['label'] ?? [];
                    $label = $labels[app()->getLocale()] ?? '';

                    if ($label === '') {
                        $label = $labels['en'] ?? '';
                    }

                    if ($label === '') {
                        $label = (string) reset($labels);
                    }
                @endphp

                @if ($label !== '')
                    <li class="flex items-center gap-3 rounded-xl bg-white/80 border border-black/5 px-3.5 py-3">
                        <span class="w-9 h-9 rounded-full flex items-center justify-center shrink-0 {{ $isEmbedded ? 'bg-emerald-500/10 text-emerald-700' : 'bg-secondary/10 text-secondary' }}">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">{{ $facility['icon'] ?? 'check_circle' }}</span>
                        </span>
                        <span class="text-xs sm:text-sm font-semibold text-primary leading-snug">{{ $label }}</span>
                    </li>
                @endif
            @endforeach
        </ul>
    </div>
@endif
