<header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-3 border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:h-20 sm:px-6 lg:px-8">
    <div class="flex min-w-0 items-center gap-3">
        <button type="button" class="-ml-1 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 lg:hidden" data-sidebar-toggle aria-controls="app-sidebar" aria-expanded="false" aria-label="Buka menu">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" /></svg>
        </button>
        <div class="min-w-0">
            <p class="hidden text-xs font-semibold uppercase tracking-[0.16em] text-slate-400 sm:block">Pendidikan PPG Karawang Timur</p>
            <h1 class="truncate text-base font-bold text-slate-900 sm:mt-1 sm:text-lg">@yield('page-title', 'Dashboard')</h1>
        </div>
    </div>

    <div class="relative">
        <button type="button" class="flex items-center gap-3 rounded-lg px-2 py-1.5 transition hover:bg-slate-100" data-profile-toggle aria-haspopup="true" aria-expanded="false" aria-controls="profile-menu">
            <div class="hidden text-right sm:block">
                <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name ?? 'Tamu' }}</p>
                <p class="text-xs text-slate-500">{{ \App\Support\Access::currentRoleLabel() }}</p>
            </div>
            <div class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full bg-brand-900 sm:h-10 sm:w-10 text-sm font-bold text-white" aria-hidden="true">
                @if (auth()->user()?->photo)
                    <img src="{{ route('users.photo', auth()->user()) }}" alt="{{ auth()->user()->name }}" class="h-full w-full object-cover">
                @else
                    {{ str(auth()->user()->name ?? 'Tamu')->substr(0, 1)->upper() }}
                @endif
            </div>
        </button>

        <div id="profile-menu" class="absolute right-0 top-full z-30 mt-2 hidden w-52 rounded-xl border border-slate-200 bg-white p-2 shadow-lg" data-profile-menu>
            <div class="px-3 py-2 sm:hidden">
                <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name ?? 'Tamu' }}</p>
                <p class="text-xs text-slate-500">{{ \App\Support\Access::currentRoleLabel() }}</p>
            </div>
            @auth
                <a href="{{ route('profile.edit') }}" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-slate-600 transition hover:bg-slate-100">Edit profil</a>
                <a href="{{ route('password.edit') }}" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-slate-600 transition hover:bg-slate-100">Ganti password</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm text-slate-600 transition hover:bg-slate-100">Keluar dari sistem</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-amber-600 transition hover:bg-amber-50">Masuk untuk akses penuh</a>
            @endauth
        </div>
    </div>
</header>