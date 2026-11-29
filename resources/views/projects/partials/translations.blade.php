@php
    $translationLocales = collect(config('locales.supported'))->except('en');
    $projectTranslations = isset($project) && $project ? $project->translations->keyBy('locale') : collect();
    $initialLocale = $translationLocales->keys()->first();

    foreach ($translationLocales as $locale => $meta) {
        if ($errors->has("translations.$locale.title")
            || $errors->has("translations.$locale.description")
            || $errors->has("translations.$locale.meta_title")
            || $errors->has("translations.$locale.meta_description")) {
            $initialLocale = $locale;
            break;
        }
    }
@endphp

<div class="border-t border-default-200 pt-5" data-translation-tabs>
    <h6 class="text-sm font-semibold text-default-800 mb-1 flex items-center gap-1">
        <i class="size-4" data-lucide="languages"></i> Translations (Optional)
    </h6>
    <p class="text-xs text-default-500 mb-4">English is the base content. Blank fields fall back to English.</p>

    <div class="flex flex-wrap gap-2" role="tablist" aria-label="Project translations">
        @foreach ($translationLocales as $locale => $meta)
            @php($translation = $projectTranslations->get($locale))
            @php($active = $locale === $initialLocale)
            <button type="button" id="translation-tab-{{ $locale }}" role="tab"
                aria-selected="{{ $active ? 'true' : 'false' }}" aria-controls="translation-panel-{{ $locale }}"
                data-translation-tab="{{ $locale }}"
                class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-xs font-semibold transition {{ $active ? 'border-primary bg-primary text-white shadow-sm' : 'border-default-200 bg-white text-default-600 hover:border-primary/30 hover:text-primary' }}">
                <span>{{ $meta['native'] }}</span>
                @if ($translation?->title)
                    <span class="size-1.5 rounded-full bg-emerald-400" title="Translation available"></span>
                @endif
            </button>
        @endforeach
    </div>

    @foreach ($translationLocales as $locale => $meta)
        @php($translation = $projectTranslations->get($locale))
        @php($active = $locale === $initialLocale)
        <div id="translation-panel-{{ $locale }}" role="tabpanel" aria-labelledby="translation-tab-{{ $locale }}"
            data-translation-panel="{{ $locale }}" class="{{ $active ? '' : 'hidden' }} pt-5">
            <div class="space-y-4">
                <div>
                    <label class="block font-medium text-default-900 text-sm mb-2" for="translations_{{ $locale }}_title">Title ({{ $meta['name'] }})</label>
                    <input class="form-input" id="translations_{{ $locale }}_title" name="translations[{{ $locale }}][title]"
                        value="{{ old("translations.$locale.title", $translation?->title) }}"
                        placeholder="{{ $meta['name'] }} project title..." type="text" />
                    <x-input-error :messages="$errors->get("translations.$locale.title")" class="mt-2" />
                </div>
                <div>
                    <label class="block font-medium text-default-900 text-sm mb-2" for="translations_{{ $locale }}_description">Description ({{ $meta['name'] }})</label>
                    <textarea class="form-input min-h-[120px]" id="translations_{{ $locale }}_description" name="translations[{{ $locale }}][description]"
                        placeholder="{{ $meta['name'] }} project description...">{{ old("translations.$locale.description", $translation?->description) }}</textarea>
                    <x-input-error :messages="$errors->get("translations.$locale.description")" class="mt-2" />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block font-medium text-default-900 text-sm mb-2" for="translations_{{ $locale }}_meta_title">Meta Title ({{ $meta['name'] }})</label>
                        <input class="form-input" id="translations_{{ $locale }}_meta_title" name="translations[{{ $locale }}][meta_title]"
                            value="{{ old("translations.$locale.meta_title", $translation?->meta_title) }}"
                            placeholder="{{ $meta['name'] }} SEO title..." type="text" />
                        <x-input-error :messages="$errors->get("translations.$locale.meta_title")" class="mt-2" />
                    </div>
                    <div>
                        <label class="block font-medium text-default-900 text-sm mb-2" for="translations_{{ $locale }}_meta_description">Meta Description ({{ $meta['name'] }})</label>
                        <textarea class="form-input min-h-[80px]" id="translations_{{ $locale }}_meta_description" name="translations[{{ $locale }}][meta_description]"
                            placeholder="{{ $meta['name'] }} SEO description...">{{ old("translations.$locale.meta_description", $translation?->meta_description) }}</textarea>
                        <x-input-error :messages="$errors->get("translations.$locale.meta_description")" class="mt-2" />
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<script>
    (() => {
        const root = document.querySelector('[data-translation-tabs]');
        if (!root) return;

        const tabs = root.querySelectorAll('[data-translation-tab]');
        const panels = root.querySelectorAll('[data-translation-panel]');

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const locale = tab.dataset.translationTab;

                tabs.forEach((item) => {
                    const active = item === tab;
                    item.setAttribute('aria-selected', active ? 'true' : 'false');
                    item.classList.toggle('border-primary', active);
                    item.classList.toggle('bg-primary', active);
                    item.classList.toggle('text-white', active);
                    item.classList.toggle('shadow-sm', active);
                    item.classList.toggle('border-default-200', !active);
                    item.classList.toggle('bg-white', !active);
                    item.classList.toggle('text-default-600', !active);
                });

                panels.forEach((panel) => {
                    panel.classList.toggle('hidden', panel.dataset.translationPanel !== locale);
                });
            });
        });
    })();
</script>
