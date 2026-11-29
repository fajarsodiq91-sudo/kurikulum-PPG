{{--
    Empty list placeholder. Slot: optional action buttons (e.g. "+ Tambah").
    With `filterable`, an empty result while search/filter query params are set shows a
    "no matches" message and a reset link instead of the slot.
--}}
@props(['title', 'description' => null, 'filterable' => false])

@php
    $isFiltered = $filterable && collect(request()->except('page'))->flatten()->filter(fn ($value) => filled($value))->isNotEmpty();
@endphp

<div {{ $attributes->merge(['class' => 'rounded-xl border border-dashed border-slate-300 bg-slate-50 px-6 py-8 text-center']) }}>
    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full {{ $isFiltered ? 'bg-amber-50 text-amber-500' : 'bg-brand-50 text-brand-500' }}">
        @if ($isFiltered)
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15ZM8 8l5 5m0-5-5 5" /></svg>
        @else
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 0 1 2.01 1.24l.26.52a2.25 2.25 0 0 0 2.01 1.24h3.22a2.25 2.25 0 0 0 2.01-1.24l.26-.52a2.25 2.25 0 0 1 2.01-1.24h3.86M2.25 13.5V18A2.25 2.25 0 0 0 4.5 20.25h15A2.25 2.25 0 0 0 21.75 18v-4.5M2.25 13.5l2.4-7.2A2.25 2.25 0 0 1 6.78 4.75h10.44a2.25 2.25 0 0 1 2.13 1.55l2.4 7.2" /></svg>
        @endif
    </span>

    @if ($isFiltered)
        <p class="mt-3 text-sm font-semibold text-slate-700">Tidak ada data yang cocok</p>
        <p class="mt-1 text-xs leading-5 text-slate-500">Coba ubah kata kunci pencarian atau filter yang dipilih.</p>
        <div class="mt-4">
            <a href="{{ request()->url() }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Reset filter</a>
        </div>
    @else
        <p class="mt-3 text-sm font-semibold text-slate-700">{{ $title }}</p>
        @if ($description)
            <p class="mt-1 text-xs leading-5 text-slate-500">{{ $description }}</p>
        @endif
        @if (! $slot->isEmpty())
            <div class="mt-4 flex flex-wrap justify-center gap-2">{{ $slot }}</div>
        @endif
    @endif
</div>
