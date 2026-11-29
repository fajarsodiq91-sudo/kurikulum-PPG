@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Utama')
@section('breadcrumb', 'Dashboard Utama')

@section('content')
    @guest
        <div class="mb-6 flex flex-col justify-between gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:flex-row sm:items-center">
            <p class="text-sm text-amber-800">Anda melihat dashboard sebagai <strong>Tamu</strong> dengan akses baca-saja. Masuk untuk mengelola data sesuai peran Anda.</p>
            <a href="{{ route('login') }}" class="inline-flex shrink-0 items-center justify-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-700">Masuk</a>
        </div>
    @endguest

    @php
        $greetingHour = now()->hour;
        $greeting = match (true) {
            $greetingHour < 11 => 'Selamat pagi',
            $greetingHour < 15 => 'Selamat siang',
            $greetingHour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };
    @endphp
    <section class="relative mb-6 overflow-hidden rounded-2xl bg-brand-950 text-white shadow-sm">
        @if ($heroImage)
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ $heroImage }}')"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-brand-950/95 via-brand-900/80 to-brand-800/40"></div>
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-brand-950 via-brand-900 to-brand-700"></div>
            <div class="absolute -top-24 -right-16 h-72 w-72 rounded-full bg-brand-500/30 blur-3xl"></div>
            <div class="absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-brand-400/20 blur-3xl"></div>
        @endif

        <div class="relative flex flex-col justify-between gap-6 p-6 sm:p-8 lg:flex-row lg:items-end">
            <div>
                <p class="text-sm font-medium text-brand-200">{{ now()->translatedFormat('l, d F Y') }}</p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">{{ $greeting }}, {{ auth()->user()->name ?? 'Tamu' }}</h2>
                <p class="mt-2 max-w-2xl text-sm text-brand-50/85">Pantau data pembinaan dan aktivitas PPG Karawang Timur dari satu tempat.</p>
                @if ($todaySessionCount !== null)
                    <p class="mt-4 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold ring-1 ring-white/20 backdrop-blur">
                        <span @class(['h-2 w-2 rounded-full', 'bg-emerald-400' => $todaySessionCount > 0, 'bg-slate-300' => $todaySessionCount === 0])></span>
                        {{ $todaySessionCount > 0 ? $todaySessionCount.' sesi KBM hari ini' : 'Tidak ada sesi KBM hari ini' }}
                    </p>
                @endif
            </div>
            @if (\App\Support\Access::can('view-reports'))
                <a href="{{ route('reports.index') }}" class="inline-flex shrink-0 items-center justify-center rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-brand-900 shadow-sm transition hover:bg-brand-50">Buka laporan</a>
            @endif
        </div>
    </section>

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 xl:grid-cols-7">
        @foreach ([
            ['label' => 'Generus Aktif', 'value' => $generusCount, 'badge' => 'bg-brand-50 text-brand-600', 'accent' => 'bg-brand-500', 'icon' => 'group'],
            ['label' => 'Guru Aktif', 'value' => $teacherCount, 'badge' => 'bg-brand-50 text-brand-600', 'accent' => 'bg-brand-500', 'icon' => 'person'],
            ['label' => 'Desa', 'value' => $villageCount, 'badge' => 'bg-emerald-50 text-emerald-600', 'accent' => 'bg-emerald-500', 'icon' => 'map-pin'],
            ['label' => 'Kelompok', 'value' => $groupCount, 'badge' => 'bg-emerald-50 text-emerald-600', 'accent' => 'bg-emerald-500', 'icon' => 'squares'],
            ['label' => 'Sesi KBM', 'value' => $learningSessionCount, 'badge' => 'bg-amber-50 text-amber-600', 'accent' => 'bg-amber-500', 'icon' => 'book-open'],
            ['label' => 'Munaqosah', 'value' => $munaqosahCount, 'badge' => 'bg-amber-50 text-amber-600', 'accent' => 'bg-amber-500', 'icon' => 'check-badge'],
            ['label' => 'Pelatihan Aktif', 'value' => $trainingCount, 'badge' => 'bg-amber-50 text-amber-600', 'accent' => 'bg-amber-500', 'icon' => 'bolt'],
        ] as $card)
            <x-card padding="p-4" class="relative overflow-hidden transition hover:-translate-y-0.5 hover:shadow-md">
                <span class="absolute inset-x-0 top-0 h-1 {{ $card['accent'] }}"></span>
                <div class="flex flex-col gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $card['badge'] }}">
                        @switch($card['icon'])
                            @case('group')
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3.5 19.25a5.5 5.5 0 0 1 11 0"/><path stroke-linecap="round" stroke-linejoin="round" d="M14.5 14.5c2.761 0 5.5 1.5 5.5 4.75"/></svg>
                                @break
                            @case('person')
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 13a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25a7.5 7.5 0 0 1 15 0"/></svg>
                                @break
                            @case('map-pin')
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 6-7.5 11.25-7.5 11.25S4.5 16.5 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                                @break
                            @case('squares')
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6a2.25 2.25 0 0 1 2.25-2.25h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6a2.25 2.25 0 0 1 2.25-2.25h2.25A2.25 2.25 0 0 1 20.25 6v2.25a2.25 2.25 0 0 1-2.25 2.25h-2.25a2.25 2.25 0 0 1-2.25-2.25V6Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 16.5a2.25 2.25 0 0 1 2.25-2.25h2.25a2.25 2.25 0 0 1 2.25 2.25v2.25A2.25 2.25 0 0 1 8.25 21H6a2.25 2.25 0 0 1-2.25-2.25V16.5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 16.5a2.25 2.25 0 0 1 2.25-2.25h2.25a2.25 2.25 0 0 1 2.25 2.25v2.25A2.25 2.25 0 0 1 18 21h-2.25a2.25 2.25 0 0 1-2.25-2.25V16.5Z"/></svg>
                                @break
                            @case('book-open')
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                                @break
                            @case('check-badge')
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z"/></svg>
                                @break
                            @case('bolt')
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5 14.25 2.25 12 10.5h8.25L9.75 21.75 12 13.5H3.75Z"/></svg>
                                @break
                        @endswitch
                    </div>
                    <div class="min-w-0">
                        <p class="text-2xl font-bold leading-tight tracking-tight text-slate-950" data-count-to="{{ $card['value'] }}">{{ number_format($card['value'], 0, ',', '.') }}</p>
                        <p class="mt-0.5 truncate text-xs font-medium text-slate-500">{{ $card['label'] }}</p>
                    </div>
                </div>
            </x-card>
        @endforeach
    </div>

    @if ($announcements->isNotEmpty())
        <x-card class="mt-6">
            <div class="flex items-center justify-between gap-4">
                <h2 class="font-bold text-slate-950">Berita &amp; Pengumuman</h2>
                @if (\App\Support\Access::can('manage-announcements'))
                    <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-brand-700 hover:text-brand-900">Kelola berita</a>
                @endif
            </div>
            <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($announcements as $announcement)
                    <article class="rounded-xl border border-slate-200 p-4 {{ $announcement->template === 'highlight' ? 'bg-amber-50 border-amber-200' : '' }}">
                        @if ($announcement->previewImageUrl() && $announcement->template !== 'image-left')
                            <img src="{{ $announcement->previewImageUrl() }}" alt="{{ $announcement->title }}" class="mb-3 h-32 w-full rounded-lg object-cover">
                        @endif
                        <div class="flex gap-3">
                            @if ($announcement->previewImageUrl() && $announcement->template === 'image-left')
                                <img src="{{ $announcement->previewImageUrl() }}" alt="{{ $announcement->title }}" class="h-16 w-16 shrink-0 rounded-lg object-cover">
                            @endif
                            <div>
                                <p class="font-semibold text-slate-900">{{ $announcement->title }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $announcement->published_at?->translatedFormat('d M Y') }} · {{ $announcement->author?->name ?? 'Sistem' }}</p>
                            </div>
                        </div>
                        <p class="mt-3 whitespace-pre-line text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($announcement->body, 160) }}</p>
                        @if ($platform = $announcement->socialPlatform())
                            <a href="{{ $announcement->social_url }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-brand-700 hover:text-brand-900">Lihat di {{ $platform['label'] }} &rarr;</a>
                        @endif
                    </article>
                @endforeach
            </div>
        </x-card>
    @endif

    <div class="mt-6 grid items-start gap-6 xl:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
        @include('dashboard.partials.calendar')

        <div class="flex flex-col gap-6">
            <x-card>
                <h2 class="font-bold text-slate-950">Sesi KBM mendatang</h2>
                @if ($upcomingSessions->isNotEmpty())
                    <ul class="mt-5 space-y-3">
                        @foreach ($upcomingSessions as $session)
                            <li class="flex items-start gap-3 rounded-xl border border-slate-200 p-3">
                                <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $session->material?->title ?? 'Sesi KBM' }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $session->session_date }}{{ $session->start_time ? ' · '.$session->start_time : '' }} · {{ $session->levelLabel() }}</p>
                                    <p class="mt-0.5 text-xs text-slate-400">{{ $session->teacher?->name ?? 'Guru belum ditentukan' }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-empty-state class="mt-5" title="Belum ada sesi terjadwal" description="Sesi KBM yang dijadwalkan akan tampil di sini." />
                @endif
            </x-card>

            <x-card>
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="font-bold text-slate-950">Akses cepat</h2>
                        <p class="mt-1 text-sm text-slate-500">Buka modul yang paling sering digunakan.</p>
                    </div>
                </div>
                <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-1">
                    @if (\App\Support\Access::can('manage-generus'))
                        <a href="{{ route('generus.index') }}" class="flex items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-amber-300 hover:bg-amber-50">
                            <svg class="h-5 w-5 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3.5 19.25a5.5 5.5 0 0 1 11 0"/><path stroke-linecap="round" stroke-linejoin="round" d="M14.5 14.5c2.761 0 5.5 1.5 5.5 4.75"/></svg>
                            <span><span class="block text-sm font-semibold text-slate-900">Data Generus</span><span class="mt-1 block text-xs text-slate-500">Lihat, import, dan export database generus</span></span>
                        </a>
                        <a href="{{ route('generus.create') }}" class="flex items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-amber-300 hover:bg-amber-50">
                            <svg class="h-5 w-5 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 13a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25a7.5 7.5 0 0 1 13.5-4.5M19.5 15v3m1.5-1.5h-3"/></svg>
                            <span><span class="block text-sm font-semibold text-slate-900">Tambah Generus</span><span class="mt-1 block text-xs text-slate-500">Daftarkan generus baru</span></span>
                        </a>
                    @endif
                    @if (\App\Support\Access::can('manage-learning-sessions'))
                        <a href="{{ route('learning-sessions.index') }}" class="flex items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-amber-300 hover:bg-amber-50">
                            <svg class="h-5 w-5 shrink-0 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                            <span><span class="block text-sm font-semibold text-slate-900">Kelola Sesi KBM</span><span class="mt-1 block text-xs text-slate-500">Lihat dan buat sesi pembelajaran</span></span>
                        </a>
                    @endif
                    @if (\App\Support\Access::can('manage-evaluations'))
                        <a href="{{ route('evaluations.index') }}" class="flex items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-amber-300 hover:bg-amber-50">
                            <svg class="h-5 w-5 shrink-0 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3.75h6a1.5 1.5 0 0 1 1.5 1.5v.75h-9v-.75A1.5 1.5 0 0 1 9 3.75Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 6h9a1.5 1.5 0 0 1 1.5 1.5v12a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 6 19.5v-12A1.5 1.5 0 0 1 7.5 6Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 13.5 2.25 2.25L15 11.25"/></svg>
                            <span><span class="block text-sm font-semibold text-slate-900">Input Evaluasi</span><span class="mt-1 block text-xs text-slate-500">Catat evaluasi pembinaan</span></span>
                        </a>
                    @endif
                    @if (\App\Support\Access::can('view-reports'))
                        <a href="{{ route('reports.index') }}" class="flex items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-amber-300 hover:bg-amber-50">
                            <svg class="h-5 w-5 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 20.25h18M6 20.25v-6M12 20.25v-10.5M18 20.25V6"/></svg>
                            <span><span class="block text-sm font-semibold text-slate-900">Lihat Laporan</span><span class="mt-1 block text-xs text-slate-500">Buka ringkasan pelaporan</span></span>
                        </a>
                    @endif
                    @if (\App\Support\Access::can('view-master-data'))
                        <a href="{{ route('master-data.index') }}" class="flex items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-amber-300 hover:bg-amber-50">
                            <svg class="h-5 w-5 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6a2.25 2.25 0 0 1 2.25-2.25h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6a2.25 2.25 0 0 1 2.25-2.25h2.25A2.25 2.25 0 0 1 20.25 6v2.25a2.25 2.25 0 0 1-2.25 2.25h-2.25a2.25 2.25 0 0 1-2.25-2.25V6Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 16.5a2.25 2.25 0 0 1 2.25-2.25h2.25a2.25 2.25 0 0 1 2.25 2.25v2.25A2.25 2.25 0 0 1 8.25 21H6a2.25 2.25 0 0 1-2.25-2.25V16.5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 16.5a2.25 2.25 0 0 1 2.25-2.25h2.25a2.25 2.25 0 0 1 2.25 2.25v2.25A2.25 2.25 0 0 1 18 21h-2.25a2.25 2.25 0 0 1-2.25-2.25V16.5Z"/></svg>
                            <span><span class="block text-sm font-semibold text-slate-900">Master Data</span><span class="mt-1 block text-xs text-slate-500">Kelola desa, kelompok, jenjang, kelas, dan konfigurasi dinamis</span></span>
                        </a>
                    @endif
                </div>
            </x-card>
        </div>
    </div>

    @if ($canSeeResume)
        <div class="mt-8" id="resume-generus">
            <div class="mb-4 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-lg font-bold tracking-tight text-slate-950">Resume Jumlah Generus</h2>
                    <p class="mt-1 text-sm text-slate-500">Rekap generus aktif per desa, kelompok, dan kelas KBM, sesuai area yang Anda kelola/monitor.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('dashboard') }}#resume-generus" class="mb-4 flex flex-wrap items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <x-filter-select name="gender" label="Jenis Kelamin" :options="['laki-laki' => 'Laki-laki', 'perempuan' => 'Perempuan']" />
                <x-filter-multiselect name="level_id" label="Jenjang" :options="$resumeLevels" />

                <div class="flex gap-2">
                    <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">Terapkan</button>
                    <a href="{{ route('dashboard') }}#resume-generus" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Reset</a>
                </div>
            </form>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                @if ($resumeClassGrades->isEmpty() || $resumeVillages->isEmpty())
                    <x-empty-state title="Belum ada data untuk ditampilkan" description="Tidak ada generus aktif yang cocok dengan filter yang dipilih, atau belum ada data kelas KBM/desa yang bisa Anda lihat." />
                @else
                    @php
                        $levelBandColors = ['bg-slate-50', 'bg-white'];
                        $levelBandByName = [];
                        foreach ($resumeClassGrades->groupBy('level_name') as $levelName => $levelClassGrades) {
                            $levelBandByName[$levelName] = $levelBandColors[count($levelBandByName) % 2];
                        }
                    @endphp
                    <div class="max-h-[70vh] overflow-auto rounded-xl border border-slate-200">
                        <table class="min-w-full text-left text-sm">
                            <thead class="sticky top-0 z-10 text-xs uppercase tracking-wide shadow-sm">
                                <tr class="bg-slate-100 text-slate-600">
                                    <th rowspan="2" class="py-3 pl-4 pr-4 align-bottom font-bold">No</th>
                                    <th rowspan="2" class="py-3 pr-4 align-bottom font-bold">Desa</th>
                                    <th rowspan="2" class="py-3 pr-4 align-bottom font-bold">Kelompok</th>
                                    @foreach ($resumeClassGrades->groupBy('level_name') as $levelName => $levelClassGrades)
                                        <th colspan="{{ $levelClassGrades->count() }}" class="border-x border-white py-2 pr-4 text-center font-bold text-slate-700">{{ $levelName }}</th>
                                    @endforeach
                                    <th rowspan="2" class="py-3 pl-4 pr-4 align-bottom text-right font-bold">Total</th>
                                </tr>
                                <tr class="border-b-2 border-slate-300 bg-slate-50 text-slate-500">
                                    @foreach ($resumeClassGrades as $classGrade)
                                        <th class="{{ $levelBandByName[$classGrade->level_name] }} py-2 pr-4 text-center font-semibold">{{ $classGrade->name }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @php $rowNumber = 0; @endphp
                                @foreach ($resumeVillages as $villageRow)
                                    @foreach ($villageRow['groups'] as $groupRow)
                                        @php $rowNumber++; @endphp
                                        <tr class="border-b border-slate-100 transition hover:bg-slate-50">
                                            <td class="py-3 pl-4 pr-4 text-slate-500">{{ $rowNumber }}</td>
                                            <td class="py-3 pr-4 font-medium text-slate-900">{{ $villageRow['village']->name }}</td>
                                            <td class="py-3 pr-4 text-slate-700">{{ $groupRow['group']->name }}</td>
                                            @foreach ($resumeClassGrades as $classGrade)
                                                <td class="{{ $levelBandByName[$classGrade->level_name] }} py-3 pr-4 text-center text-slate-700">{{ $groupRow['counts'][$classGrade->id] }}</td>
                                            @endforeach
                                            <td class="py-3 pl-4 pr-4 text-right font-semibold text-slate-900">{{ $groupRow['total'] }}</td>
                                        </tr>
                                    @endforeach
                                    <tr class="border-b border-amber-200 bg-amber-100 font-semibold text-amber-900">
                                        <td class="py-2 pl-4 pr-4"></td>
                                        <td colspan="2" class="py-2 pr-4">Subtotal Desa {{ $villageRow['village']->name }}</td>
                                        @foreach ($resumeClassGrades as $classGrade)
                                            <td class="py-2 pr-4 text-center">{{ $villageRow['counts'][$classGrade->id] }}</td>
                                        @endforeach
                                        <td class="py-2 pl-4 pr-4 text-right">{{ $villageRow['total'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-brand-950 font-bold text-white">
                                    <td class="py-3 pl-4 pr-4"></td>
                                    <td colspan="2" class="py-3 pr-4 uppercase tracking-wide">Grand Total</td>
                                    @foreach ($resumeClassGrades as $classGrade)
                                        <td class="py-3 pr-4 text-center">{{ $resumeGrandCounts[$classGrade->id] }}</td>
                                    @endforeach
                                    <td class="py-3 pl-4 pr-4 text-right">{{ $resumeGrandTotal }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    @endif

    @if (! empty($kontrolSummary))
        <div class="mt-8">
            <div class="mb-4 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-lg font-bold tracking-tight text-slate-950">Kontrol Pencapaian Materi</h2>
                    <p class="mt-1 text-sm text-slate-500">Rata-rata nilai kontrol generus semester {{ $kontrolSemester->name }}, sesuai area yang Anda kelola/monitor.</p>
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-3 xl:grid-cols-6">
                @foreach ($kontrolSummary as $item)
                    <a href="{{ route('kontrol.'.$item['category']) }}" class="block rounded-xl border border-slate-200 bg-white p-4 transition hover:border-amber-300 hover:bg-amber-50">
                        <p class="text-sm font-semibold text-slate-900">{{ $item['label'] }}</p>
                        <p class="mt-2 text-2xl font-bold tracking-tight text-slate-950">{{ $item['average'] !== null ? number_format($item['average'], 1) : '-' }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $item['count'] }} nilai tercatat</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if ($generusCount === 0 && $teacherCount === 0 && $learningSessionCount === 0)
        <x-empty-state class="mt-6" title="Belum ada data operasional" description="Dashboard siap digunakan. Mulai dengan menambahkan generus, guru, atau sesi KBM melalui menu yang tersedia." />
    @endif

    <script>
        (() => {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            const formatNumber = new Intl.NumberFormat('id-ID');
            document.querySelectorAll('[data-count-to]').forEach((el) => {
                const target = parseInt(el.dataset.countTo, 10);
                const start = performance.now();
                const step = (now) => {
                    const progress = Math.min((now - start) / 1200, 1);
                    el.textContent = formatNumber.format(Math.round(target * (1 - Math.pow(1 - progress, 3))));
                    if (progress < 1) {
                        requestAnimationFrame(step);
                    }
                };
                el.textContent = '0';
                requestAnimationFrame(step);
            });
        })();
    </script>
@endsection
