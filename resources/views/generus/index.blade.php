@extends('layouts.app')

@section('title', 'Data Generus')
@section('page-title', 'Data Generus')
@section('breadcrumb', 'Generus / Data Generus')

@section('content')

    <x-filter-bar :action="route('generus.index')"
        :export-url="auth()->check() && \App\Support\Access::can('view-generus', 'manage-generus') ? route('generus.export') : null"
        :import-url="auth()->check() && \App\Support\Access::can('manage-generus') ? route('generus.import') : null"
        spreadsheet-info="Export database generus ke XLSX. Untuk import, gunakan file XLSX hasil export aplikasi ini agar kode master wilayah dapat dipetakan dengan benar." search-placeholder="Cari nama atau nomor induk...">
        <x-slot:actions>
            @if (auth()->check() && \App\Support\Access::can('manage-generus'))
                <a href="{{ route('generus.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">+ Tambah Generus</a>
            @endif
        </x-slot:actions>
        <x-filter-select name="status" label="Status" :options="['active' => 'Aktif', 'pindah_sambung' => 'Pindah Sambung', 'married' => 'Sudah Menikah']" />
        @if ($canFilterMine)
            <x-filter-select name="mine" label="Tampilkan" placeholder="Semua Generus Kelompok" :options="['1' => 'Murid Saya']" />
        @endif
    </x-filter-bar>

    <section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-950">Daftar Generus</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $generus->total() }} data terdaftar.</p>
            </div>
            <x-view-toggle :current="$listView" />
        </div>
        @if ($listView === 'carousel')
            @if ($generus->isEmpty())
                <x-empty-state filterable title="Belum ada data generus" description="Tambahkan generus pertama untuk mulai mengelola pembinaan." class="mt-5" />
            @else
                <x-coverflow label="Daftar Generus" class="mt-5">
                    @foreach ($generus as $item)
                        @php($assignment = $item->assignments->first())
                        <x-coverflow-card :href="route('generus.show', $item)" :name="$item->full_name" :photo="$item->photo ? route('generus.photo', $item) : null"
                            :subtitle="($item->registration_number ? $item->registration_number.' · ' : '').($assignment ? ($assignment->village?->name ?? '-').' / '.($assignment->group?->name ?? '-') : 'Belum ditempatkan')">
                            <x-slot:meta><x-badge :color="match ($item->status) { 'active' => 'emerald', 'pindah_sambung' => 'amber', default => 'slate' }">{{ match ($item->status) { 'active' => 'Aktif', 'pindah_sambung' => 'Pindah Sambung', 'married' => 'Sudah Menikah', default => $item->status } }}</x-badge></x-slot:meta>
                            @if (\App\Support\Access::can('manage-generus'))
                                <a href="{{ route('generus.edit', $item) }}" class="rounded-full border border-white/40 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-white/15">Edit</a>
                            @endif
                        </x-coverflow-card>
                    @endforeach
                </x-coverflow>
            @endif
        @else
        <div class="mt-5 overflow-auto sm:max-h-[70vh] sm:rounded-xl sm:border sm:border-slate-200">
            <table class="data-table min-w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="py-3 pl-4 pr-4 font-semibold">Nomor Induk</th>
                        <th class="py-3 pr-4 font-semibold">Nama</th>
                        <th class="py-3 pr-4 font-semibold">Status</th>
                        <th class="py-3 pr-4 font-semibold">Penempatan</th>
                        <th class="py-3 pr-4 font-semibold"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($generus as $item)
                        <tr class="border-b border-slate-100 last:border-0">
                            <td class="py-3 pl-4 pr-4 text-slate-600" data-label="Nomor Induk">{{ $item->registration_number }}</td>
                            <td class="py-3 pr-4" data-primary><a href="{{ route('generus.show', $item) }}" class="font-medium text-slate-900 hover:text-amber-600">{{ $item->full_name }}</a></td>
                            <td class="py-3 pr-4" data-label="Status"><x-badge :color="match ($item->status) { 'active' => 'emerald', 'pindah_sambung' => 'amber', default => 'slate' }">{{ match ($item->status) { 'active' => 'Aktif', 'pindah_sambung' => 'Pindah Sambung', 'married' => 'Sudah Menikah', default => $item->status } }}</x-badge></td>
                            <td class="py-3 pr-4" data-label="Penempatan">
                                <div>
                                @foreach($item->assignments as $assignment)
                                    <div class="text-xs leading-6 text-slate-600">
                                        {{ $assignment->region?->name ?? '-' }} / {{ $assignment->village?->name ?? '-' }} / {{ $assignment->group?->name ?? '-' }}
                                    </div>
                                @endforeach
                                @if ($item->assignments->isEmpty())
                                    <span class="text-xs text-slate-400">Belum ditempatkan</span>
                                @endif
                                </div>
                            </td>
                            <td class="py-3 pr-4 text-right whitespace-nowrap" data-actions>
                                <x-action-icon :href="route('generus.show', $item)" label="Detail" color="slate"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg></x-action-icon>
                                @if (\App\Support\Access::can('manage-generus'))
                                    <x-action-icon :href="route('generus.edit', $item)" label="Edit" color="amber"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg></x-action-icon>
                                    <x-action-icon :href="route('generus.id-card', $item)" label="ID Card" color="slate"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0ZM3.75 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109" /></svg></x-action-icon>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10"><x-empty-state filterable title="Belum ada data generus" description="Tambahkan generus pertama untuk mulai mengelola pembinaan." class="border-none bg-transparent">@if (auth()->check() && \App\Support\Access::can('manage-generus'))<a href="{{ route('generus.create') }}" class="inline-flex items-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-700">+ Tambah Generus</a>@endif</x-empty-state></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @endif
        <div class="mt-4">{{ $generus->links() }}</div>
    </section>
@endsection
