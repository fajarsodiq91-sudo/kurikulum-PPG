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

                    <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-3">
                        @php
                            $platformBadgeColors = [
                                'instagram' => 'bg-pink-600',
                                'facebook' => 'bg-blue-600',
                                'youtube' => 'bg-red-600',
                                'tiktok' => 'bg-slate-900',
                                'link' => 'bg-slate-600',
                            ];
                        @endphp
                        @foreach ($announcements as $i => $announcement)
                            @php
                                $platform = $announcement->socialPlatform();
                                $previewImage = $announcement->previewImageUrl();
                                $cardTag = $platform ? 'a' : 'article';
                            @endphp
                            <{{ $cardTag }}
                                @if ($platform) href="{{ $announcement->social_url }}" target="_blank" rel="noopener noreferrer" @endif
                                data-reveal style="transition-delay: {{ $i * 80 }}ms"
                                class="group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                                <div class="relative">
                                    @if ($previewImage)
                                        <img src="{{ $previewImage }}" alt="{{ $announcement->title }}" class="aspect-video w-full object-cover" loading="lazy">
                                    @else
                                        <div class="flex aspect-video w-full items-center justify-center bg-gradient-to-br from-brand-50 to-brand-100">
                                            <img src="{{ asset('images/logo-ppg-karawang-timur.png') }}" alt="" class="h-16 w-16 object-contain opacity-60">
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
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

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
