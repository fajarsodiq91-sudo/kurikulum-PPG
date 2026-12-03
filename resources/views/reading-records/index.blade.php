@extends('layouts.app')

@section('title', 'Kontrol Bacaan')
@section('page-title', 'Kontrol Bacaan')
@section('breadcrumb', 'Penilaian / Kontrol Bacaan')

@section('content')
    @php($field = 'w-full rounded-lg border border-slate-300 px-3 py-2')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-semibold text-amber-600">Kontrol Harian</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-950">Kontrol Bacaan Santri</h2>
            <p class="mt-2 text-sm text-slate-500">Iqro / Tilawati / Al-Qur'an. Pilih murid untuk melihat atau menambah catatan bacaan.</p>
        </div>
        <a href="{{ route('kontrol.bacaan') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Nilai Bacaan (Rapor)</a>
    </div>

    <section class="mb-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="GET" action="{{ route('reading-records.index') }}" class="grid gap-3 sm:grid-cols-3">
            @if (! $isTeacher && $villages->count() > 1)
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700" for="village_id">Desa</label>
                    <select id="village_id" name="village_id" class="{{ $field }}" onchange="['group_id', 'generus_id'].forEach((id) => { const el = document.getElementById(id); if (el) el.value = ''; }); this.form.submit()">
                        <option value="">-- Pilih Desa --</option>
                        @foreach ($villages as $item)
                            <option value="{{ $item->id }}" @selected($villageId === $item->id)>{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            @if (! $isTeacher && ($groups->count() > 1 || $villages->count() > 1))
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700" for="group_id">Kelompok</label>
                    <select id="group_id" name="group_id" class="{{ $field }}" @disabled(! $villageId) onchange="document.getElementById('generus_id').value = ''; this.form.submit()">
                        <option value="">-- Pilih Kelompok --</option>
                        @if ($villageId)
                            @foreach ($groups as $item)
                                <option value="{{ $item->id }}" @selected($group?->id === $item->id)>{{ $item->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            @endif
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="generus_id">Murid</label>
                <select id="generus_id" name="generus_id" class="{{ $field }}" @disabled(! $group) onchange="this.form.submit()">
                    <option value="">-- Pilih Murid --</option>
                    @foreach ($roster as $item)
                        <option value="{{ $item->id }}" @selected($generus?->id === $item->id)>{{ $item->full_name }}{{ $item->learningClass ? ' (Kelas '.$item->learningClass->name.')' : '' }}</option>
                    @endforeach
                </select>
                @if ($group && $roster->isEmpty())
                    <p class="mt-1 text-xs text-slate-500">Tidak ada murid aktif di kelompok ini.</p>
                @endif
            </div>
            <noscript><button type="submit">Tampilkan</button></noscript>
        </form>
    </section>

    @if ($generus)
        @if ($canManage)
            <section class="mb-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-sm font-semibold text-slate-900">{{ $editing ? 'Edit Catatan' : 'Tambah Catatan' }} &middot; {{ $generus->full_name }}</h3>
                <form method="POST" action="{{ $editing ? route('reading-records.update', $editing) : route('reading-records.store', $generus) }}" class="grid gap-3 sm:grid-cols-3">
                    @csrf
                    @if ($editing)
                        @method('PUT')
                    @endif
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700" for="recorded_on">Tanggal</label>
                        <input type="date" id="recorded_on" name="recorded_on" required max="{{ now()->toDateString() }}" value="{{ old('recorded_on', ($editing?->recorded_on ?? now())->toDateString()) }}" class="{{ $field }}">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700" for="material">Materi (Jilid / Surat)</label>
                        @php($selectedMaterial = old('material', $editing?->material ?? $lastMaterial))
                        <select id="material" name="material" required class="{{ $field }}">
                            <option value="">-- Pilih Materi --</option>
                            @foreach ($materials as $classLabel => $titles)
                                <optgroup label="{{ $classLabel }}">
                                    @foreach ($titles as $title)
                                        <option value="{{ $title }}" @selected($selectedMaterial === $title)>{{ $title }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @if ($materials->isEmpty())
                            <p class="mt-1 text-xs text-amber-600">Belum ada materi bacaan di RPP. Tambahkan lewat Kurikulum &rarr; Kategori Materi (kode BACA / bacaan).</p>
                        @endif
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700" for="page_or_verse">Halaman / Ayat</label>
                        <input type="text" id="page_or_verse" name="page_or_verse" required maxlength="100" value="{{ old('page_or_verse', $editing?->page_or_verse) }}" class="{{ $field }}">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700" for="result">Lancar / Ulang</label>
                        <select id="result" name="result" required class="{{ $field }}">
                            @foreach (\App\Models\ReadingRecord::RESULTS as $value => $label)
                                <option value="{{ $value }}" @selected(old('result', $editing?->result) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700" for="teacher_name">Guru</label>
                        @php($selectedTeacher = old('teacher_name', $editing?->teacher_name ?? $defaultTeacherName))
                        <select id="teacher_name" name="teacher_name" required class="{{ $field }}">
                            <option value="">-- Pilih Guru --</option>
                            @foreach ($teacherNames as $name)
                                <option value="{{ $name }}" @selected($selectedTeacher === $name)>{{ $name }}</option>
                            @endforeach
                        </select>
                        @if ($teacherNames->isEmpty())
                            <p class="mt-1 text-xs text-amber-600">Belum ada guru aktif di kelompok ini. Tambahkan lewat menu Data Guru.</p>
                        @endif
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700" for="notes">Keterangan</label>
                        <input type="text" id="notes" name="notes" maxlength="1000" value="{{ old('notes', $editing?->notes) }}" class="{{ $field }}">
                    </div>
                    <div class="flex gap-2 sm:col-span-3">
                        <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">{{ $editing ? 'Simpan Perubahan' : 'Tambah' }}</button>
                        @if ($editing)
                            <a href="{{ route('reading-records.index', ['group_id' => $group->id, 'generus_id' => $generus->id]) }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                        @endif
                    </div>
                </form>
            </section>
        @endif

        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h3 class="text-sm font-semibold text-slate-900">Catatan Bacaan {{ $generus->full_name }}</h3>
                <a href="{{ route('reading-records.print', $generus) }}" target="_blank" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cetak</a>
            </div>
            <div class="overflow-auto">
                <table class="data-table min-w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="py-3 pr-4">No</th>
                            <th class="py-3 pr-4">Tanggal</th>
                            <th class="py-3 pr-4">Jilid / Surat</th>
                            <th class="py-3 pr-4">Halaman / Ayat</th>
                            <th class="py-3 pr-4">Lancar / Ulang</th>
                            <th class="py-3 pr-4">Guru</th>
                            <th class="py-3 pr-4">Keterangan</th>
                            @if ($canManage)
                                <th class="py-3 text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $record)
                            <tr class="border-b border-slate-100">
                                <td class="py-3 pr-4" data-label="No">{{ $records->firstItem() + $loop->index }}</td>
                                <td class="py-3 pr-4 font-medium text-slate-900" data-primary>{{ $record->recorded_on->format('d/m/Y') }}</td>
                                <td class="py-3 pr-4" data-label="Jilid / Surat">{{ $record->material }}</td>
                                <td class="py-3 pr-4" data-label="Halaman / Ayat">{{ $record->page_or_verse }}</td>
                                <td class="py-3 pr-4" data-label="Lancar / Ulang">{{ \App\Models\ReadingRecord::RESULTS[$record->result] ?? $record->result }}</td>
                                <td class="py-3 pr-4" data-label="Guru">{{ $record->teacher_name }}</td>
                                <td class="py-3 pr-4" data-label="Keterangan">{{ $record->notes ?: '-' }}</td>
                                @if ($canManage)
                                    <td class="py-3 text-right" data-actions>
                                        <a href="{{ route('reading-records.index', ['group_id' => $group->id, 'generus_id' => $generus->id, 'edit' => $record->id]) }}" class="text-sm font-semibold text-amber-600">Edit</a>
                                        <form method="POST" action="{{ route('reading-records.destroy', $record) }}" class="ml-2 inline" onsubmit="return confirm('Hapus catatan bacaan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-semibold text-red-600">Hapus</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $canManage ? 8 : 7 }}" class="py-4"><x-empty-state title="Belum ada catatan bacaan." class="border-none bg-transparent" /></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $records->links() }}</div>
        </section>
    @elseif ($overview)
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="mb-4 text-sm font-semibold text-slate-900">Catatan Bacaan Terakhir{{ $group ? ' · '.$group->name : '' }}</h3>
            <x-filter-bar :action="route('reading-records.index', array_filter(['village_id' => request('village_id'), 'group_id' => request('group_id')]))" search-placeholder="Cari nama murid...">
                @foreach (['village_id', 'group_id'] as $keep)
                    @if (request()->filled($keep))
                        <input type="hidden" name="{{ $keep }}" value="{{ request($keep) }}">
                    @endif
                @endforeach
                <x-filter-select name="kelas" label="Kelas" :options="$overviewFilters['kelas']" />
                <x-filter-select name="jilid" label="Jilid / Surat" :options="$overviewFilters['jilid']" />
                <x-filter-select name="hasil" label="Lancar / Ulang" :options="$overviewFilters['hasil']" />
                <x-filter-select name="guru" label="Guru" :options="$overviewFilters['guru']" />
            </x-filter-bar>
            <div class="overflow-auto">
                <table class="data-table min-w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="py-3 pr-4">Murid</th>
                            <th class="py-3 pr-4">Kelompok</th>
                            <th class="py-3 pr-4">Kelas</th>
                            <th class="py-3 pr-4">Tanggal</th>
                            <th class="py-3 pr-4">Jilid / Surat</th>
                            <th class="py-3 pr-4">Halaman / Ayat</th>
                            <th class="py-3 pr-4">Lancar / Ulang</th>
                            <th class="py-3">Guru</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($overview as $student)
                            @php($latest = $student->latestReadingRecord)
                            @php($studentGroup = $student->assignments->first()?->group)
                            <tr class="border-b border-slate-100">
                                <td class="py-3 pr-4 font-medium" data-primary>
                                    <a href="{{ route('reading-records.index', ['village_id' => $studentGroup?->village_id, 'group_id' => $studentGroup?->id, 'generus_id' => $student->id]) }}" class="text-brand-700 hover:underline">{{ $student->full_name }}</a>
                                </td>
                                <td class="py-3 pr-4" data-label="Kelompok">{{ $studentGroup?->name ?? '-' }}</td>
                                <td class="py-3 pr-4" data-label="Kelas">{{ $student->learningClass?->name ?? '-' }}</td>
                                <td class="py-3 pr-4" data-label="Tanggal">{{ $latest?->recorded_on->format('d/m/Y') ?? 'Belum ada catatan' }}</td>
                                <td class="py-3 pr-4" data-label="Jilid / Surat">{{ $latest?->material ?? '-' }}</td>
                                <td class="py-3 pr-4" data-label="Halaman / Ayat">{{ $latest?->page_or_verse ?? '-' }}</td>
                                <td class="py-3 pr-4" data-label="Lancar / Ulang">{{ $latest ? (\App\Models\ReadingRecord::RESULTS[$latest->result] ?? $latest->result) : '-' }}</td>
                                <td class="py-3" data-label="Guru">{{ $latest?->teacher_name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-4"><x-empty-state title="Tidak ada murid aktif dalam cakupan ini." filterable class="border-none bg-transparent" /></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $overview->links() }}</div>
        </section>
    @endif
@endsection
