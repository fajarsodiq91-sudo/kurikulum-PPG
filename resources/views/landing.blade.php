<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ppg-karawang-timur.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html { scroll-behavior: smooth; }
        .js-motion [data-reveal] { opacity: 0; transform: translateY(24px); transition: opacity .7s ease-out, transform .7s ease-out, translate .2s ease-out, box-shadow .2s ease-out; }
        .js-motion [data-reveal].is-visible { opacity: 1; transform: none; }
        [data-parallax] { will-change: transform; }
        [data-news-carousel].is-3d [data-carousel-stage] { position: relative; display: block; overflow: visible; perspective: 1400px; }
        [data-news-carousel].is-3d [data-carousel-item] { position: absolute; top: 0; left: 50%; transition: transform .6s cubic-bezier(.22,.61,.36,1), opacity .6s, filter .6s; }
        [data-news-carousel].is-3d [data-carousel-item]:not(.is-active) { cursor: pointer; filter: saturate(.7); }
        [data-news-carousel].is-3d [data-carousel-item]:not(.is-active) > * { pointer-events: none; }
        @media (prefers-reduced-motion: reduce) { [data-news-carousel].is-3d [data-carousel-item] { transition: none; } }
    </style>
</head>
<body class="min-h-screen bg-white text-slate-900 antialiased">
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-ppg-karawang-timur.png') }}" alt="Logo PPG Karawang Timur" class="h-9 w-9 object-contain">
                <div>
                    <p class="text-xs font-bold leading-tight tracking-wide text-slate-900">PPG Bidang Pendidikan</p>
                    <p class="text-[11px] leading-tight text-slate-500">Karawang Timur</p>
                </div>
            </div>
            <a href="{{ route('login') }}" class="inline-flex items-center rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                Masuk
            </a>
        </div>
    </header>

    <main>
        <section @class(['relative overflow-hidden', 'bg-brand-950' => $heroImage])>
            @if ($heroImage)
                <div data-parallax data-speed="0.35" class="pointer-events-none absolute inset-x-0 -top-[20%] h-[140%] bg-cover bg-center" style="background-image: url('{{ $heroImage }}')"></div>
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-brand-950/90 via-brand-950/70 to-brand-900/40"></div>
            @else
                <div data-parallax data-speed="0.25" class="pointer-events-none absolute -top-24 -right-32 h-96 w-96 rounded-full bg-brand-100 blur-3xl"></div>
                <div data-parallax data-speed="0.15" class="pointer-events-none absolute top-40 -left-24 h-72 w-72 rounded-full bg-brand-50 blur-3xl"></div>
            @endif

            <div @class(['relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8', 'py-24 sm:py-36' => $heroImage, 'py-16 sm:py-24' => ! $heroImage])>
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-2">
                    <div data-reveal>
                        <h1 @class(['text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl', 'text-white' => $heroImage, 'text-slate-900' => ! $heroImage])>
                            Sistem Kurikulum &amp; Pembinaan
                            <span @class(['text-brand-300' => $heroImage, 'text-brand-600' => ! $heroImage])>PPG Karawang Timur</span>
                        </h1>
                        <p @class(['mt-4 text-base leading-relaxed sm:text-lg', 'text-brand-50/90' => $heroImage, 'text-slate-600' => ! $heroImage])>
                            Satu platform terpadu untuk mengelola data generus, kurikulum, kegiatan pembinaan,
                            evaluasi, hingga pelaporan — digunakan oleh guru, pengurus, dan orang tua/wali.
                        </p>
                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            <a href="{{ route('login') }}" class="inline-flex items-center rounded-md bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                                Masuk ke Sistem
                            </a>
                            <a href="#fitur" @class([
                                'inline-flex items-center rounded-md border px-5 py-2.5 text-sm font-semibold transition',
                                'border-white/40 text-white hover:bg-white/10' => $heroImage,
                                'border-slate-300 text-slate-700 hover:border-slate-400 hover:bg-slate-50' => ! $heroImage,
                            ])>
                                Pelajari Fitur
                            </a>
                        </div>
                    </div>
                    <div data-parallax data-speed="-0.12" class="flex justify-center">
                        <img src="{{ asset('images/logo-ppg-karawang-timur.png') }}" alt="Logo PPG Karawang Timur" @class(['h-48 w-48 object-contain sm:h-64 sm:w-64', 'drop-shadow-2xl' => $heroImage])>
                    </div>
                </div>
            </div>
        </section>

        <section class="border-t border-slate-200 bg-white py-12 sm:py-16">
            <div class="mx-auto grid max-w-6xl grid-cols-2 gap-8 px-4 sm:px-6 lg:grid-cols-4 lg:px-8">
                @foreach ($stats as $stat)
                    <div data-reveal class="text-center">
                        <p class="text-3xl font-bold text-brand-600 sm:text-4xl">
                            <span data-count-to="{{ $stat['value'] }}">{{ number_format($stat['value'], 0, ',', '.') }}</span>
                        </p>
                        <p class="mt-1 text-sm font-medium text-slate-500">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section id="fitur" class="border-t border-slate-200 bg-slate-50 py-16 sm:py-24">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <h2 data-reveal class="text-center text-2xl font-bold text-slate-900 sm:text-3xl">Yang Bisa Dilakukan</h2>
                <p data-reveal class="mx-auto mt-3 max-w-2xl text-center text-slate-600">
                    Fitur-fitur utama yang mendukung kegiatan pembinaan generus secara menyeluruh.
                </p>

                <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ([
                        ['icon' => 'academic-cap', 'title' => 'Data Generus', 'desc' => 'Kelola data generus, kelompok, jenjang, dan kelas secara terpusat.'],
                        ['icon' => 'book-open', 'title' => 'Kurikulum & Materi', 'desc' => 'Susun kategori, bab, dan materi pembinaan sesuai jenjang.'],
                        ['icon' => 'clock', 'title' => 'Kegiatan Pembinaan', 'desc' => 'Atur jadwal, sesi KBM, dan absensi kegiatan harian.'],
                        ['icon' => 'check-circle', 'title' => 'Evaluasi & Ujian', 'desc' => 'Catat nilai evaluasi, munaqosah, dan cetak rapor generus.'],
                        ['icon' => 'clipboard-check', 'title' => 'Kontrol Harian', 'desc' => 'Pantau bacaan, hafalan, akhlaq, dan kemandirian generus.'],
                        ['icon' => 'envelope', 'title' => 'Komunikasi & Laporan', 'desc' => 'Sampaikan berita, pesan, dan laporan ke orang tua/wali.'],
                    ] as $i => $feature)
                        <div data-reveal style="transition-delay: {{ ($i % 3) * 80 }}ms" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
                                <x-sidebar-icon :name="$feature['icon']" class="h-6 w-6" />
                            </span>
                            <h3 class="mt-4 font-semibold text-slate-900">{{ $feature['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $feature['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        @if ($announcements->isNotEmpty())
            <section id="berita" class="border-t border-slate-200 bg-white py-16 sm:py-24">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <h2 data-reveal class="text-center text-2xl font-bold text-slate-900 sm:text-3xl">Berita &amp; Kegiatan</h2>
                    <p data-reveal class="mx-auto mt-3 max-w-2xl text-center text-slate-600">Kabar terbaru dari kegiatan pembinaan PPG Karawang Timur.</p>

                    @if ($announcements->count() >= 4)
                        <div data-news-carousel data-reveal class="mt-12" role="region" aria-roledescription="carousel" aria-label="Berita &amp; Kegiatan" tabindex="0">
                            <div data-carousel-stage class="flex snap-x snap-mandatory gap-4 overflow-x-auto pb-4">
                                @foreach ($announcements as $i => $announcement)
                                    <div data-carousel-item class="w-72 shrink-0 snap-center sm:w-80" role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} dari {{ $announcements->count() }}">
                                        <x-landing-news-card :announcement="$announcement" />
                                    </div>
                                @endforeach
                            </div>
                            <div data-carousel-controls class="mt-6 hidden items-center justify-center gap-4">
                                <button type="button" data-carousel-prev class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-700 shadow-sm transition hover:bg-slate-50" aria-label="Berita sebelumnya">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                                </button>
                                <div class="flex items-center gap-2">
                                    @foreach ($announcements as $i => $announcement)
                                        <button type="button" data-carousel-dot="{{ $i }}" class="h-2 w-2 rounded-full bg-slate-300 transition-all" aria-label="Tampilkan berita {{ $i + 1 }}"></button>
                                    @endforeach
                                </div>
                                <button type="button" data-carousel-next class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-700 shadow-sm transition hover:bg-slate-50" aria-label="Berita berikutnya">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-3">
                            @foreach ($announcements as $i => $announcement)
                                <x-landing-news-card :announcement="$announcement" data-reveal style="transition-delay: {{ $i * 80 }}ms" class="hover:-translate-y-1" />
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        @endif

        @php
            $monthNames = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            $dayInitials = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
            $formatEventDate = fn ($date) => $date->day.' '.$monthNames[$date->month];
        @endphp
        <section id="kalender" class="border-t border-slate-200 bg-slate-50 py-16 sm:py-24">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <h2 data-reveal class="text-center text-2xl font-bold text-slate-900 sm:text-3xl">Kalender Pendidikan</h2>
                <p data-reveal class="mx-auto mt-3 max-w-2xl text-center text-slate-600">Agenda kegiatan pembinaan PPG Karawang Timur sepanjang tahun.</p>

                <div data-reveal class="mt-10 rounded-2xl border border-brand-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="font-bold text-slate-900">Agenda Bulan Ini</h3>
                        <span class="text-sm font-semibold text-brand-600">{{ $monthNames[now()->month] }} {{ now()->year }}</span>
                    </div>
                    @if ($upcomingMonthEvents->isNotEmpty())
                        <ul class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($upcomingMonthEvents as $event)
                                @php $eventTag = $event->social_url ? 'a' : 'div'; @endphp
                                <li>
                                    <{{ $eventTag }} @if ($event->social_url) href="{{ $event->social_url }}" target="_blank" rel="noopener noreferrer" @endif
                                        class="flex h-full items-start gap-3 rounded-xl border border-slate-200 p-3 transition {{ $event->social_url ? 'hover:border-brand-300 hover:bg-brand-50' : '' }}">
                                        <span @class(['flex w-12 shrink-0 flex-col items-center rounded-lg py-1.5 text-center', 'bg-amber-400 text-slate-900' => $event->event_date->isToday(), 'bg-brand-600 text-white' => ! $event->event_date->isToday()])>
                                            <span class="text-lg font-bold leading-none">{{ $event->event_date->day }}</span>
                                            <span class="mt-0.5 text-[10px] font-semibold uppercase">{{ mb_substr($monthNames[$event->event_date->month], 0, 3) }}</span>
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block text-sm font-semibold text-slate-900">{{ $event->title }}</span>
                                            <span class="mt-0.5 block text-xs text-slate-500">{{ $event->event_date->isToday() ? 'Hari ini' : $dayInitials[$event->event_date->dayOfWeekIso - 1].', '.$formatEventDate($event->event_date) }}</span>
                                        </span>
                                    </{{ $eventTag }}>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-3 text-sm text-slate-500">Belum ada agenda lagi hingga akhir bulan ini.</p>
                    @endif
                </div>

                <div class="mt-8 flex items-center justify-center gap-3">
                    <a href="{{ route('landing', ['tahun' => $calendarYear - 1]) }}#kalender" class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-600 transition hover:bg-slate-100" aria-label="Tahun sebelumnya">&lsaquo;</a>
                    <span class="min-w-[5rem] text-center text-lg font-bold text-slate-900">{{ $calendarYear }}</span>
                    <a href="{{ route('landing', ['tahun' => $calendarYear + 1]) }}#kalender" class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-600 transition hover:bg-slate-100" aria-label="Tahun berikutnya">&rsaquo;</a>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach ($calendarMonths as $month)
                        @php
                            $monthEvents = $calendarEvents->filter(fn ($events, $date) => str_starts_with($date, $month->format('Y-m')))->flatten();
                            $day = $month->copy()->startOfWeek(\Illuminate\Support\Carbon::MONDAY);
                            $lastDay = $month->copy()->endOfMonth()->endOfWeek(\Illuminate\Support\Carbon::SUNDAY);
                        @endphp
                        <div @class(['flex flex-col gap-3 rounded-xl border bg-white p-3 sm:flex-row', 'border-brand-300 ring-2 ring-brand-100' => $month->isSameMonth(now()), 'border-slate-200' => ! $month->isSameMonth(now())])>
                            <div class="w-full shrink-0 sm:w-56">
                                <p class="mb-1.5 text-sm font-bold text-slate-900">{{ $monthNames[$month->month] }}</p>
                                <div class="grid grid-cols-7 gap-0.5 text-center text-[11px]">
                                    @foreach ($dayInitials as $index => $initial)
                                        <span class="py-0.5 font-semibold {{ $index === 6 ? 'text-rose-500' : 'text-slate-400' }}">{{ mb_substr($initial, 0, 2) }}</span>
                                    @endforeach
                                    @while ($day->lte($lastDay))
                                        @php
                                            $dayEvents = $calendarEvents->get($day->toDateString());
                                            $inMonth = $day->month === $month->month;
                                        @endphp
                                        <span @if ($inMonth && $dayEvents) title="{{ $dayEvents->pluck('title')->implode(' · ') }}" @endif
                                            @class([
                                                'flex h-6 items-center justify-center rounded-md',
                                                'invisible' => ! $inMonth,
                                                'bg-brand-600 font-semibold text-white' => $inMonth && $dayEvents,
                                                'ring-2 ring-amber-400 font-bold' => $inMonth && $day->isToday(),
                                                'text-rose-500' => $inMonth && ! $dayEvents && $day->isSunday(),
                                                'text-slate-700' => $inMonth && ! $dayEvents && ! $day->isSunday(),
                                            ])>{{ $day->day }}</span>
                                        @php $day->addDay(); @endphp
                                    @endwhile
                                </div>
                            </div>
                            <div class="min-w-0 flex-1 border-t border-slate-100 pt-2 sm:border-l sm:border-t-0 sm:pl-3 sm:pt-0">
                                @if ($monthEvents->isNotEmpty())
                                    <ul class="space-y-1.5">
                                        @foreach ($monthEvents as $event)
                                            <li class="flex gap-2 text-xs">
                                                <span class="w-6 shrink-0 text-right font-bold text-brand-600">{{ $event->event_date->day }}</span>
                                                @if ($event->social_url)
                                                    <a href="{{ $event->social_url }}" target="_blank" rel="noopener noreferrer" class="min-w-0 text-slate-700 hover:text-brand-700 hover:underline">{{ $event->title }}</a>
                                                @else
                                                    <span class="min-w-0 text-slate-700">{{ $event->title }}</span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-xs text-slate-400">Tidak ada agenda.</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="relative overflow-hidden border-t border-slate-200 py-16 sm:py-24">
            <div data-parallax data-speed="0.2" class="pointer-events-none absolute -bottom-24 left-1/2 h-72 w-72 -translate-x-1/2 rounded-full bg-brand-50 blur-3xl"></div>
            <div data-reveal class="relative mx-auto max-w-3xl px-4 text-center sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-slate-900 sm:text-3xl">Siap Memulai?</h2>
                <p class="mt-3 text-slate-600">Masuk menggunakan akun yang telah diberikan oleh pengurus untuk mengakses sistem.</p>
                <a href="{{ route('login') }}" class="mt-6 inline-flex items-center rounded-md bg-brand-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                    Masuk ke Sistem
                </a>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-slate-50 py-6">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-4 text-xs text-slate-500 sm:flex-row sm:px-6 lg:px-8">
            <p>&copy; {{ date('Y') }} PPG Bidang Pendidikan Karawang Timur.</p>
            <a href="https://alfajarlogic.com/" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 transition hover:text-slate-700">
                <img src="{{ asset('images/alfajarlogic-logo.png') }}" alt="Alfajarlogic" class="h-6 w-auto">
                <span>developed by alfajarlogic.com</span>
            </a>
        </div>
    </footer>

    <script>
        document.querySelectorAll('[data-news-carousel]').forEach((carousel) => {
            const stage = carousel.querySelector('[data-carousel-stage]');
            const items = [...carousel.querySelectorAll('[data-carousel-item]')];
            const dots = [...carousel.querySelectorAll('[data-carousel-dot]')];
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let active = 0;
            let timer = null;

            carousel.classList.add('is-3d');
            carousel.querySelector('[data-carousel-controls]').classList.replace('hidden', 'flex');

            const render = () => {
                const isNarrow = window.innerWidth < 640;
                const spacing = items[0].offsetWidth * (isNarrow ? 0.55 : 0.72);
                const count = items.length;

                items.forEach((item, i) => {
                    let offset = i - active;
                    if (offset > count / 2) { offset -= count; }
                    if (offset < -count / 2) { offset += count; }
                    const distance = Math.abs(offset);

                    item.style.transform = `translateX(-50%) translateX(${offset * spacing}px) translateZ(${-distance * 160}px) rotateY(${-offset * (isNarrow ? 20 : 32)}deg)`;
                    item.style.opacity = distance > 2 ? '0' : String(1 - distance * 0.25);
                    item.style.zIndex = String(10 - distance);
                    item.style.visibility = distance > 2 ? 'hidden' : 'visible';
                    item.classList.toggle('is-active', offset === 0);
                    item.setAttribute('aria-hidden', String(offset !== 0));
                    item.querySelector('a, article')?.setAttribute('tabindex', offset === 0 ? '0' : '-1');
                });

                dots.forEach((dot, i) => {
                    dot.classList.toggle('w-6', i === active);
                    dot.classList.toggle('bg-brand-600', i === active);
                    dot.classList.toggle('bg-slate-300', i !== active);
                    dot.setAttribute('aria-current', String(i === active));
                });

                stage.style.height = `${Math.max(...items.map((item) => item.offsetHeight))}px`;
            };

            const goTo = (index) => {
                active = (index + items.length) % items.length;
                render();
            };
            const stop = () => { clearInterval(timer); timer = null; };
            const start = () => {
                if (!reduceMotion && !timer) {
                    timer = setInterval(() => goTo(active + 1), 5000);
                }
            };

            carousel.querySelector('[data-carousel-prev]').addEventListener('click', () => goTo(active - 1));
            carousel.querySelector('[data-carousel-next]').addEventListener('click', () => goTo(active + 1));
            dots.forEach((dot, i) => dot.addEventListener('click', () => goTo(i)));
            items.forEach((item, i) => item.addEventListener('click', () => {
                if (i !== active) {
                    goTo(i);
                }
            }));

            carousel.addEventListener('keydown', (event) => {
                if (event.key === 'ArrowLeft') { goTo(active - 1); }
                if (event.key === 'ArrowRight') { goTo(active + 1); }
            });

            let touchStartX = null;
            stage.addEventListener('touchstart', (event) => { touchStartX = event.touches[0].clientX; stop(); }, { passive: true });
            stage.addEventListener('touchend', (event) => {
                const deltaX = event.changedTouches[0].clientX - touchStartX;
                if (Math.abs(deltaX) > 40) {
                    goTo(active + (deltaX < 0 ? 1 : -1));
                }
                start();
            });

            carousel.addEventListener('mouseenter', stop);
            carousel.addEventListener('mouseleave', start);
            carousel.addEventListener('focusin', stop);
            carousel.addEventListener('focusout', start);
            window.addEventListener('resize', render);
            window.addEventListener('load', render);

            render();
            start();
        });

        (() => {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            document.documentElement.classList.add('js-motion');

            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        setTimeout(() => { entry.target.style.transitionDelay = ''; }, 1000);
                        entry.target.querySelectorAll('[data-count-to]').forEach(countUp);
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });

            const formatNumber = new Intl.NumberFormat('id-ID');
            const countUp = (el) => {
                const target = parseInt(el.dataset.countTo, 10);
                const duration = 1500;
                const start = performance.now();
                const step = (now) => {
                    const progress = Math.min((now - start) / duration, 1);
                    el.textContent = formatNumber.format(Math.round(target * (1 - Math.pow(1 - progress, 3))));
                    if (progress < 1) {
                        requestAnimationFrame(step);
                    }
                };
                requestAnimationFrame(step);
            };

            document.querySelectorAll('[data-count-to]').forEach((el) => { el.textContent = '0'; });
            document.querySelectorAll('[data-reveal]').forEach((el) => revealObserver.observe(el));

            const layers = [...document.querySelectorAll('[data-parallax]')];
            let ticking = false;
            const update = () => {
                layers.forEach((el) => {
                    const sectionTop = el.closest('section').getBoundingClientRect().top;
                    el.style.transform = `translate3d(0, ${-sectionTop * parseFloat(el.dataset.speed)}px, 0)`;
                });
                ticking = false;
            };
            window.addEventListener('scroll', () => {
                if (!ticking) {
                    requestAnimationFrame(update);
                    ticking = true;
                }
            }, { passive: true });
            update();
        })();
    </script>
</body>
</html>
