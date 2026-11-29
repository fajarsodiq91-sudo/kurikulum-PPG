{{--
    GET search/filter form. Expects: $action (route url).
    Optional: $searchName (default 'q'), $searchLabel, $searchPlaceholder.
    Slot: additional <x-filter-select> fields rendered next to the search box.
    Named slot `actions`: page buttons (e.g. "+ Tambah") shown at the right end of the row.
--}}
@props([
    'action',
    'searchName' => 'q',
    'searchLabel' => 'Cari',
    'searchPlaceholder' => 'Cari...',
    'exportUrl' => null,
    'importUrl' => null,
    'spreadsheetInfo' => null,
])

@php
    $importFormId = $importUrl ? 'spreadsheet-import-'.substr(md5($importUrl), 0, 8) : null;
@endphp

<div class="mb-6">
<form method="GET" action="{{ $action }}" data-filter-bar class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">
    <div class="flex flex-wrap items-center gap-2">
        <div class="relative min-w-[14rem] flex-1">
            <label class="sr-only" for="{{ $searchName }}">{{ $searchLabel }}</label>
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" /></svg>
            <input id="{{ $searchName }}" name="{{ $searchName }}" type="search" value="{{ request($searchName) }}" placeholder="{{ $searchPlaceholder }}" autocomplete="off" data-filter-search
                class="h-11 w-full rounded-lg border border-slate-300 pl-9 pr-3 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-100">
        </div>

        @php
            $hasSpreadsheet = $exportUrl || $importUrl;
            $hasActions = isset($actions) && $actions->isNotEmpty();
        @endphp
        @if ($hasSpreadsheet || $hasActions)
            <div class="flex items-center gap-2 sm:order-last sm:ml-auto">
                @if ($hasSpreadsheet)
                    <x-spreadsheet-actions class="sm:border-l sm:border-slate-200 sm:pl-3" :export-url="$exportUrl" :import-url="$importUrl" :import-form="$importFormId" :info="$spreadsheetInfo" />
                @endif
                {{ $actions ?? '' }}
            </div>
        @endif

        @if ($slot->isNotEmpty())
            <button type="button" data-filter-toggle aria-expanded="false" class="inline-flex h-11 items-center gap-2 rounded-lg border border-slate-300 px-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 sm:hidden">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18M6 12h12M10 19h4" /></svg>
                Filter
                <span data-filter-count class="hidden rounded-full bg-brand-600 px-1.5 text-xs text-white"></span>
            </button>

            <div data-filter-fields class="hidden w-full flex-wrap items-center gap-2 sm:flex sm:w-auto">
                {{ $slot }}
            </div>
        @endif

        <button type="submit" data-filter-submit class="h-11 rounded-lg bg-brand-600 px-4 text-sm font-semibold text-white transition hover:bg-brand-700">Terapkan</button>
        <a href="{{ $action }}" data-filter-reset class="inline-flex h-11 items-center rounded-lg px-3 text-sm font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-800">Reset</a>
    </div>

    <div data-filter-chips class="mt-3 hidden flex-wrap items-center gap-2"></div>
</form>

@if ($importUrl)
    <form id="{{ $importFormId }}" method="POST" action="{{ $importUrl }}" enctype="multipart/form-data" data-spreadsheet-import class="hidden">
        @csrf
        <input name="file" type="file" accept=".xlsx" required data-spreadsheet-import-file>
    </form>
@endif
</div>
