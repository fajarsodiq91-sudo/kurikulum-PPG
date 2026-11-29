@extends('layouts.app')

@section('title', 'Detail Generus')
@section('page-title', 'Detail Generus')
@section('breadcrumb', 'Generus / Detail Generus')

@section('content')
    @php
        $statusLabel = match ($generus->status) { 'active' => 'Aktif', 'pindah_sambung' => 'Pindah Sambung', 'married' => 'Sudah Menikah', default => $generus->status };
        $statusColor = match ($generus->status) { 'active' => 'emerald', 'pindah_sambung' => 'amber', default => 'slate' };
        $currentAssignment = $generus->assignments->first(fn ($assignment) => $assignment->ended_at === null);
        $placementLabel = fn ($assignment) => collect([$assignment->region?->name, $assignment->village?->name, $assignment->group?->name])->filter()->implode(' / ') ?: '-';
        $formatDate = fn ($date) => $date ? \Illuminate\Support\Carbon::parse($date)->translatedFormat('d M Y') : null;
        $detailGroups = [
            'Data Diri' => [
                'Nomor Induk' => $generus->registration_number,
                'Nomor Data' => $generus->record_number,
                'NIS' => $generus->nis,
                'Jenis Kelamin' => $generus->gender ? ucfirst($generus->gender) : null,
                'Tempat Lahir' => $generus->birth_place,
                'Tanggal Lahir' => $generus->birth_date?->translatedFormat('d F Y'),
                'Anak Ke' => $generus->birth_order,
                'Jumlah Saudara' => $generus->sibling_count,
            ],
            'Orang Tua' => [
                'Nama Ayah' => $generus->father_name,
                'Pekerjaan Ayah' => $generus->father_occupation,
                'Nama Ibu' => $generus->mother_name,
                'Pekerjaan Ibu' => $generus->mother_occupation,
                'Nomor WhatsApp' => $generus->phone_number,
            ],
            'Pendidikan' => [
                'Madrasah' => $generus->school_name,
                'Kelas Sekolah' => $generus->schoolGrade?->name,
                'Kelas KBM' => $generus->learningClass?->name,
            ],
        ];
    @endphp

    @section('page-actions')
        <a href="{{ route('generus.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Kembali ke data</a>
    @endsection

    <section class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="h-20 bg-gradient-to-r from-brand-900 via-brand-700 to-brand-500 sm:h-24"></div>
        <div class="flex flex-col gap-5 px-6 pb-6 sm:flex-row sm:items-end sm:justify-between">
            <div class="-mt-12 flex flex-col items-start gap-4 sm:flex-row sm:items-end">
                @if ($photoDataUri = $generus->photoDataUri())
                    <img src="{{ $photoDataUri }}" alt="Foto {{ $generus->full_name }}" class="h-28 w-24 shrink-0 rounded-xl bg-white object-cover shadow-md ring-4 ring-white">
                @else
                    <span class="flex h-24 w-24 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-3xl font-bold text-brand-600 shadow-md ring-4 ring-white" aria-hidden="true">{{ str($generus->full_name)->substr(0, 1)->upper() }}</span>
                @endif
                <div class="min-w-0">
                    <p class="font-mono text-xs text-slate-500">{{ $generus->registration_number }}</p>
                    <h2 class="mt-0.5 text-2xl font-bold tracking-tight text-slate-950">{{ $generus->full_name }}</h2>
                    <div class="mt-2 flex flex-wrap items-center gap-2">
                        <x-badge :color="$statusColor">{{ $statusLabel }}</x-badge>
                        @if ($generus->transfer_destination)
                            <span class="text-xs text-slate-500">Tujuan: {{ $generus->transfer_destination === 'external' ? 'Luar daerah' : 'Daerah terdaftar' }}</span>
                        @endif
                    </div>
                </div>
            </div>

            @if (\App\Support\Access::can('manage-generus'))
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('generus.edit', $generus) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                        Edit
                    </a>
                    <a href="{{ route('generus.id-card', $generus) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0ZM3.75 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109" /></svg>
                        ID Card
                    </a>
                    <form method="POST" action="{{ route('generus.destroy', $generus) }}" onsubmit="return confirm(@js('Hapus generus '.$generus->full_name.'? Data dapat dipulihkan oleh administrator database.'))">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-white px-4 py-2.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-50">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                            Hapus
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <dl class="grid grid-cols-1 divide-y divide-slate-100 border-t border-slate-100 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <div class="px-6 py-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Penempatan Saat Ini</dt>
                <dd class="mt-1 text-sm font-medium text-slate-800">{{ $currentAssignment ? $placementLabel($currentAssignment) : 'Belum ditempatkan' }}</dd>
            </div>
            <div class="px-6 py-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Kelas KBM</dt>
                <dd class="mt-1 text-sm font-medium text-slate-800">{{ $generus->learningClass?->name ?? '-' }}</dd>
            </div>
            <div class="px-6 py-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Umur</dt>
                <dd class="mt-1 text-sm font-medium text-slate-800">{{ $generus->birth_date ? $generus->birth_date->age.' tahun' : '-' }}</dd>
            </div>
        </dl>
    </section>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
        <div class="flex flex-col gap-6">
            @foreach ($detailGroups as $groupLabel => $fields)
                <x-card>
                    <h3 class="font-bold text-slate-950">{{ $groupLabel }}</h3>
                    <dl class="mt-4 grid gap-x-6 gap-y-4 sm:grid-cols-2">
                        @foreach ($fields as $label => $value)
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $label }}</dt>
                                <dd class="mt-1 text-sm text-slate-800">{{ filled($value) ? $value : '-' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </x-card>
            @endforeach

            @if (filled($generus->notes))
                <x-card>
                    <h3 class="font-bold text-slate-950">Catatan</h3>
                    <p class="mt-3 whitespace-pre-line text-sm text-slate-700">{{ $generus->notes }}</p>
                </x-card>
            @endif
        </div>

        <x-card class="self-start">
            <h3 class="font-bold text-slate-950">Riwayat Penempatan</h3>
            @if ($generus->assignments->isNotEmpty())
                <ol class="mt-5 space-y-0">
                    @foreach ($generus->assignments as $assignment)
                        @php $isCurrent = $assignment->ended_at === null; @endphp
                        <li class="relative pb-6 pl-7 last:pb-0">
                            @unless ($loop->last)
                                <span class="absolute left-[7px] top-4 h-full w-px bg-slate-200" aria-hidden="true"></span>
                            @endunless
                            <span @class([
                                'absolute left-0 top-1 h-[15px] w-[15px] rounded-full ring-4',
                                'bg-emerald-500 ring-emerald-100' => $isCurrent,
                                'bg-slate-300 ring-slate-100' => ! $isCurrent,
                            ]) aria-hidden="true"></span>
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-semibold text-slate-900">{{ $placementLabel($assignment) }}</p>
                                @if ($isCurrent)
                                    <x-badge color="emerald">Saat ini</x-badge>
                                @endif
                            </div>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ $assignment->level?->name ?? 'Jenjang -' }} ·
                                {{ $formatDate($assignment->assigned_at) ?? '?' }} – {{ $formatDate($assignment->ended_at) ?? 'sekarang' }}
                            </p>
                            @if (filled($assignment->notes))
                                <p class="mt-1 text-xs text-slate-600">{{ $assignment->notes }}</p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            @else
                <x-empty-state class="mt-4 border-none bg-transparent" title="Belum ada riwayat penempatan" />
            @endif
        </x-card>
    </div>
@endsection
