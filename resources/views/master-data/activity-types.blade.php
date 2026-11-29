@extends('layouts.app')

@section('title', 'Master Data Tipe Kegiatan')
@section('page-title', 'Master Data Tipe Kegiatan')
@section('breadcrumb', 'Master Data / Tipe Kegiatan')

@php
    $inputClass = 'w-full rounded-lg border border-slate-300 px-3 py-2 text-sm';
    $canManage = \App\Support\Access::can('manage-master-data');
@endphp

@section('content')
    <section class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h3 class="text-lg font-bold text-slate-950">Tipe Kegiatan</h3>
        <p class="mt-1 text-sm text-slate-500">Pilihan tipe pada Jadwal Program. Tipe yang dinonaktifkan tidak muncul lagi di form, tetapi jadwal lama yang memakainya tetap tampil dengan namanya.</p>

        @if ($canManage)
            <form method="POST" action="{{ route('master-data.activity-types.store') }}" class="mt-4">
                @csrf
                <div class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_8rem]">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600" for="name">Nama tipe</label>
                        <input class="{{ $inputClass }}" id="name" name="name" value="{{ old('name') }}" placeholder="misal: Munaqosah, Kemah, Pengajian" required>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600" for="sort_order">Urutan</label>
                        <input class="{{ $inputClass }}" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $activityTypes->max('sort_order') + 1) }}" required>
                    </div>
                </div>
                <button class="mt-4 rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Tambah Tipe</button>
            </form>
        @endif

        <div class="mt-5 space-y-2 text-sm">
            @forelse ($activityTypes as $type)
                @php $usedBy = (int) $usage->get($type->code, 0); @endphp
                <details class="border-t border-slate-100 pt-2">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3">
                        <span class="min-w-0">
                            <span class="font-medium text-slate-900">{{ $type->name }}</span>
                            <span class="text-xs text-slate-400">· {{ $usedBy }} jadwal</span>
                        </span>
                        <span class="flex shrink-0 items-center gap-3">
                            <x-badge :color="$type->is_active ? 'emerald' : 'slate'">{{ $type->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                            @if ($canManage)
                                <span class="text-amber-600" title="Edit" aria-label="Edit"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg></span>
                            @endif
                        </span>
                    </summary>
                    @if ($canManage)
                        <form method="POST" action="{{ route('master-data.activity-types.update', $type) }}" class="mt-3 rounded-lg bg-slate-50 p-3">
                            @csrf
                            @method('PUT')
                            <div class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_8rem]">
                                <input class="{{ $inputClass }}" name="name" value="{{ $type->name }}" aria-label="Nama tipe" required>
                                <input class="{{ $inputClass }}" name="sort_order" type="number" min="0" value="{{ $type->sort_order }}" aria-label="Urutan" required>
                            </div>
                            <p class="mt-2 text-xs text-slate-500">Kode untuk import Excel: <code class="rounded bg-white px-1 py-0.5 text-slate-700">{{ $type->code }}</code> (tetap, tidak berubah walau nama diganti).</p>
                            <label class="mt-3 inline-flex items-center gap-2 text-sm text-slate-700">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" @checked($type->is_active)>
                                Aktif
                            </label>
                            <button class="mt-3 block rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Simpan Perubahan</button>
                        </form>
                        <form method="POST" action="{{ route('master-data.activity-types.destroy', $type) }}" class="mt-2" onsubmit="return confirm(@js('Hapus tipe '.$type->name.'?'))">
                            @csrf
                            @method('DELETE')
                            <button type="submit" @disabled($usedBy > 0) title="{{ $usedBy > 0 ? 'Masih dipakai jadwal, nonaktifkan saja' : '' }}" class="block w-full rounded-lg border border-rose-200 bg-white px-4 py-2 text-sm font-semibold text-rose-600 transition hover:bg-rose-50 disabled:cursor-not-allowed disabled:opacity-50">Hapus Tipe</button>
                        </form>
                    @endif
                </details>
            @empty
                <x-empty-state title="Belum ada tipe kegiatan" />
            @endforelse
        </div>
    </section>
@endsection
