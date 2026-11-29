<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <nav class="flex items-center gap-2 text-sm" aria-label="Breadcrumb">
        <a href="{{ route('dashboard') }}" class="font-medium text-slate-500 hover:text-slate-900">Dashboard</a>
        @hasSection('breadcrumb')
            <span class="text-slate-300">/</span>
            <span class="font-semibold text-slate-900">@yield('breadcrumb')</span>
        @endif
    </nav>
    @hasSection('page-actions')
        <div class="flex flex-wrap items-center gap-3">
            @yield('page-actions')
        </div>
    @endif
</div>
