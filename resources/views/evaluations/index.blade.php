@extends('layouts.app')

@section('title', 'Evaluasi')
@section('page-title', 'Evaluasi')
@section('breadcrumb', 'Evaluasi / Daftar Evaluasi')

@section('content')
    <x-filter-bar :action="route('evaluations.index')" :export-url="route('evaluations.export')" :import-url="\App\Support\Access::can('manage-evaluations') ? route('evaluations.import') : null" search-placeholder="Cari judul atau guru...">
            <x-filter-select name="tahun" label="Tahun" :options="$academicYears" />
            <x-filter-select name="semester" label="Semester" :options="$semesters" />
            <x-filter-select name="tipe" label="Tipe" :options="['quiz' => 'Quiz', 'assignment' => 'Tugas', 'exam' => 'Ujian']" />
            <x-filter-select name="status_evaluasi" label="Status" :options="['scheduled' => 'Terjadwal', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan']" />
    </x-filter-bar>

        <div class="grid gap-6 lg:grid-cols-[minmax(18rem,0.8fr)_minmax(0,1.5fr)]">
            @if (\App\Support\Access::can('manage-evaluations'))
            <div class="rounded-xl bg-white p-6 shadow-sm border border-slate-200">
                <h2 class="text-xl font-semibold mb-4">Tambah Evaluasi</h2>
                <form method="POST" action="{{ route('evaluations.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="teacher_id">Guru</label>
                        <select id="teacher_id" name="teacher_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            <option value="">-- Pilih --</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="material_id">Materi</label>
                        <select id="material_id" name="material_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            <option value="">-- Pilih --</option>
                            @foreach($materials as $material)
                                <option value="{{ $material->id }}">{{ $material->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="semester_id">Semester</label>
                        <select id="semester_id" name="semester_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            <option value="">-- Pilih --</option>
                            @foreach($semesters as $semester)
                                <option value="{{ $semester->id }}">{{ $semester->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="academic_year_id">Tahun</label>
                        <select id="academic_year_id" name="academic_year_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            <option value="">-- Pilih --</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}">{{ $year->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="title">Judul</label>
                        <input id="title" name="title" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="type">Tipe</label>
                        <select id="type" name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            <option value="quiz">Quiz</option>
                            <option value="assignment">Tugas</option>
                            <option value="exam">Ujian</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="scheduled_at">Tanggal</label>
                        <input id="scheduled_at" name="scheduled_at" type="date" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="status">Status</label>
                        <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            <option value="scheduled">Terjadwal</option>
                            <option value="completed">Selesai</option>
                            <option value="cancelled">Dibatalkan</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="notes">Catatan</label>
                        <textarea id="notes" name="notes" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2"></textarea>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">Simpan</button>
                </form>
            </div>
            @endif

            <div class="min-w-0 rounded-xl bg-white p-6 shadow-sm border border-slate-200">
                <h2 class="text-xl font-semibold mb-4">Daftar Evaluasi</h2>
                <div class="overflow-auto sm:max-h-[70vh]">
                    <table class="data-table min-w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200">
                                <th class="py-3 pr-4">Judul</th>
                                <th class="py-3 pr-4">Tipe</th>
                                <th class="py-3 pr-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($evaluations as $evaluation)
                                <tr class="border-b border-slate-100">
                                    <td class="py-3 pr-4" data-primary>{{ $evaluation->title }}</td>
                                    <td class="py-3 pr-4" data-label="Tipe">{{ $evaluation->type }}</td>
                                    <td class="py-3 pr-4" data-label="Status">{{ $evaluation->status }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-4"><x-empty-state filterable title="Belum ada evaluasi." class="border-none bg-transparent" /></td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $evaluations->links() }}</div>
            </div>
        </div>
    </div>
@endsection
