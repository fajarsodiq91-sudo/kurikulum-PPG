@extends('layouts.app')

@section('title', 'Jadwal Kegiatan')
@section('page-title', 'Jadwal Kegiatan')
@section('breadcrumb', 'Program Pembinaan / Jadwal Program')

@section('content')
    @include('layouts.partials.spreadsheet-tools', ['exportUrl' => route('activity-schedules.export'), 'importUrl' => \App\Support\Access::can('manage-activity-schedules') ? route('activity-schedules.import') : null])

    <div class="grid gap-6 lg:grid-cols-3">
        @if (\App\Support\Access::can('manage-activity-schedules'))
            <x-card class="lg:col-span-1">
                <h2 class="mb-4 text-xl font-semibold">Tambah Kegiatan</h2>
                <form method="POST" action="{{ route('activity-schedules.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="organization_unit_id">Unit Organisasi</label>
                        <select id="organization_unit_id" name="organization_unit_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            <option value="">-- Pilih --</option>
                            @foreach($organizationUnits as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="title">Judul Kegiatan</label>
                        <input id="title" name="title" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="type">Tipe Kegiatan</label>
                        <select id="type" name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            <option value="meeting">Rapat</option>
                            <option value="training">Pelatihan</option>
                            <option value="monitoring">Monitoring</option>
                            <option value="evaluation">Evaluasi</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="scheduled_at">Tanggal Mulai</label>
                        <input id="scheduled_at" name="scheduled_at" type="datetime-local" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="end_at">Tanggal Selesai</label>
                        <input id="end_at" name="end_at" type="datetime-local" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="location">Lokasi</label>
                        <input id="location" name="location" type="text" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="status">Status</label>
                        <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            <option value="planned">Direncanakan</option>
                            <option value="confirmed">Dikonfirmasi</option>
                            <option value="completed">Selesai</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2" for="notes">Catatan</label>
                        <textarea id="notes" name="notes" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2"></textarea>
                    </div>
                    <div class="mb-4">
                        <input type="hidden" name="show_on_landing" value="0">
                        <label class="inline-flex items-start gap-2 text-sm">
                            <input type="checkbox" name="show_on_landing" value="1" class="mt-0.5" @checked(old('show_on_landing'))>
                            <span>Tampilkan di landing page<span class="block text-xs text-slate-500">Muncul di Kalender Pendidikan halaman depan dan bisa dilihat siapa pun tanpa login.</span></span>
                        </label>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">Simpan</button>
                </form>
            </x-card>
        @endif

        <x-card class="lg:col-span-2">
            <h2 class="mb-4 text-xl font-semibold">Daftar Kegiatan</h2>
            <div class="overflow-auto sm:max-h-[70vh]">
                <table class="data-table min-w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="py-3 pr-4">Judul</th>
                            <th class="py-3 pr-4">Unit</th>
                            <th class="py-3 pr-4">Tanggal</th>
                            <th class="py-3 pr-4">Landing Page</th>
                            @if (\App\Support\Access::can('manage-activity-schedules'))
                                <th class="py-3 pr-4 text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activitySchedules as $schedule)
                            <tr class="border-b border-slate-100">
                                <td class="py-3 pr-4" data-primary>{{ $schedule->title }}</td>
                                <td class="py-3 pr-4" data-label="Unit">{{ $schedule->organizationUnit?->name ?? '-' }}</td>
                                @php
                                    $startsAt = \Illuminate\Support\Carbon::parse($schedule->scheduled_at);
                                    $endsAt = $schedule->end_at ? \Illuminate\Support\Carbon::parse($schedule->end_at) : null;
                                @endphp
                                <td class="py-3 pr-4 whitespace-nowrap" data-label="Tanggal">
                                    {{ $startsAt->format('d/m/Y H:i') }}
                                    @if ($endsAt)
                                        <span class="block text-xs text-slate-500">s/d {{ $endsAt->format($endsAt->isSameDay($startsAt) ? 'H:i' : 'd/m/Y H:i') }}</span>
                                    @endif
                                </td>
                                <td class="py-3 pr-4" data-label="Landing Page">
                                    @if (\App\Support\Access::can('manage-activity-schedules'))
                                        <form method="POST" action="{{ route('activity-schedules.landing.toggle', $schedule) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" title="{{ $schedule->show_on_landing ? 'Klik untuk menyembunyikan dari landing page' : 'Klik untuk menampilkan di landing page' }}"
                                                @class(['rounded-full px-2.5 py-1 text-xs font-semibold transition', 'bg-brand-100 text-brand-700 hover:bg-brand-200' => $schedule->show_on_landing, 'bg-slate-100 text-slate-500 hover:bg-slate-200' => ! $schedule->show_on_landing])>
                                                {{ $schedule->show_on_landing ? 'Publik' : 'Internal' }}
                                            </button>
                                        </form>
                                    @else
                                        <x-badge :color="$schedule->show_on_landing ? 'brand' : 'slate'">{{ $schedule->show_on_landing ? 'Publik' : 'Internal' }}</x-badge>
                                    @endif
                                </td>
                                @if (\App\Support\Access::can('manage-activity-schedules'))
                                    <td class="py-3 pr-4 text-right whitespace-nowrap" data-actions>
                                        <div class="flex items-center justify-end gap-1">
                                            <x-action-icon
                                                type="button"
                                                label="Ubah"
                                                color="amber"
                                                data-edit-activity-schedule
                                                data-action="{{ route('activity-schedules.update', $schedule) }}"
                                                data-organization-unit-id="{{ $schedule->organization_unit_id }}"
                                                data-title="{{ $schedule->title }}"
                                                data-type="{{ $schedule->type }}"
                                                data-scheduled-at="{{ $startsAt->format('Y-m-d\TH:i') }}"
                                                data-end-at="{{ $endsAt?->format('Y-m-d\TH:i') }}"
                                                data-location="{{ $schedule->location }}"
                                                data-status="{{ $schedule->status }}"
                                                data-notes="{{ $schedule->notes }}"
                                                data-show-on-landing="{{ $schedule->show_on_landing ? '1' : '0' }}"
                                            ><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg></x-action-icon>
                                            <form method="POST" action="{{ route('activity-schedules.destroy', $schedule) }}" onsubmit="return confirm(@js('Hapus jadwal '.$schedule->title.'? Tindakan ini tidak dapat dibatalkan.'))">
                                                @csrf
                                                @method('DELETE')
                                                <x-action-icon label="Hapus" color="rose" type="submit"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg></x-action-icon>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6"><x-empty-state title="Belum ada jadwal kegiatan." class="border-none bg-transparent" /></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $activitySchedules->links() }}</div>
        </x-card>
    </div>

    @if (\App\Support\Access::can('manage-activity-schedules'))
        <div id="edit-activity-schedule-backdrop" class="fixed inset-0 z-40 hidden bg-slate-900/50" data-edit-activity-schedule-close></div>

        <div id="edit-activity-schedule-modal" class="fixed inset-0 z-50 hidden overflow-y-auto p-4 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="edit-activity-schedule-title">
            <div class="mx-auto my-6 w-full max-w-lg">
                <x-card class="relative">
                    <button type="button" class="absolute right-4 top-4 text-xl leading-none text-slate-400 hover:text-slate-700" aria-label="Tutup" data-edit-activity-schedule-close>&times;</button>
                    <h2 id="edit-activity-schedule-title" class="mb-4 text-xl font-semibold">Ubah Kegiatan</h2>
                    <form method="POST" id="edit-activity-schedule-form">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label class="mb-2 block text-sm font-medium" for="edit_organization_unit_id">Unit Organisasi</label>
                            <select id="edit_organization_unit_id" name="organization_unit_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                                @foreach ($organizationUnits as $unit)
                                    <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="mb-2 block text-sm font-medium" for="edit_title">Judul Kegiatan</label>
                            <input id="edit_title" name="title" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                        </div>
                        <div class="mb-4">
                            <label class="mb-2 block text-sm font-medium" for="edit_type">Tipe Kegiatan</label>
                            <select id="edit_type" name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                                <option value="meeting">Rapat</option>
                                <option value="training">Pelatihan</option>
                                <option value="monitoring">Monitoring</option>
                                <option value="evaluation">Evaluasi</option>
                            </select>
                        </div>
                        <div class="mb-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-medium" for="edit_scheduled_at">Tanggal Mulai</label>
                                <input id="edit_scheduled_at" name="scheduled_at" type="datetime-local" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-medium" for="edit_end_at">Tanggal Selesai</label>
                                <input id="edit_end_at" name="end_at" type="datetime-local" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="mb-2 block text-sm font-medium" for="edit_location">Lokasi</label>
                            <input id="edit_location" name="location" type="text" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                        </div>
                        <div class="mb-4">
                            <label class="mb-2 block text-sm font-medium" for="edit_status">Status</label>
                            <select id="edit_status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                                <option value="planned">Direncanakan</option>
                                <option value="confirmed">Dikonfirmasi</option>
                                <option value="completed">Selesai</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="mb-2 block text-sm font-medium" for="edit_notes">Catatan</label>
                            <textarea id="edit_notes" name="notes" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2"></textarea>
                        </div>
                        <div class="mb-4">
                            <input type="hidden" name="show_on_landing" value="0">
                            <label class="inline-flex items-start gap-2 text-sm">
                                <input id="edit_show_on_landing" type="checkbox" name="show_on_landing" value="1" class="mt-0.5">
                                <span>Tampilkan di landing page<span class="block text-xs text-slate-500">Muncul di Kalender Pendidikan halaman depan dan bisa dilihat siapa pun tanpa login.</span></span>
                            </label>
                        </div>
                        <button type="submit" class="w-full rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">Simpan Perubahan</button>
                    </form>
                </x-card>
            </div>
        </div>

        <script>
            (function () {
                const backdrop = document.getElementById('edit-activity-schedule-backdrop');
                const modal = document.getElementById('edit-activity-schedule-modal');
                const form = document.getElementById('edit-activity-schedule-form');
                const setValue = (id, value) => { form.querySelector(id).value = value ?? ''; };
                const ensureOption = (select, value) => {
                    if (value && ![...select.options].some((option) => option.value === value)) {
                        select.add(new Option(value, value));
                    }
                    select.value = value;
                };

                const closeModal = () => {
                    backdrop.classList.add('hidden');
                    modal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                };

                document.querySelectorAll('[data-edit-activity-schedule]').forEach((button) => {
                    button.addEventListener('click', () => {
                        const data = button.dataset;
                        form.action = data.action;
                        ensureOption(form.querySelector('#edit_organization_unit_id'), data.organizationUnitId);
                        setValue('#edit_title', data.title);
                        ensureOption(form.querySelector('#edit_type'), data.type);
                        setValue('#edit_scheduled_at', data.scheduledAt);
                        setValue('#edit_end_at', data.endAt);
                        setValue('#edit_location', data.location);
                        ensureOption(form.querySelector('#edit_status'), data.status);
                        setValue('#edit_notes', data.notes);
                        form.querySelector('#edit_show_on_landing').checked = data.showOnLanding === '1';
                        backdrop.classList.remove('hidden');
                        modal.classList.remove('hidden');
                        document.body.classList.add('overflow-hidden');
                    });
                });

                document.querySelectorAll('[data-edit-activity-schedule-close]').forEach((element) => element.addEventListener('click', closeModal));
                modal.addEventListener('click', (event) => {
                    if (event.target === modal) {
                        closeModal();
                    }
                });
            })();
        </script>
    @endif
@endsection
