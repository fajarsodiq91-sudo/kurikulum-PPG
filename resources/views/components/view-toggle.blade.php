@props(['current'])

<div class="inline-flex rounded-lg border border-slate-200 bg-slate-50 p-1 text-sm font-medium">
    @foreach (['carousel' => 'Carousel', 'grid' => 'Grid', 'table' => 'Tabel'] as $view => $label)
        <a href="{{ request()->fullUrlWithQuery(['view' => $view, 'page' => null]) }}"
            @class(['rounded-md px-3 py-1.5 transition', 'bg-white text-slate-900 shadow-sm' => $current === $view, 'text-slate-500 hover:text-slate-800' => $current !== $view])
            @if ($current === $view) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
</div>
