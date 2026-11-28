<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login | PPG</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ppg-karawang-timur.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/login-scanner.js'])
    <style>
        @media (prefers-reduced-motion: no-preference) {
            @keyframes login-rise { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
            @keyframes login-zoom { from { transform: scale(1.08); } to { transform: scale(1); } }
            [data-rise] { animation: login-rise .7s ease-out both; }
            [data-zoom] { animation: login-zoom 8s ease-out both; }
        }
    </style>
</head>
<body class="min-h-screen bg-white text-slate-900 antialiased">
    <div class="flex min-h-screen">
        <aside class="relative hidden overflow-hidden bg-brand-950 lg:flex lg:w-1/2 xl:w-3/5">
            @if ($heroImage)
                <div data-zoom class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ $heroImage }}')"></div>
                <div class="absolute inset-0 bg-gradient-to-br from-brand-950/90 via-brand-900/75 to-brand-700/50"></div>
            @else
                <div class="absolute inset-0 bg-gradient-to-br from-brand-950 via-brand-900 to-brand-700"></div>
                <div class="absolute -top-32 -right-32 h-96 w-96 rounded-full bg-brand-500/30 blur-3xl"></div>
                <div class="absolute -bottom-40 -left-24 h-[28rem] w-[28rem] rounded-full bg-brand-400/20 blur-3xl"></div>
            @endif

            <div class="relative flex w-full flex-col justify-between p-12 text-white xl:p-16">
                <a href="{{ route('landing') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-ppg-karawang-timur.png') }}" alt="Logo PPG Karawang Timur" class="h-12 w-12 rounded-full bg-white/90 object-contain p-1">
                    <div>
                        <p class="text-sm font-bold tracking-wide">PPG Bidang Pendidikan</p>
                        <p class="text-xs text-brand-100/80">Karawang Timur</p>
                    </div>
                </a>

                <div data-rise class="max-w-lg">
                    <h2 class="text-4xl font-bold leading-tight xl:text-5xl">
                        Bersama membina <span class="text-brand-300">generus</span> yang berilmu dan berakhlaq.
                    </h2>
                    <p class="mt-5 text-base leading-relaxed text-brand-50/85">
                        Kelola kurikulum, kegiatan pembinaan, evaluasi, dan komunikasi dengan orang tua dalam satu sistem terpadu.
                    </p>
                </div>

                <p class="text-xs text-brand-100/70">&copy; {{ date('Y') }} PPG Bidang Pendidikan Karawang Timur</p>
            </div>
        </aside>

        <main class="flex flex-1 items-center justify-center bg-slate-50 px-4 py-10 sm:px-6 lg:bg-white">
            <div data-rise class="w-full max-w-md">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60 sm:p-8 lg:border-0 lg:p-0 lg:shadow-none">
                    <a href="{{ route('landing') }}" class="mb-8 flex items-center gap-3 lg:hidden">
                        <img src="{{ asset('images/logo-ppg-karawang-timur.png') }}" alt="Logo PPG Karawang Timur" class="h-12 w-12 object-contain">
                        <div>
                            <p class="text-sm font-bold text-slate-800">PPG Karawang Timur</p>
                            <p class="text-xs text-slate-500">Bidang Pendidikan</p>
                        </div>
                    </a>

                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Selamat datang kembali</h1>
                    <p class="mt-2 text-sm text-slate-500">Masuk untuk melanjutkan ke sistem.</p>

                    @if (session('success'))
                        <div class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-6 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
                        @csrf
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700" for="login">Email atau Nomor Induk</label>
                            <input id="login" name="login" type="text" value="{{ old('login') }}" required autocomplete="username"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 transition focus:border-brand-500 focus:outline-none focus:ring-4 focus:ring-brand-100">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700" for="password">Password</label>
                            <div class="relative">
                                <input id="password" name="password" type="password" required autocomplete="current-password"
                                    class="w-full rounded-lg border border-slate-300 py-2.5 pl-3.5 pr-11 transition focus:border-brand-500 focus:outline-none focus:ring-4 focus:ring-brand-100">
                                <button type="button" data-password-toggle aria-controls="password" aria-label="Tampilkan password" aria-pressed="false" class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-500 hover:text-slate-700">
                                    <svg data-icon-show xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    <svg data-icon-hide xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="hidden h-5 w-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="w-full rounded-lg bg-brand-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-brand-600/25 transition hover:-translate-y-0.5 hover:bg-brand-700 hover:shadow-brand-700/30">
                            Masuk
                        </button>
                    </form>

                    <div class="mt-6 flex items-center gap-3">
                        <span class="h-px flex-1 bg-slate-200"></span>
                        <span class="text-xs font-medium text-slate-400">atau masuk dengan</span>
                        <span class="h-px flex-1 bg-slate-200"></span>
                    </div>

                    <a href="{{ route('login.google') }}" class="mt-4 flex w-full items-center justify-center gap-2 rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                        <svg class="h-5 w-5" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M23.52 12.27c0-.82-.07-1.42-.22-2.04H12v4.07h6.6c-.13 1.09-.86 2.73-2.47 3.84l-.02.15 3.59 2.78.25.02c2.28-2.1 3.57-5.2 3.57-8.82z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.9l-3.82-2.95c-1.02.71-2.4 1.21-4.11 1.21-3.15 0-5.82-2.09-6.78-5h-3.96v2.52C2.81 21.3 7 24 12 24z"/>
                            <path fill="#FBBC05" d="M5.22 14.36A7.4 7.4 0 0 1 4.8 12c0-.82.14-1.62.39-2.36V7.12H1.24A11.9 11.9 0 0 0 0 12c0 1.92.46 3.74 1.24 5.88z"/>
                            <path fill="#EA4335" d="M12 4.75c2.25 0 3.77.97 4.63 1.78l3.38-3.3C17.94 1.2 15.24 0 12 0 7 0 2.81 2.7 1.24 6.12l3.96 3.07c.96-2.91 3.63-4.44 6.8-4.44z"/>
                        </svg>
                        Google
                    </a>

                    <div class="mt-3"
                        data-login-scanner
                        data-rfid-url="{{ route('login.rfid') }}"
                        data-face-url="{{ route('login.face') }}"
                        data-model-url="{{ asset('models/face-api') }}">
                        <div class="grid grid-cols-3 gap-2">
                            @foreach ([
                                ['mode' => 'qr', 'label' => 'Scan QR', 'path' => 'M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5ZM6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z'],
                                ['mode' => 'rfid', 'label' => 'Scan RFID', 'path' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z'],
                                ['mode' => 'face', 'label' => 'Scan Wajah', 'path' => 'M15.182 15.182a4.5 4.5 0 0 1-6.364 0M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z'],
                            ] as $scanMode)
                                <button type="button" data-login-mode="{{ $scanMode['mode'] }}" aria-pressed="false"
                                    class="flex flex-col items-center gap-1.5 rounded-lg border border-slate-300 px-2 py-3 text-xs font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50 aria-pressed:border-brand-950 aria-pressed:hover:bg-brand-900">
                                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $scanMode['path'] }}" />
                                    </svg>
                                    {{ $scanMode['label'] }}
                                </button>
                            @endforeach
                        </div>
                        <div data-login-pane="qr" class="mt-3 hidden"><div id="login-qr-reader" class="overflow-hidden rounded-lg"></div></div>
                        <div data-login-pane="rfid" class="mt-3 hidden">
                            <input data-login-rfid-input type="text" autocomplete="off" aria-label="Pembaca RFID" placeholder="Tempelkan kartu..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div data-login-pane="face" class="mt-3 hidden">
                            <video data-login-video class="w-full rounded-lg bg-slate-900" playsinline muted></video>
                        </div>
                        <p data-login-message role="status" aria-live="polite" class="mt-3 hidden rounded-lg border p-3 text-sm"></p>
                    </div>

                    <div class="mt-8 flex items-center justify-between text-sm">
                        <a href="{{ route('landing') }}" class="font-medium text-slate-500 transition hover:text-slate-800">&larr; Beranda</a>
                        <a href="{{ route('dashboard') }}" class="font-semibold text-brand-600 transition hover:text-brand-700">Masuk sebagai Tamu</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
            const input = document.getElementById(toggle.getAttribute('aria-controls'));

            toggle.addEventListener('click', () => {
                const isVisible = input.type === 'text';

                input.type = isVisible ? 'password' : 'text';
                toggle.setAttribute('aria-pressed', String(!isVisible));
                toggle.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
                toggle.querySelector('[data-icon-show]').classList.toggle('hidden', !isVisible);
                toggle.querySelector('[data-icon-hide]').classList.toggle('hidden', isVisible);
            });
        });
    </script>
</body>
</html>
