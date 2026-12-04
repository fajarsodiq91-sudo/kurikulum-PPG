@php
    $facts = [
        'Murid binaan' => $teacher->students_count,
        'Mengampu' => $teacher->classGrades->isEmpty() ? 'Semua kelas' : \Illuminate\Support\Str::limit($teacher->classGrades->pluck('name')->implode(', '), 28),
    ];
@endphp
<x-coverflow-card :variant="$variant" :href="\App\Support\Access::can('manage-teachers') ? route('teachers.edit', $teacher) : null" link-label="Edit" :name="$teacher->name" :photo="$teacher->photo ? route('teachers.photo', $teacher) : null"
    :facts="$facts"
    :subtitle="($teacher->registration_number ? $teacher->registration_number.' · ' : '').($teacher->village?->name ?? '-').' / '.($teacher->group?->name ?? '-')">
    <x-slot:meta><x-badge :color="$teacher->status === 'active' ? 'emerald' : 'slate'">{{ $teacher->status === 'active' ? 'Aktif' : 'Nonaktif' }}</x-badge></x-slot:meta>
    @if (\App\Support\Access::can('manage-teachers'))
        <a href="{{ route('teachers.id-card', $teacher) }}" class="rounded-full border border-white/40 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-white/15">ID Card</a>
    @endif
</x-coverflow-card>
