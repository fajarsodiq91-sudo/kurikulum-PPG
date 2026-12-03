{{-- Expects: $date (Carbon|null), $staleAfterDays. --}}
@if ($date)
    @php($days = (int) $date->copy()->startOfDay()->diffInDays(now()->startOfDay()))
    <span title="{{ $date->translatedFormat('l, d F Y') }}" class="{{ $days > $staleAfterDays ? 'font-semibold text-amber-600' : 'text-slate-700' }} whitespace-nowrap">
        {{ match (true) { $days === 0 => 'Hari ini', $days === 1 => 'Kemarin', $days <= 30 => $days.' hari lalu', default => $date->format('d/m/Y') } }}
        @if ($days > $staleAfterDays)
            <svg class="-mt-0.5 inline size-3.5" viewBox="0 0 20 20" fill="currentColor" aria-label="Tertinggal"><path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 6a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 6Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
        @endif
    </span>
@else
    <span class="text-slate-400">—</span>
@endif
