@php
    $project = $project ?? null;
    $facilities = old('facilities', $project?->facilities ?? []);
    if (! is_array($facilities)) {
        $facilities = [];
    }
    $facilities = array_values($facilities);
    $facilityEnabled = (bool) old('has_facilities', $project?->has_facilities ?? false);
    $facilityIcons = config('facilities.icons');
    $facilityLocales = config('locales.supported');
@endphp

<div class="border-t border-default-200 pt-5" x-data="{
    enabled: @js($facilityEnabled),
    facilities: @js($facilities).map((facility, index) => ({
        _key: 'existing-' + index,
        icon: facility.icon || 'check_circle',
        label: {
            en: (facility.label || {}).en || '',
            id: (facility.label || {}).id || '',
            es: (facility.label || {}).es || '',
            ru: (facility.label || {}).ru || '',
        },
    })),
    nextKey: 0,
    addFacility() {
        if (this.facilities.length >= 8) {
            return;
        }
        this.facilities.push({
            _key: 'new-' + this.nextKey++,
            icon: 'check_circle',
            label: { en: '', id: '', es: '', ru: '' },
        });
    },
    removeFacility(index) {
        this.facilities.splice(index, 1);
    },
    moveFacility(index, direction) {
        const target = index + direction;
        if (target < 0 || target >= this.facilities.length) {
            return;
        }
        const [row] = this.facilities.splice(index, 1);
        this.facilities.splice(target, 0, row);
    },
}">
    <h6 class="text-sm font-semibold text-default-800 mb-1 flex items-center gap-1.5">
        <i class="size-4" data-lucide="list-checks"></i> Facilities (Optional)
    </h6>
    <p class="text-xs text-default-500 mb-4">
        Add up to 8 facilities with icons. Turn the section off to hide it on the public page; existing data is kept.
    </p>

    <label class="inline-flex items-center gap-2 cursor-pointer">
        <input type="hidden" name="has_facilities" value="0">
        <input type="checkbox" name="has_facilities" value="1" x-model="enabled"
            class="w-5 h-5 text-primary rounded border-default-300 cursor-pointer">
        <span class="text-sm font-medium text-default-700">Show facilities section</span>
    </label>

    @if ($errors->has('facilities') || $errors->has('has_facilities'))
        <div class="mt-3 rounded-lg border border-rose-500/20 bg-rose-500/10 p-3 text-xs text-rose-700 dark:text-rose-400">
            {{ $errors->first('facilities') ?: $errors->first('has_facilities') }}
        </div>
    @endif

    <div x-show="enabled" x-cloak class="mt-4">
        <fieldset :disabled="!enabled" class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs text-default-500">Max. 8 facilities. Use the arrows to reorder.</p>
                <button type="button" @click="addFacility()" :disabled="facilities.length >= 8"
                    class="btn btn-sm bg-primary/10 text-primary hover:bg-primary hover:text-white disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-1.5 cursor-pointer">
                    <i class="size-3.5" data-lucide="plus"></i> Add Facility
                </button>
            </div>

            <div x-show="facilities.length === 0" class="rounded-lg border-2 border-dashed border-default-200 bg-default-50/50 p-6 text-center">
                <i class="size-6 text-default-400 mx-auto mb-2" data-lucide="list-checks"></i>
                <p class="text-sm font-medium text-default-700">No facilities yet</p>
                <p class="text-xs text-default-500 mt-1">Add the room and building facilities shown on the public project page.</p>
            </div>

            <template x-for="(facility, index) in facilities" :key="facility._key">
                <div class="rounded-lg border border-default-200 bg-default-50/50 p-3 sm:p-4 space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-xs font-semibold text-default-700" x-text="`Facility ${index + 1}`"></span>
                        <div class="flex items-center gap-1">
                            <button type="button" @click="moveFacility(index, -1)" :disabled="index === 0"
                                class="size-7 inline-flex items-center justify-center rounded border border-default-200 text-default-500 hover:bg-default-100 disabled:opacity-30 disabled:cursor-not-allowed cursor-pointer"
                                aria-label="Move facility up">&uarr;</button>
                            <button type="button" @click="moveFacility(index, 1)" :disabled="index === facilities.length - 1"
                                class="size-7 inline-flex items-center justify-center rounded border border-default-200 text-default-500 hover:bg-default-100 disabled:opacity-30 disabled:cursor-not-allowed cursor-pointer"
                                aria-label="Move facility down">&darr;</button>
                            <button type="button" @click="removeFacility(index)"
                                class="size-7 inline-flex items-center justify-center rounded border border-rose-200 text-rose-500 hover:bg-rose-50 cursor-pointer"
                                aria-label="Remove facility">&times;</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-medium text-default-700 mb-1">Icon</label>
                            <select :name="`facilities[${index}][icon]`" x-model="facility.icon" class="form-input">
                                @foreach ($facilityIcons as $icon => $label)
                                    <option value="{{ $icon }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        @foreach ($facilityLocales as $locale => $meta)
                            <div>
                                <label class="block text-xs font-medium text-default-700 mb-1">Label ({{ $meta['name'] }})</label>
                                <input type="text" :name="`facilities[${index}][label][{{ $locale }}]`"
                                    x-model="facility.label.{{ $locale }}" class="form-input"
                                    placeholder="{{ $meta['name'] }} label">
                            </div>
                        @endforeach
                    </div>
                </div>
            </template>
        </fieldset>
    </div>
</div>
