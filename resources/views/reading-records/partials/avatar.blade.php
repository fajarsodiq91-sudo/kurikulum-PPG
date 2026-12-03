{{-- Expects: $name, optional $size ('sm' | 'lg'). Colour is stable per name, drawn from the logo palette. --}}
@php
    $palette = ['bg-brand-100 text-brand-700', 'bg-emerald-100 text-emerald-700', 'bg-amber-100 text-amber-700', 'bg-sky-100 text-sky-700'];
    $initials = collect(preg_split('/\s+/', trim(preg_replace('/^DEMO\s+/i', '', $name))))->filter()->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('');
@endphp
<span class="{{ ($size ?? 'sm') === 'lg' ? 'size-12 text-base' : 'size-8 text-xs' }} {{ $palette[crc32($name) % count($palette)] }} inline-flex shrink-0 items-center justify-center rounded-full font-bold">{{ $initials ?: '?' }}</span>
