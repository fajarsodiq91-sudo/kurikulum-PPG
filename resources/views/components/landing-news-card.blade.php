@props(['announcement'])

@php
    $platformBadgeColors = [
        'instagram' => 'bg-pink-600',
        'facebook' => 'bg-blue-600',
        'youtube' => 'bg-red-600',
        'tiktok' => 'bg-slate-900',
        'link' => 'bg-slate-600',
    ];
    $platform = $announcement->socialPlatform();
    $previewImage = $announcement->previewImageUrl();
    $cardTag = $platform ? 'a' : 'article';
@endphp

<{{ $cardTag }}
    @if ($platform) href="{{ $announcement->social_url }}" target="_blank" rel="noopener noreferrer" @endif
    {{ $attributes->merge(['class' => 'group flex h-full flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md']) }}>
    <div class="relative">
        @if ($previewImage)
            <img src="{{ $previewImage }}" alt="{{ $announcement->title }}" class="aspect-video w-full object-cover" loading="lazy" draggable="false">
        @else
            <div class="flex aspect-video w-full items-center justify-center bg-gradient-to-br from-brand-50 to-brand-100">
                <img src="{{ asset('images/logo-ppg-karawang-timur.png') }}" alt="" class="h-16 w-16 object-contain opacity-60" draggable="false">
            </div>
        @endif
        @if ($platform)
            <span class="absolute left-3 top-3 rounded-full px-2.5 py-1 text-xs font-semibold text-white shadow {{ $platformBadgeColors[$platform['key']] }}">{{ $platform['label'] }}</span>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-5">
        <p class="text-xs font-semibold text-brand-600">{{ $announcement->published_at?->translatedFormat('d F Y') }}</p>
        <h3 class="mt-2 font-semibold leading-snug text-slate-900">{{ $announcement->title }}</h3>
        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ \Illuminate\Support\Str::limit($announcement->body, 160) }}</p>
        @if ($platform)
            <span class="mt-auto inline-flex items-center gap-1 pt-4 text-sm font-semibold text-brand-600 group-hover:text-brand-700">
                Lihat di {{ $platform['label'] }}
                <span class="transition group-hover:translate-x-0.5">&rarr;</span>
            </span>
        @endif
    </div>
</{{ $cardTag }}>
