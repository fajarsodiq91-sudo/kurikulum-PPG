@php
    $assignment = $item->assignments->first();
    $level = $assignment?->level;
    $facts = array_filter([
        'Kelas' => $item->learningClass?->name,
        'Umur' => $item->birth_date ? $item->birth_date->age.' th' : null,
        'Hadir bln ini' => $item->attendances_this_month_count > 0 ? (int) round($item->present_this_month_count / $item->attendances_this_month_count * 100).'%' : null,
    ]);
@endphp
<x-coverflow-card :variant="$variant" :href="route('generus.show', $item)" :name="$item->full_name" :photo="$item->photo ? route('generus.photo', [$item, 'size' => 'card']) : null"
    :accent="match ($level?->code) { 'CB' => 'amber', 'PD' => 'pink', 'PR' => 'emerald', 'RM' => 'sky', 'PN' => 'violet', default => null }" :accent-label="$level?->name"
    :facts="$facts"
    :subtitle="($item->registration_number ? $item->registration_number.' · ' : '').($assignment ? ($assignment->village?->name ?? '-').' / '.($assignment->group?->name ?? '-') : 'Belum ditempatkan')">
    <x-slot:meta><x-badge :color="match ($item->status) { 'active' => 'emerald', 'pindah_sambung' => 'amber', default => 'slate' }">{{ match ($item->status) { 'active' => 'Aktif', 'pindah_sambung' => 'Pindah Sambung', 'married' => 'Sudah Menikah', default => $item->status } }}</x-badge></x-slot:meta>
    @if (\App\Support\Access::can('manage-generus'))
        <a href="{{ route('generus.edit', $item) }}" class="rounded-full border border-white/40 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-white/15">Edit</a>
    @endif
</x-coverflow-card>
