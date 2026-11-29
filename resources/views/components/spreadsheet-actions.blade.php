@props(['exportUrl' => null, 'importUrl' => null, 'info' => null, 'importForm' => null])

@php
    $info ??= $importUrl
        ? 'Export data ke XLSX, ubah di Excel, lalu import kembali dengan file yang sama. Data dengan kunci yang sama akan diperbarui, yang baru ditambahkan.'
        : 'Export data ke XLSX untuk dicetak atau dibagikan. Data ini dihitung/dibuat otomatis oleh sistem sehingga tidak dapat diimpor kembali.';
@endphp

@if ($exportUrl || $importUrl)
<div {{ $attributes->merge(['class' => 'flex items-center gap-2']) }}>
    @if ($exportUrl)
        <a href="{{ $exportUrl }}" title="Unduh data sebagai file Excel (XLSX)"
            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75v11.5m0 0 4.25-4.25M12 15.25 7.75 11M4.5 15.75v2.5c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2v-2.5" /></svg>
            Export
        </a>
    @endif

    @if ($importUrl && $importForm)
        <button type="button" title="Unggah file Excel (XLSX) untuk menambah atau memperbarui data" data-spreadsheet-import-trigger-for="{{ $importForm }}"
            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-amber-300 hover:bg-amber-50 hover:text-amber-700">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15.25V3.75m0 0L7.75 8M12 3.75 16.25 8M4.5 15.75v2.5c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2v-2.5" /></svg>
            Import
        </button>
    @elseif ($importUrl)
        <form method="POST" action="{{ $importUrl }}" enctype="multipart/form-data" data-spreadsheet-import>
            @csrf
            <input name="file" type="file" accept=".xlsx" required class="hidden" data-spreadsheet-import-file>
            <button type="button" title="Unggah file Excel (XLSX) untuk menambah atau memperbarui data" data-spreadsheet-import-trigger
                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-amber-300 hover:bg-amber-50 hover:text-amber-700">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15.25V3.75m0 0L7.75 8M12 3.75 16.25 8M4.5 15.75v2.5c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2v-2.5" /></svg>
                Import
            </button>
        </form>
    @endif

    @if ($info)
        <span class="group relative">
            <button type="button" aria-label="Keterangan export dan import" class="flex h-8 w-8 items-center justify-center rounded-full text-slate-400 transition hover:bg-slate-100 hover:text-slate-600 focus:bg-slate-100 focus:text-slate-600 focus:outline-none">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25 11.3 11.2a.75.75 0 0 1 1.06.85l-.7 2.9a.75.75 0 0 0 1.06.85l.04-.02M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.01v.01H12v-.01Z" /></svg>
            </button>
            <span role="tooltip" class="invisible absolute right-0 top-full z-30 mt-2 w-72 rounded-lg bg-slate-900 p-3 text-xs leading-relaxed text-white opacity-0 shadow-lg transition group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
                {{ $info }}
            </span>
        </span>
    @endif
</div>
@endif
