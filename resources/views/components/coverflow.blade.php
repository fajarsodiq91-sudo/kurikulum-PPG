@props(['label' => 'Carousel'])

{{-- 3D coverflow carousel: each direct child marked [data-coverflow-item] becomes a card. Driven by resources/js/coverflow.js. --}}
<div data-coverflow role="region" aria-roledescription="carousel" aria-label="{{ $label }}" tabindex="0" {{ $attributes->merge(['class' => 'relative isolate select-none overflow-hidden rounded-2xl bg-slate-900 py-6 outline-none']) }}>
    <div data-coverflow-backdrop aria-hidden="true" class="absolute inset-0 -z-10 scale-125 bg-cover bg-center opacity-0 blur-3xl transition-opacity duration-700"></div>
    <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-b from-slate-900/30 via-slate-900/50 to-slate-900/80"></div>
    <div data-coverflow-stage class="relative mx-auto h-[26rem] touch-pan-y overflow-hidden [perspective:1200px] sm:h-[30rem]">
        {{ $slot }}
    </div>

    <div class="mt-2 flex items-center justify-center gap-4">
        <button type="button" data-coverflow-prev aria-label="Sebelumnya" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white backdrop-blur transition hover:bg-white/25">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
        </button>
        <span data-coverflow-counter class="min-w-16 text-center text-sm font-medium tabular-nums text-white/80"></span>
        <button type="button" data-coverflow-next aria-label="Berikutnya" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white backdrop-blur transition hover:bg-white/25">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
        </button>
    </div>
</div>
