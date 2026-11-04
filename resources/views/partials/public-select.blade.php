@php
    $id = $id ?? 'select-'.\Illuminate\Support\Str::slug($label ?? 'field');
    $name = $name ?? $id;
    $options = $options ?? [];

    if ($options instanceof \Illuminate\Support\Collection) {
        $options = $options->all();
    }

    $selected = is_scalar($selected ?? null) ? (string) $selected : '';
    $firstValue = array_key_first($options);
    $firstLabel = $firstValue !== null ? (string) $options[$firstValue] : '';
    $selectedLabel = array_key_exists($selected, $options) ? (string) $options[$selected] : $firstLabel;
    $hasValue = $selected !== '' && array_key_exists($selected, $options);
    $size = $size ?? 'sm';
    $labelledBy = ! empty($label) ? $id.'-label '.$id.'-value' : $id.'-value';
@endphp

<div class="custom-select{{ $size === 'lg' ? ' custom-select--lg' : '' }}{{ $hasValue ? ' has-value' : '' }}"
    data-custom-select>
    @if (! empty($label))
        <label for="{{ $id }}" id="{{ $id }}-label" class="custom-select__label"
            data-custom-select-label>{{ $label }}</label>
    @endif

    <div class="custom-select__control">
        {{-- Native select tetap menjadi sumber nilai form dan fallback tanpa JavaScript. --}}
        <select id="{{ $id }}" name="{{ $name }}" class="custom-select__native" data-custom-select-native>
            @foreach ($options as $value => $text)
                <option value="{{ $value }}" @selected($selected === (string) $value)>{{ $text }}</option>
            @endforeach
        </select>

        <span class="material-symbols-outlined custom-select__fallback-chevron" aria-hidden="true">expand_more</span>

        <div id="{{ $id }}-trigger" class="custom-select__trigger" role="combobox" tabindex="0"
            data-custom-select-trigger aria-haspopup="listbox" aria-expanded="false"
            aria-controls="{{ $id }}-listbox" aria-labelledby="{{ $labelledBy }}">
            <span id="{{ $id }}-value" class="custom-select__value {{ $hasValue ? '' : 'is-placeholder' }}"
                data-custom-select-value>{{ $selectedLabel }}</span>
            <span class="material-symbols-outlined custom-select__chevron" aria-hidden="true">expand_more</span>
        </div>

        <div class="custom-select__panel" data-custom-select-panel hidden>
            <ul id="{{ $id }}-listbox" class="custom-select__list" role="listbox"
                aria-labelledby="{{ $id }}-label" data-custom-select-listbox></ul>
        </div>
    </div>
</div>
