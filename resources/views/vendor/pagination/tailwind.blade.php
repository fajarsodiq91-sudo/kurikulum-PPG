@php
    $buttonBase = 'inline-flex h-9 min-w-9 items-center justify-center rounded-lg px-3 text-sm font-semibold transition';
    $buttonIdle = $buttonBase.' border border-slate-300 bg-white text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700';
    $buttonDisabled = $buttonBase.' cursor-not-allowed border border-slate-200 bg-slate-50 text-slate-300';
@endphp

@if ($paginator->total() > 0)
<nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col items-center justify-between gap-3 sm:flex-row">
    <p class="text-sm text-slate-500">
        @if ($paginator->hasPages())
            Menampilkan <span class="font-semibold text-slate-800">{{ number_format($paginator->firstItem(), 0, ',', '.') }}–{{ number_format($paginator->lastItem(), 0, ',', '.') }}</span>
            dari <span class="font-semibold text-slate-800">{{ number_format($paginator->total(), 0, ',', '.') }}</span> data
        @else
            Menampilkan <span class="font-semibold text-slate-800">{{ number_format($paginator->total(), 0, ',', '.') }}</span> data
        @endif
    </p>

    @if ($paginator->hasPages())
        <div class="flex items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="{{ $buttonDisabled }}" aria-disabled="true" aria-label="Halaman sebelumnya">&lsaquo;<span class="ml-1 hidden sm:inline">Sebelumnya</span></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $buttonIdle }}" aria-label="Halaman sebelumnya">&lsaquo;<span class="ml-1 hidden sm:inline">Sebelumnya</span></a>
            @endif

            <span class="px-2 text-sm text-slate-500 sm:hidden">Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

            <span class="hidden items-center gap-1.5 sm:flex">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="px-1 text-sm text-slate-400" aria-disabled="true">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="{{ $buttonBase }} bg-brand-600 text-white shadow-sm">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="{{ $buttonIdle }}" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $buttonIdle }}" aria-label="Halaman berikutnya"><span class="mr-1 hidden sm:inline">Berikutnya</span>&rsaquo;</a>
            @else
                <span class="{{ $buttonDisabled }}" aria-disabled="true" aria-label="Halaman berikutnya"><span class="mr-1 hidden sm:inline">Berikutnya</span>&rsaquo;</span>
            @endif
        </div>
    @endif
</nav>
@endif
