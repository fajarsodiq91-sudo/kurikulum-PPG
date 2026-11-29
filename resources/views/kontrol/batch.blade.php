@extends('layouts.app')

@section('title', 'Kontrol '.$label)
@section('page-title', 'Kontrol '.$label)
@section('breadcrumb', 'Penilaian / Kontrol '.$label)

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-semibold text-amber-600">Kontrol {{ $label }}</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-950">Input Pencapaian {{ $label }}</h2>
            <p class="mt-2 text-sm text-slate-500">Pilih kelompok dan kelas KBM, materi yang ditampilkan otomatis mengikuti RPP {{ $label }} kelas tersebut pada semester terpilih.</p>
        </div>
        <a href="{{ route('ujians.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Lihat Daftar Ujian</a>
    </div>

    <section class="mb-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="GET" action="{{ route('kontrol.'.$category) }}" class="grid gap-3 sm:grid-cols-3 lg:grid-cols-6">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="village_id">Desa</label>
                <select id="village_id" name="village_id" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">-- Semua Desa --</option>
                    @foreach($villages as $item)
                        <option value="{{ $item->id }}" @selected($villageId === $item->id)>{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="group_id">Kelompok</label>
                <select id="group_id" name="group_id" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">-- Semua Kelompok --</option>
                    @foreach($groups as $item)
                        <option value="{{ $item->id }}" data-village-id="{{ $item->village_id }}" @selected($group?->id === $item->id)>{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="class_grade_id">Kelas KBM</label>
                <select id="class_grade_id" name="class_grade_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">-- Pilih --</option>
                    @foreach($classGrades as $item)
                        <option value="{{ $item->id }}" @selected($classGrade?->id === $item->id)>{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="academic_year_id">Tahun</label>
                <select id="academic_year_id" name="academic_year_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">-- Pilih --</option>
                    @foreach($academicYears as $year)
                        <option value="{{ $year->id }}" @selected($academicYearId === $year->id)>{{ $year->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="semester_id">Semester</label>
                <select id="semester_id" name="semester_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">-- Pilih --</option>
                    @foreach($semesters as $semester)
                        <option value="{{ $semester->id }}" @selected($semesterId === $semester->id)>{{ $semester->name }}</option>
                    @endforeach
                </select>
            </div>
            <input type="hidden" name="type" value="{{ $type }}">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="material_id">Materi</label>
                <select id="material_id" name="material_id[]" multiple required size="4" class="w-full rounded-lg border border-slate-300 px-3 py-2" @disabled($materials->isEmpty())>
                    @foreach($materials as $item)
                        <option value="{{ $item->id }}" @selected(in_array($item->id, $materialIds, true))>{{ $item->title }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-slate-500">Tahan Ctrl/Cmd (atau Shift) untuk pilih lebih dari satu materi.</p>
            </div>
            <div class="sm:col-span-3 lg:col-span-6">
                <button type="submit" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Tampilkan</button>
            </div>
        </form>
    </section>

    <script>
        (function () {
            const villageSelect = document.getElementById('village_id');
            const groupSelect = document.getElementById('group_id');
            if (!villageSelect || !groupSelect) {
                return;
            }

            const groupOptions = Array.from(groupSelect.options).filter((option) => option.value !== '');

            function applyVillageFilter() {
                const villageId = villageSelect.value;
                const selected = groupSelect.value;
                let selectedStillVisible = selected === '';

                groupOptions.forEach((option) => {
                    const matches = villageId === '' || option.dataset.villageId === villageId;
                    option.hidden = !matches;
                    option.disabled = !matches;
                    if (matches && option.value === selected) {
                        selectedStillVisible = true;
                    }
                });

                if (!selectedStillVisible) {
                    groupSelect.value = '';
                }
            }

            villageSelect.addEventListener('change', applyVillageFilter);
            applyVillageFilter();
        })();
    </script>

    @if (! empty($groupIds) && $classGrade && $semesterId && ! $materialCategory)
        <section class="rounded-xl border border-amber-200 bg-amber-50 p-6 text-sm text-amber-800">
            RPP kategori <strong>{{ $label }}</strong> untuk kelas <strong>{{ $classGrade->name }}</strong> pada semester terpilih belum diisi.
            Tambahkan dulu lewat menu <a href="{{ route('material-categories.index') }}" class="font-semibold underline">Kurikulum &rarr; Kategori Materi</a>
            (isi kolom Kode dengan <code class="rounded bg-amber-100 px-1">{{ $category }}</code>), lalu Bab Materi dan Materi di bawahnya.
        </section>
    @elseif (! empty($groupIds) && $classGrade && $selectedMaterials->isNotEmpty())
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="POST" action="{{ route('kontrol.'.$category.'.save') }}">
                @csrf
                <input type="hidden" name="group_id" value="{{ $group?->id }}">
                <input type="hidden" name="village_id" value="{{ $villageId }}">
                <input type="hidden" name="class_grade_id" value="{{ $classGrade->id }}">
                <input type="hidden" name="academic_year_id" value="{{ $academicYearId }}">
                <input type="hidden" name="semester_id" value="{{ $semesterId }}">
                <input type="hidden" name="type" value="{{ $type }}">
                @foreach($selectedMaterials as $materialItem)
                    <input type="hidden" name="material_id[]" value="{{ $materialItem->id }}">
                @endforeach

                @foreach($selectedMaterials as $materialItem)
                    <h3 class="mb-3 mt-6 text-sm font-semibold text-slate-900 first:mt-0">{{ $materialItem->title }}</h3>
                    <div class="overflow-auto sm:max-h-[70vh]">
                        <table class="data-table min-w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-200">
                                    <th class="py-3 pr-4">Generus</th>
                                    <th class="py-3 pr-4">Nilai</th>
                                    <th class="py-3 pr-4">Hasil</th>
                                    <th class="py-3 pr-4">Status</th>
                                    <th class="py-3">Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($roster as $item)
                                    @php($recorded = $existing[$materialItem->id][$item->id] ?? null)
                                    <tr class="border-b border-slate-100">
                                        <td class="py-3 pr-4 font-medium text-slate-900" data-primary>{{ $item->full_name }}</td>
                                        <td class="py-3 pr-4" data-label="Nilai">
                                            <input type="number" step="0.01" min="0" max="100" name="scores[{{ $materialItem->id }}][{{ $item->id }}][score]" value="{{ old("scores.{$materialItem->id}.{$item->id}.score", $recorded?->score) }}" class="w-24 rounded-lg border border-slate-300 px-2 py-1.5">
                                        </td>
                                        <td class="py-3 pr-4" data-label="Hasil">
                                            <input type="text" name="scores[{{ $materialItem->id }}][{{ $item->id }}][result]" value="{{ old("scores.{$materialItem->id}.{$item->id}.result", $recorded?->result) }}" placeholder="Otomatis" class="w-20 rounded-lg border border-slate-300 px-2 py-1.5">
                                        </td>
                                        <td class="py-3 pr-4" data-label="Status">
                                            <select name="scores[{{ $materialItem->id }}][{{ $item->id }}][status]" class="rounded-lg border border-slate-300 px-2 py-1.5">
                                                @php($currentStatus = old("scores.{$materialItem->id}.{$item->id}.status", $recorded?->status ?? 'completed'))
                                                <option value="scheduled" @selected($currentStatus === 'scheduled')>Terjadwal</option>
                                                <option value="completed" @selected($currentStatus === 'completed')>Selesai</option>
                                                <option value="failed" @selected($currentStatus === 'failed')>Gagal</option>
                                            </select>
                                        </td>
                                        <td class="py-3" data-label="Catatan">
                                            <input type="text" name="scores[{{ $materialItem->id }}][{{ $item->id }}][notes]" value="{{ old("scores.{$materialItem->id}.{$item->id}.notes", $recorded?->notes) }}" class="w-full min-w-40 rounded-lg border border-slate-300 px-2 py-1.5">
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-4"><x-empty-state title="Tidak ada generus aktif di kelompok &amp; kelas KBM ini." class="border-none bg-transparent" /></td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endforeach

                @if ($roster->isNotEmpty())
                    <p class="mt-4 text-xs text-slate-500">Baris tanpa nilai dan tanpa hasil tidak disimpan. Kosongkan kolom hasil agar huruf dan keterangan terisi otomatis dari master data Konversi Nilai. Nilai rapor akan terhitung otomatis dari rata-rata nilai kontrol ini dengan munaqosah pada semester yang sama.</p>
                    <button type="submit" class="mt-4 w-full rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 sm:w-auto">Simpan Nilai Kelompok</button>
                @endif
            </form>
        </section>
    @endif
@endsection
