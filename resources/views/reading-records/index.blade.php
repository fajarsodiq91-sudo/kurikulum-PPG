@extends('layouts.app')

@section('title', 'Kontrol Bacaan')
@section('page-title', 'Kontrol Bacaan')
@section('breadcrumb', 'Penilaian / Kontrol Bacaan')

@section('content')
    @php
        $field = 'h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100';
        $scopeQuery = array_filter(['village_id' => request('village_id'), 'group_id' => $group?->id ?? request('group_id')]);
    @endphp

    {{-- Header + pemilih cakupan --}}
    <section class="mb-4 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex h-1">
            <span class="flex-1 bg-brand-600"></span><span class="flex-1 bg-emerald-600"></span><span class="flex-1 bg-amber-400"></span><span class="flex-1 bg-sky-500"></span>
        </div>
        <div class="flex flex-col gap-3 p-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="min-w-0">
                <h2 class="text-lg font-bold tracking-tight text-slate-950">Kontrol Bacaan Santri</h2>
                <p class="text-xs text-slate-500">Iqro · Tilawati · Al-Qur'an &middot; <a href="{{ route('kontrol.bacaan') }}" class="font-semibold text-brand-600 hover:underline">Nilai bacaan untuk rapor &rarr;</a></p>
            </div>
            <form method="GET" action="{{ route('reading-records.index') }}" class="grid w-full gap-2 sm:grid-cols-3 lg:max-w-3xl">
                @if (! $isTeacher && $villages->count() > 1)
                    <select id="village_id" name="village_id" aria-label="Desa" class="{{ $field }}" onchange="['group_id', 'generus_id'].forEach((id) => { const el = document.getElementById(id); if (el) el.value = ''; }); this.form.submit()">
                        <option value="">Semua Desa</option>
                        @foreach ($villages as $item)
                            <option value="{{ $item->id }}" @selected($villageId === $item->id)>{{ $item->name }}</option>
                        @endforeach
                    </select>
                @endif
                @if (! $isTeacher && ($groups->count() > 1 || $villages->count() > 1))
                    <select id="group_id" name="group_id" aria-label="Kelompok" class="{{ $field }}" @disabled(! $villageId) onchange="document.getElementById('generus_id').value = ''; this.form.submit()">
                        <option value="">{{ $villageId ? 'Semua Kelompok' : 'Pilih desa dulu' }}</option>
                        @if ($villageId)
                            @foreach ($groups as $item)
                                <option value="{{ $item->id }}" @selected($group?->id === $item->id)>{{ $item->name }}</option>
                            @endforeach
                        @endif
                    </select>
                @endif
                <select id="generus_id" name="generus_id" aria-label="Murid" class="{{ $field }} sm:col-start-3" @disabled(! $group) onchange="this.form.submit()">
                    <option value="">{{ $group ? 'Pilih murid...' : 'Pilih kelompok dulu' }}</option>
                    @foreach ($roster as $item)
                        <option value="{{ $item->id }}" @selected($generus?->id === $item->id)>{{ $item->full_name }}{{ $item->learningClass ? ' · Kelas '.$item->learningClass->name : '' }}</option>
                    @endforeach
                </select>
                <noscript><button type="submit">Tampilkan</button></noscript>
            </form>
        </div>
    </section>

    @if ($generus)
        {{-- Halaman satu murid --}}
        <section class="mb-4 flex flex-wrap items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            @include('reading-records.partials.avatar', ['name' => $generus->full_name, 'size' => 'lg'])
            <div class="min-w-0 flex-1 basis-40">
                <p class="truncate text-base font-bold text-slate-950">{{ $generus->full_name }}</p>
                <p class="text-xs text-slate-500">{{ $generus->learningClass ? 'Kelas '.$generus->learningClass->name : 'Kelas -' }} &middot; {{ $group?->name }} &middot; {{ $recordCount }} catatan</p>
            </div>
            <div class="flex w-full gap-2 sm:w-auto">
                <a href="{{ route('reading-records.index', $scopeQuery) }}" class="inline-flex h-9 flex-1 justify-center sm:flex-none items-center rounded-lg border border-slate-300 px-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">&larr; Semua murid</a>
                <a href="{{ route('reading-records.print', $generus) }}" target="_blank" class="inline-flex h-9 flex-1 items-center justify-center gap-1.5 sm:flex-none rounded-lg bg-brand-600 px-3 text-sm font-semibold text-white hover:bg-brand-700">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.83c-.24.03-.48.06-.72.1m.72-.1a42.4 42.4 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.17c.24.03.48.06.72.1m-.72-.1L17.66 18m0 0 .23 2.5a1.13 1.13 0 0 1-1.12 1.25H7.23a1.13 1.13 0 0 1-1.12-1.24L6.34 18m11.32 0h1.09A2.25 2.25 0 0 0 21 15.75V9.46c0-1.08-.77-2.01-1.84-2.2a48.4 48.4 0 0 0-1.4-.2M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.46c0-1.08.77-2.01 1.84-2.2.47-.08.93-.14 1.4-.2m11.52 0a48.5 48.5 0 0 0-11.52 0m11.52 0V3.38c0-.62-.5-1.13-1.13-1.13H7.38c-.62 0-1.13.5-1.13 1.13v3.68"/></svg>
                    Cetak
                </a>
            </div>
        </section>

        @if ($canManage)
            <section class="mb-4 rounded-xl border border-brand-100 bg-brand-50/60 p-4 shadow-sm">
                <h3 class="mb-3 text-sm font-semibold text-brand-800">{{ $editing ? 'Edit catatan' : 'Tambah catatan' }}</h3>
                <form method="POST" action="{{ $editing ? route('reading-records.update', $editing) : route('reading-records.store', $generus) }}" class="grid gap-2 sm:grid-cols-2 lg:grid-cols-12">
                    @csrf
                    @if ($editing)
                        @method('PUT')
                    @endif
                    <label class="lg:col-span-2">
                        <span class="mb-1 block text-xs font-medium text-slate-600">Tanggal</span>
                        <input type="date" id="recorded_on" name="recorded_on" required max="{{ now()->toDateString() }}" value="{{ old('recorded_on', ($editing?->recorded_on ?? now())->toDateString()) }}" class="{{ $field }}">
                    </label>
                    <label class="lg:col-span-3">
                        <span class="mb-1 block text-xs font-medium text-slate-600">Jilid / Surat</span>
                        @php $selectedMaterial = old('material', $editing?->material ?? $defaultMaterial); @endphp
                        <select id="material" name="material" required class="{{ $field }}">
                            <option value="">Pilih materi...</option>
                            @foreach ($materials as $classLabel => $titles)
                                <optgroup label="{{ $classLabel }}">
                                    @foreach ($titles as $title)
                                        <option value="{{ $title }}" @selected($selectedMaterial === $title)>{{ $title }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </label>
                    <label class="lg:col-span-2">
                        <span class="mb-1 block text-xs font-medium text-slate-600">Halaman / Ayat</span>
                        <input type="text" id="page_or_verse" name="page_or_verse" required maxlength="100" placeholder="mis. 12" value="{{ old('page_or_verse', $editing?->page_or_verse) }}" class="{{ $field }}">
                    </label>
                    <fieldset class="lg:col-span-2">
                        <legend class="mb-1 block text-xs font-medium text-slate-600">Hasil</legend>
                        @php $selectedResult = old('result', $editing?->result ?? 'lancar'); @endphp
                        <div class="grid h-10 grid-cols-2 gap-1.5">
                            <label class="flex cursor-pointer items-center justify-center rounded-lg border border-slate-300 bg-white text-sm font-semibold text-slate-600 transition has-checked:border-emerald-600 has-checked:bg-emerald-600 has-checked:text-white">
                                <input type="radio" name="result" value="lancar" class="sr-only" @checked($selectedResult === 'lancar')>Lancar
                            </label>
                            <label class="flex cursor-pointer items-center justify-center rounded-lg border border-slate-300 bg-white text-sm font-semibold text-slate-600 transition has-checked:border-amber-500 has-checked:bg-amber-500 has-checked:text-white">
                                <input type="radio" name="result" value="ulang" class="sr-only" @checked($selectedResult === 'ulang')>Ulang
                            </label>
                        </div>
                    </fieldset>
                    <label class="lg:col-span-3">
                        <span class="mb-1 block text-xs font-medium text-slate-600">Guru</span>
                        @php $selectedTeacher = old('teacher_name', $editing?->teacher_name ?? $defaultTeacherName); @endphp
                        <select id="teacher_name" name="teacher_name" required class="{{ $field }}">
                            <option value="">Pilih guru...</option>
                            @foreach ($teacherNames as $name)
                                <option value="{{ $name }}" @selected($selectedTeacher === $name)>{{ $name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="sm:col-span-2 lg:col-span-9">
                        <span class="mb-1 block text-xs font-medium text-slate-600">Keterangan <span class="font-normal text-slate-400">(opsional)</span></span>
                        <input type="text" id="notes" name="notes" maxlength="1000" value="{{ old('notes', $editing?->notes) }}" class="{{ $field }}">
                    </label>
                    <div class="flex items-end gap-2 sm:col-span-2 lg:col-span-3">
                        <button type="submit" class="h-10 flex-1 rounded-lg bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">{{ $editing ? 'Simpan perubahan' : '+ Tambah catatan' }}</button>
                        @if ($editing)
                            <a href="{{ route('reading-records.index', [...$scopeQuery, 'generus_id' => $generus->id]) }}" class="inline-flex h-10 items-center rounded-lg border border-slate-300 bg-white px-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                        @endif
                    </div>
                    @if ($materials->isEmpty() || $teacherNames->isEmpty())
                        <p class="text-xs text-amber-700 sm:col-span-2 lg:col-span-12">
                            @if ($materials->isEmpty()) Belum ada materi ber-Jenis Bacaan di menu Materi. @endif
                            @if ($teacherNames->isEmpty()) Belum ada guru aktif di kelompok ini. @endif
                        </p>
                    @endif
                </form>
            </section>
        @endif

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="data-table min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-2.5">#</th>
                            <th class="px-4 py-2.5">Tanggal</th>
                            <th class="px-4 py-2.5">Bacaan</th>
                            <th class="px-4 py-2.5">Hasil</th>
                            <th class="px-4 py-2.5">Guru</th>
                            <th class="px-4 py-2.5">Keterangan</th>
                            @if ($canManage)
                                <th class="px-4 py-2.5"><span class="sr-only">Aksi</span></th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($records as $record)
                            <tr class="{{ $editing?->id === $record->id ? 'bg-brand-50' : 'hover:bg-slate-50' }}">
                                <td class="px-4 py-2.5 text-xs text-slate-400" data-label="No">{{ $records->total() - $records->firstItem() - $loop->index + 1 }}</td>
                                <td class="px-4 py-2.5" data-primary>@include('reading-records.partials.relative-date', ['date' => $record->recorded_on])</td>
                                <td class="px-4 py-2.5" data-label="Bacaan">
                                    <div class="text-right sm:text-left">
                                        <p class="font-medium text-slate-900">{{ $record->material }}</p>
                                        <p class="text-xs text-slate-500">hal./ayat {{ $record->page_or_verse }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-2.5" data-label="Hasil">@include('reading-records.partials.result-badge', ['result' => $record->result])</td>
                                <td class="px-4 py-2.5 text-slate-600" data-label="Guru">{{ $record->teacher_name }}</td>
                                <td class="px-4 py-2.5 text-xs text-slate-500" data-label="Keterangan">{{ $record->notes ?: '—' }}</td>
                                @if ($canManage)
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right" data-actions>
                                        <x-action-icon :href="route('reading-records.index', [...$scopeQuery, 'generus_id' => $generus->id, 'edit' => $record->id])" label="Edit" color="amber"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/></svg></x-action-icon>
                                        <form method="POST" action="{{ route('reading-records.destroy', $record) }}" class="inline" onsubmit="return confirm('Hapus catatan bacaan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus" class="inline-flex size-8 items-center justify-center rounded-lg text-rose-500 hover:bg-rose-50"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.35 9m-4.78 0L9.26 9m9.97-3.21c.34.05.68.11 1.02.17m-1.02-.17L18.16 19.67A2.25 2.25 0 0 1 15.92 21.75H8.08a2.25 2.25 0 0 1-2.24-2.08L4.77 5.79m14.46 0a48.1 48.1 0 0 0-3.48-.4m-12 .57c.34-.06.68-.11 1.02-.17m0 0a48.1 48.1 0 0 1 3.48-.4m7.5 0v-.92c0-1.18-.91-2.16-2.09-2.2a51.96 51.96 0 0 0-3.32 0c-1.18.04-2.09 1.02-2.09 2.2v.92m7.5 0a48.67 48.67 0 0 0-7.5 0"/></svg></button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $canManage ? 7 : 6 }}" class="p-4"><x-empty-state title="Belum ada catatan bacaan." description="Catatan yang ditambahkan akan muncul di sini." class="border-none bg-transparent" /></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($records->hasPages())
                <div class="border-t border-slate-100 px-4 py-3">{{ $records->links() }}</div>
            @endif
        </section>
    @elseif ($overview)
        {{-- Ringkasan semua murid --}}
        @php
            $cards = [
                ['status' => null, 'hasil' => null, 'label' => 'Murid', 'value' => $overviewStats['total'], 'tone' => 'border-brand-200 text-brand-700', 'active' => 'ring-brand-500'],
                ['status' => 'hari-ini', 'hasil' => null, 'label' => 'Dicatat hari ini', 'value' => $overviewStats['today'], 'tone' => 'border-emerald-200 text-emerald-700', 'active' => 'ring-emerald-500'],
                ['status' => null, 'hasil' => 'ulang', 'label' => 'Perlu diulang', 'value' => $overviewStats['ulang'], 'tone' => 'border-amber-200 text-amber-700', 'active' => 'ring-amber-500'],
                ['status' => 'lama', 'hasil' => null, 'label' => 'Tertinggal >'.$staleAfterDays.' hari', 'value' => $overviewStats['stale'], 'tone' => 'border-orange-200 text-orange-700', 'active' => 'ring-orange-500'],
                ['status' => 'belum', 'hasil' => null, 'label' => 'Belum dicatat', 'value' => $overviewStats['never'], 'tone' => 'border-slate-200 text-slate-600', 'active' => 'ring-slate-400'],
            ];
        @endphp
        <div class="mb-4 grid grid-cols-2 gap-2 sm:grid-cols-5">
            @foreach ($cards as $card)
                @php $isActive = request('status') === $card['status'] && request('hasil') === $card['hasil'] && ($card['status'] || $card['hasil']); @endphp
                <a href="{{ route('reading-records.index', array_filter([...$scopeQuery, 'status' => $card['status'], 'hasil' => $card['hasil']])) }}"
                   class="{{ $card['tone'] }} {{ $isActive ? 'ring-2 '.$card['active'] : '' }} rounded-xl border bg-white px-3 py-2.5 shadow-sm transition hover:-translate-y-0.5 hover:shadow">
                    <p class="text-2xl font-bold leading-none">{{ $card['value'] }}</p>
                    <p class="mt-1 text-xs font-medium text-slate-500">{{ $card['label'] }}</p>
                </a>
            @endforeach
        </div>

        <x-filter-bar :action="route('reading-records.index', $scopeQuery)" search-placeholder="Cari nama murid...">
            @foreach (['village_id', 'group_id', 'status'] as $keep)
                @if (request()->filled($keep))
                    <input type="hidden" name="{{ $keep }}" value="{{ request($keep) }}">
                @endif
            @endforeach
            <x-filter-select name="kelas" label="Kelas" :options="$overviewFilters['kelas']" />
            <x-filter-select name="jilid" label="Jilid / Surat" :options="$overviewFilters['jilid']" />
            <x-filter-select name="hasil" label="Lancar / Ulang" :options="$overviewFilters['hasil']" />
            <x-filter-select name="guru" label="Guru" :options="$overviewFilters['guru']" />
        </x-filter-bar>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="data-table min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-2.5">Murid</th>
                            <th class="px-4 py-2.5">Bacaan terakhir</th>
                            <th class="px-4 py-2.5">Hasil</th>
                            <th class="px-4 py-2.5">Tanggal</th>
                            <th class="px-4 py-2.5">Guru</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($overview as $student)
                            @php
                                $latest = $student->latestReadingRecord;
                                $studentGroup = $student->assignments->first()?->group;
                            @endphp
                            <tr class="hover:bg-brand-50/50">
                                <td class="px-4 py-2" data-primary>
                                    <a href="{{ route('reading-records.index', ['village_id' => $studentGroup?->village_id, 'group_id' => $studentGroup?->id, 'generus_id' => $student->id]) }}" class="group flex items-center gap-2.5">
                                        @include('reading-records.partials.avatar', ['name' => $student->full_name])
                                        <span class="min-w-0">
                                            <span class="block truncate font-semibold text-slate-900 group-hover:text-brand-700">{{ $student->full_name }}</span>
                                            <span class="block text-xs text-slate-500">{{ $student->learningClass ? 'Kelas '.$student->learningClass->name : 'Kelas -' }} · {{ $studentGroup?->name ?? '-' }}</span>
                                        </span>
                                    </a>
                                </td>
                                <td class="px-4 py-2" data-label="Bacaan terakhir">
                                    @if ($latest)
                                        <div class="text-right sm:text-left">
                                            <p class="font-medium text-slate-800">{{ $latest->material }}</p>
                                            <p class="text-xs text-slate-500">hal./ayat {{ $latest->page_or_verse }}</p>
                                        </div>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2" data-label="Hasil">@include('reading-records.partials.result-badge', ['result' => $latest?->result])</td>
                                <td class="px-4 py-2" data-label="Tanggal">@include('reading-records.partials.relative-date', ['date' => $latest?->recorded_on])</td>
                                <td class="px-4 py-2 text-slate-600" data-label="Guru">{{ $latest?->teacher_name ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-4"><x-empty-state title="Tidak ada murid aktif dalam cakupan ini." filterable class="border-none bg-transparent" /></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($overview->hasPages())
                <div class="border-t border-slate-100 px-4 py-3">{{ $overview->links() }}</div>
            @endif
        </section>
    @endif
@endsection
