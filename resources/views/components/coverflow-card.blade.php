@props(['name', 'href' => null, 'linkLabel' => 'Lihat detail', 'photo' => null, 'subtitle' => null, 'meta' => null])

<article data-coverflow-item class="absolute left-1/2 top-1/2 h-[22rem] w-60 overflow-hidden rounded-2xl bg-slate-900 shadow-2xl transition-[transform,opacity,filter] duration-500 ease-out will-change-transform sm:h-[26rem] sm:w-72">
    @if ($photo)
        <img src="{{ $photo }}" alt="Foto {{ $name }}" draggable="false" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
    @else
        <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-brand-500 to-brand-800">
            <span class="text-6xl font-bold text-white/80">{{ \Illuminate\Support\Str::of($name)->explode(' ')->filter()->take(2)->map(fn ($word) => mb_substr($word, 0, 1))->implode('') }}</span>
        </div>
    @endif

    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 via-black/50 to-transparent p-5 pt-16 text-white">
        @if ($meta)
            <div class="mb-2">{{ $meta }}</div>
        @endif
        <h3 class="text-xl font-bold leading-tight">{{ $name }}</h3>
        @if ($subtitle)
            <p class="mt-1 text-xs text-white/75">{{ $subtitle }}</p>
        @endif
        <div class="mt-4 flex items-center gap-2">
            @if ($href)
                <a href="{{ $href }}" class="inline-flex items-center gap-1 rounded-full bg-white px-4 py-1.5 text-xs font-semibold text-slate-900 transition hover:bg-brand-50">{{ $linkLabel }} &rarr;</a>
            @endif
            {{ $slot }}
        </div>
    </div>
</article>
