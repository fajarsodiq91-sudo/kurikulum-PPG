{{-- Expects: $result ('lancar' | 'ulang' | null). --}}
@if ($result === 'lancar')
    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200 ring-inset"><span class="size-1.5 rounded-full bg-emerald-500"></span>Lancar</span>
@elseif ($result === 'ulang')
    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-amber-200 ring-inset"><span class="size-1.5 rounded-full bg-amber-500"></span>Ulang</span>
@else
    <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-500">Belum ada</span>
@endif
