{{-- Export/import XLSX bar. Expects: $exportUrl, $importUrl (omit or pass null to hide import, e.g. for auto-computed data). The exported file doubles as the import template. --}}
<x-spreadsheet-actions class="mb-4 justify-end" :export-url="$exportUrl" :import-url="$importUrl ?? null"
    :info="($importUrl ?? null)
        ? 'Export data ke XLSX, ubah di Excel, lalu import kembali dengan file yang sama. Data dengan kunci yang sama akan diperbarui, yang baru ditambahkan.'
        : 'Export data ke XLSX untuk dicetak atau dibagikan. Data ini dihitung/dibuat otomatis oleh sistem sehingga tidak dapat diimpor kembali.'" />
