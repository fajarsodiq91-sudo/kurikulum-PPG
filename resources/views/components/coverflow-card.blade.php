@props([
    'name',
    'href' => null,
    'linkLabel' => 'Lihat detail',
    'photo' => null,
    'subtitle' => null,
    'meta' => null,
    'facts' => [],
    'accent' => null,
    'accentLabel' => null,
    'variant' => 'carousel',
])

@php
    $initials = \Illuminate\Support\Str::of($name)->explode(' ')->filter()->take(2)->map(fn ($word) => mb_substr($word, 0, 1))->implode('');
    $accentClass = match ($accent) {
        'amber' => 'bg-amber-400',
        'pink' => 'bg-pink-400',
        'emerald' => 'bg-emerald-400',
        'sky' => 'bg-sky-400',
        'violet' => 'bg-violet-400',
        default => 'bg-white/40',
    };
    $isCarousel = $variant === 'carousel';
@endphp

<article
    @if ($isCarousel) data-coverflow-item data-search="{{ \Illuminate\Support\Str::lower($name.' '.$subtitle) }}" data-initials="{{ $initials }}" @endif
    @class([
        'overflow-hidden rounded-2xl bg-brand-900 text-white',
        'absolute left-1/2 top-[44%] h-[22rem] w-60 shadow-2xl transition-[transform,opacity,filter] duration-500 ease-out will-change-transform [-webkit-box-reflect:below_10px_linear-gradient(transparent_72%,rgb(255_255_255/0.22))] sm:h-[26rem] sm:w-72' => $isCarousel,
        'relative h-96 shadow-md transition hover:-translate-y-1 hover:shadow-xl' => ! $isCarousel,
    ])>
    @if ($photo)
        <img src="{{ $photo }}" alt="Foto {{ $name }}" draggable="false" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
    @else
        <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-brand-500 to-brand-800">
            <span class="text-6xl font-bold text-white/80">{{ $initials }}</span>
        </div>
        <span class="absolute right-3 top-3 rounded-full bg-black/35 px-2.5 py-1 text-[11px] font-medium text-white/90 backdrop-blur">Belum ada foto</span>
    @endif

    <div class="absolute inset-x-0 top-0 h-1.5 {{ $accentClass }}"></div>
    @if ($accentLabel)
        <span class="absolute left-3 top-4 rounded-full px-2.5 py-1 text-[11px] font-semibold text-slate-900 {{ $accentClass }}">{{ $accentLabel }}</span>
    @endif

    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/90 via-black/55 to-transparent p-5 pt-16">
        @if ($meta)
            <div class="mb-2">{{ $meta }}</div>
        @endif
        <h3 class="text-xl font-bold leading-tight">{{ $name }}</h3>
        @if ($subtitle)
            <p class="mt-1 text-xs text-white/75">{{ $subtitle }}</p>
        @endif
        @if ($facts !== [])
            <dl class="mt-3 flex flex-wrap gap-1.5">
                @foreach ($facts as $label => $value)
                    <div class="rounded-md bg-white/15 px-2 py-1 text-[11px] leading-tight backdrop-blur">
                        <dt class="text-white/60">{{ $label }}</dt>
                        <dd class="font-semibold">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        @endif
        <div class="mt-4 flex flex-wrap items-center gap-2">
            @if ($href)
                <a href="{{ $href }}" class="inline-flex items-center gap-1 rounded-full bg-white px-4 py-1.5 text-xs font-semibold text-slate-900 transition hover:bg-brand-50">{{ $linkLabel }} &rarr;</a>
            @endif
            {{ $slot }}
        </div>
    </div>
</article>
