{{--
    A single filter dropdown for use inside <x-filter-bar>. Reads its current value from the
    query string by $name, so it stays selected after the form is submitted.
    Expects: $name, $label, $options (assoc value => label, or a collection of models).
    Optional: $optionValue/$optionLabel when $options is a collection of models (default 'id'/'name').
--}}
@props([
    'name',
    'label',
    'options' => [],
    'placeholder' => 'Semua',
    'optionValue' => 'id',
    'optionLabel' => 'name',
])

@php
    $selected = (string) request($name, '');
@endphp

<div class="relative min-w-[10rem] flex-1 sm:flex-none" data-filter-field data-filter-label="{{ $label }}">
    <label class="pointer-events-none absolute left-3 top-1 text-[10px] font-semibold uppercase tracking-wide text-slate-400" for="{{ $name }}">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" class="h-11 w-full rounded-lg border border-slate-300 bg-white pb-0.5 pl-2.5 pr-8 pt-3.5 text-sm text-slate-800 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-100">
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $value => $label)
            @if (is_object($label))
                @php
                    $option = $label;
                    $value = $option->{$optionValue};
                    $label = $option->{$optionLabel};
                @endphp
            @endif
            <option value="{{ $value }}" @selected($selected === (string) $value)>{{ $label }}</option>
        @endforeach
    </select>
</div>
