@extends('layouts.app')

@section('title', 'Presensi KBM')
@section('page-title', 'Presensi KBM')
@section('breadcrumb', 'KBM / Presensi')

@section('content')
    <x-filter-bar :action="route('session-attendances.index')" :export-url="route('session-attendances.export')" :import-url="\App\Support\Access::can('manage-learning-attendance') ? route('session-attendances.import') : null" search-placeholder="Cari nama generus...">
            <x-filter-select name="status_hadir" label="Status" :options="$statuses" />
            <x-filter-select name="metode" label="Metode" :options="['manual' => 'Manual', 'qr' => 'QR', 'rfid' => 'RFID', 'face' => 'Wajah']" />
    </x-filter-bar>

        <div class="grid gap-6 lg:grid-cols-[minmax(18rem,0.8fr)_minmax(0,1.5fr)]">
            @if (\App\Support\Access::can('manage-learning-attendance'))
            <div class="rounded-xl bg-white p-6 shadow-sm border border-slate-200">
                <h2 class="text-xl font-semibold mb-4">Tambah Presensi</h2>
                <form method="POST" action="{{ route('session-attendances.store') }}">
                    @csrf
                    @include('session-attendances.partials.fields', ['attendance' => null])

                    <button type="submit" class="w-full rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">Simpan</button>
                </form>
            </div>
            @endif

            <div class="min-w-0 rounded-xl bg-white p-6 shadow-sm border border-slate-200">
                <h2 class="text-xl font-semibold mb-4">Daftar Presensi</h2>
                <div class="overflow-auto sm:max-h-[70vh]">
                    <table class="data-table min-w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200">
                                <th class="py-3 pr-4">Sesi</th>
                                <th class="py-3 pr-4">Generus</th>
                                <th class="py-3 pr-4">Status</th>
                                <th class="py-3"><span class="sr-only">Aksi</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $attendance)
                                <tr class="border-b border-slate-100">
                                    <td class="py-3 pr-4" data-primary>{{ $attendance->learningSession?->session_date ?? '-' }}</td>
                                    <td class="py-3 pr-4" data-label="Generus">{{ $attendance->generus?->full_name ?? '-' }}</td>
                                    <td class="py-3 pr-4" data-label="Status">{{ $attendance->status }}</td>
                                    <td class="py-3 text-right" data-actions>@if (\App\Support\Access::can('manage-learning-attendance'))<x-action-icon :href="route('session-attendances.edit', $attendance)" label="Edit" color="amber"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg></x-action-icon>@endif</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4"><x-empty-state filterable title="Belum ada presensi." class="border-none bg-transparent" /></td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $attendances->links() }}</div>
            </div>
        </div>
    </div>
@endsection
