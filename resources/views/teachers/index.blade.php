@extends('layouts.app')

@section('title', 'Data Guru')
@section('page-title', 'Data Guru')
@section('breadcrumb', 'Guru / Data Guru')

@section('content')
    <x-filter-bar :action="route('teachers.index')" :export-url="\App\Support\Access::can('manage-teachers') ? route('teachers.export') : null" :import-url="\App\Support\Access::can('manage-teachers') ? route('teachers.import') : null" search-placeholder="Cari nama atau no. induk...">
        <x-filter-select name="status" label="Status" :options="['active' => 'Aktif', 'inactive' => 'Nonaktif']" />
    </x-filter-bar>

    <div class="grid gap-6 {{ \App\Support\Access::can('manage-teachers') ? 'lg:grid-cols-[minmax(18rem,0.8fr)_minmax(0,1.5fr)]' : '' }}">
        @if (\App\Support\Access::can('manage-teachers'))
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-950">Tambah Guru</h2>
                <p class="mt-1 text-sm text-slate-500">Tambahkan data tenaga pendidik.</p>

                <form class="mt-6" method="POST" action="{{ route('teachers.store') }}" enctype="multipart/form-data">
                        @csrf
                        @include('teachers.partials.fields', ['teacher' => null])

                        <button type="submit" class="mt-6 w-full rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">
                            Simpan Guru
                        </button>
                    </form>
            </section>
        @endif

        <section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-950">Daftar Guru</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $teachers->total() }} guru terdaftar.</p>
                </div>
                <x-view-toggle :current="$listView" />
            </div>

            @if ($listView !== 'table')
                @if ($teachers->isEmpty())
                    <x-empty-state filterable title="Belum ada data guru" description="Tambahkan guru pertama untuk mulai mengelola tenaga pendidik." class="mt-5" />
                @elseif ($listView === 'grid')
                    <div class="mt-5 grid gap-4 grid-cols-[repeat(auto-fill,minmax(13rem,1fr))]">
                        @foreach ($teachers as $teacher)
                            @include('teachers.partials.card', ['variant' => 'grid'])
                        @endforeach
                    </div>
                @else
                    <x-coverflow label="Daftar Guru" class="mt-5">
                        @foreach ($teachers as $teacher)
                            @include('teachers.partials.card', ['variant' => 'carousel'])
                        @endforeach
                    </x-coverflow>
                @endif
            @else
            <div class="mt-5 overflow-auto sm:max-h-[70vh]">
                <table class="data-table min-w-full text-left text-sm">
                    <thead class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-400">
                        <tr>
                            <th class="py-3 pr-4 font-semibold">No. Induk</th>
                            <th class="py-3 pr-4 font-semibold">Nama</th>
                            <th class="py-3 pr-4 font-semibold">Desa</th>
                            <th class="py-3 pr-4 font-semibold">Kelompok</th>
                            <th class="py-3 pr-4 font-semibold">Status</th>
                            <th class="py-3"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teachers as $teacher)
                            <tr class="border-b border-slate-100 last:border-0">
                                <td class="py-3 pr-4 font-mono text-xs text-slate-600" data-label="No. Induk">{{ $teacher->registration_number ?? '-' }}</td>
                                <td class="py-3 pr-4" data-primary><a href="{{ route('teachers.show', $teacher) }}" class="font-medium text-slate-900 hover:text-amber-600">{{ $teacher->name }}</a></td>
                                <td class="py-3 pr-4" data-label="Desa">{{ $teacher->village?->name ?? '-' }}</td>
                                <td class="py-3 pr-4" data-label="Kelompok">{{ $teacher->group?->name ?? '-' }}</td>
                                <td class="py-3 pr-4" data-label="Status"><x-badge :color="$teacher->status === 'active' ? 'emerald' : 'slate'">{{ $teacher->status === 'active' ? 'Aktif' : 'Nonaktif' }}</x-badge></td>
                                <td class="py-3 text-right whitespace-nowrap" data-actions>
                                    <x-action-icon :href="route('teachers.show', $teacher)" label="Detail" color="slate"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg></x-action-icon>
                                    @if (\App\Support\Access::can('manage-teachers'))
                                        <x-action-icon :href="route('teachers.id-card', $teacher)" label="ID Card" color="slate"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0ZM3.75 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109" /></svg></x-action-icon><x-action-icon :href="route('teachers.edit', $teacher)" label="Edit" color="amber"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg></x-action-icon>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-10"><x-empty-state filterable title="Belum ada data guru" description="Tambahkan guru pertama untuk mulai mengelola tenaga pendidik." class="border-none bg-transparent" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
            <div class="mt-4">{{ $teachers->links() }}</div>
        </section>
    </div>
@endsection
