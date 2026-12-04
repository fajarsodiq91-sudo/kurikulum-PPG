@props(['label' => 'Carousel'])

{{-- 3D coverflow carousel: each child marked [data-coverflow-item] becomes a card. Driven by resources/js/coverflow.js. --}}
<div data-coverflow role="region" aria-roledescription="carousel" aria-label="{{ $label }}" tabindex="0" {{ $attributes->merge(['class' => 'relative isolate select-none overflow-hidden rounded-2xl bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800 py-4 outline-none']) }}>
    <div data-coverflow-backdrop aria-hidden="true" class="absolute inset-0 -z-10 scale-125 bg-cover bg-center opacity-0 blur-3xl transition-opacity duration-700"></div>
    <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-b from-brand-950/30 via-brand-950/50 to-brand-950/85"></div>

    <div class="flex items-center justify-between gap-3 px-4">
        <label class="relative w-full max-w-60">
            <span class="sr-only">Lompat ke nama</span>
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-white/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" /></svg>
            <input type="search" data-coverflow-find placeholder="Lompat ke nama..." class="h-9 w-full rounded-full border border-white/20 bg-white/10 pl-9 pr-3 text-sm text-white placeholder:text-white/50 backdrop-blur focus:border-white/50 focus:outline-none">
        </label>
        <button type="button" data-coverflow-autoplay aria-pressed="false" class="inline-flex h-9 shrink-0 items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 text-xs font-semibold text-white backdrop-blur transition hover:bg-white/25">
            <svg data-icon-play class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11-6.86a1 1 0 0 0 0-1.72l-11-6.86A1 1 0 0 0 8 5.14Z" /></svg>
            <svg data-icon-pause class="hidden h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 5h3v14H7zM14 5h3v14h-3z" /></svg>
            <span>Putar otomatis</span>
        </button>
    </div>

    <div data-coverflow-stage class="relative mx-auto h-[28rem] touch-pan-y overflow-hidden [perspective:1200px] sm:h-[33rem]">
        {{ $slot }}
    </div>

    <div class="flex items-center justify-center gap-4">
        <button type="button" data-coverflow-prev aria-label="Sebelumnya" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white backdrop-blur transition hover:bg-white/25">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
        </button>
        <span data-coverflow-counter class="min-w-16 text-center text-sm font-medium tabular-nums text-white/80"></span>
        <button type="button" data-coverflow-next aria-label="Berikutnya" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white backdrop-blur transition hover:bg-white/25">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
        </button>
    </div>

    <div data-coverflow-thumbs class="mt-4 flex gap-2 overflow-x-auto px-4 pb-1 [scrollbar-width:thin]"></div>
</div>
