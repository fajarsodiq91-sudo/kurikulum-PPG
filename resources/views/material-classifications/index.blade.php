@extends('layouts.app')

@section('title', 'Klasifikasi Materi')
@section('page-title', 'Klasifikasi Materi')
@section('breadcrumb', 'Kurikulum / Klasifikasi Materi')

@section('content')
    <x-filter-bar :action="route('material-classifications.index')" search-placeholder="Cari judul atau kode materi...">
        <x-filter-select name="material_chapter_id" label="Bab" :options="$chapters" option-label="name" />
        <x-filter-select name="jenis" label="Jenis" :options="$categories" />
    </x-filter-bar>

    <div class="grid gap-6">
        <div class="rounded-xl bg-white p-6 shadow-sm border border-slate-200">
            <h2 class="text-xl font-semibold mb-4">Daftar Materi</h2>
            <div class="overflow-auto sm:max-h-[70vh]">
                <table class="data-table min-w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="py-3 pr-4">Kategori</th>
                            <th class="py-3 pr-4">Bab</th>
                            <th class="py-3 pr-4">Materi</th>
                            <th class="py-3 pr-4">Kode</th>
                            <th class="py-3 pr-4">Jenis</th>
                            @if (\App\Support\Access::can('manage-learning-materials'))
                                <th class="py-3 pr-4 text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($materials as $material)
                            <tr class="border-b border-slate-100">
                                <td class="py-3 pr-4" data-label="Kategori">{{ $material->materialChapter->materialCategory->name }}</td>
                                <td class="py-3 pr-4" data-label="Bab">{{ $material->materialChapter->name }}</td>
                                <td class="py-3 pr-4" data-primary>{{ $material->title }}</td>
                                <td class="py-3 pr-4" data-label="Kode">{{ $material->code }}</td>
                                @if (\App\Support\Access::can('manage-learning-materials'))
                                    <td class="py-3 pr-4" colspan="2" data-label="Jenis">
                                        <form method="POST" action="{{ route('material-classifications.update', $material) }}" class="flex items-center justify-end gap-2">
                                            @csrf
                                            @method('PUT')
                                            <select name="jenis" class="w-full max-w-[12rem] rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                                <option value="">-- Belum diklasifikasi --</option>
                                                @foreach($categories as $value => $label)
                                                    <option value="{{ $value }}" @selected($material->jenis === $value)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="shrink-0 rounded-lg bg-brand-600 px-3 py-2 text-sm font-semibold text-white hover:bg-brand-700">Simpan</button>
                                        </form>
                                    </td>
                                @else
                                    <td class="py-3 pr-4" data-label="Jenis">{{ $categories[$material->jenis] ?? '-' }}</td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4"><x-empty-state title="Belum ada materi pembelajaran." filterable class="border-none bg-transparent" /></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $materials->links() }}</div>
        </div>
    </div>
@endsection
