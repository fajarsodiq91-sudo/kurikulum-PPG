@extends('layouts.app')

@section('title', 'Detail Guru')
@section('page-title', 'Detail Guru')
@section('breadcrumb', 'Guru / Detail Guru')

@section('content')
    @php
        $canManage = \App\Support\Access::can('manage-teachers');
        $canViewGenerus = \App\Support\Access::can('view-generus', 'manage-generus');
        $placement = collect([$teacher->region?->name, $teacher->village?->name, $teacher->group?->name])->filter()->implode(' / ') ?: '-';
        $dataDiri = [
            'Nomor Induk' => $teacher->registration_number,
            'Jenis Kelamin' => $teacher->gender ? ucfirst($teacher->gender) : null,
        ];

        if (auth()->check()) {
            $dataDiri['Nomor HP'] = $teacher->phone;
            $dataDiri['Email'] = $teacher->email;
        }
    @endphp

    @section('page-actions')
        <a href="{{ route('teachers.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Kembali ke data</a>
    @endsection

    <section class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="h-20 bg-gradient-to-r from-brand-900 via-brand-700 to-brand-500 sm:h-24"></div>
        <div class="flex flex-col gap-5 px-6 pb-6 sm:flex-row sm:items-end sm:justify-between">
            <div class="-mt-12 flex flex-col items-start gap-4 sm:flex-row sm:items-end">
                @if ($teacher->photo)
                    <img src="{{ route('teachers.photo', $teacher) }}" alt="Foto {{ $teacher->name }}" class="h-28 w-24 shrink-0 rounded-xl bg-white object-cover shadow-md ring-4 ring-white">
                @else
                    <span class="flex h-24 w-24 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-3xl font-bold text-brand-600 shadow-md ring-4 ring-white" aria-hidden="true">{{ str($teacher->name)->substr(0, 1)->upper() }}</span>
                @endif
                <div class="min-w-0">
                    <p class="font-mono text-xs text-slate-500">{{ $teacher->registration_number }}</p>
                    <h2 class="mt-0.5 text-2xl font-bold tracking-tight text-slate-950">{{ $teacher->name }}</h2>
                    <div class="mt-2">
                        <x-badge :color="$teacher->status === 'active' ? 'emerald' : 'slate'">{{ $teacher->status === 'active' ? 'Aktif' : 'Nonaktif' }}</x-badge>
                    </div>
                </div>
            </div>

            @if ($canManage)
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('teachers.edit', $teacher) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                        Edit
                    </a>
                    <a href="{{ route('teachers.id-card', $teacher) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0ZM3.75 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109" /></svg>
                        ID Card
                    </a>
                    <a href="{{ route('teachers.students.edit', $teacher) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Atur Murid</a>
                </div>
            @endif
        </div>

        <dl class="grid grid-cols-1 divide-y divide-slate-100 border-t border-slate-100 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <div class="px-6 py-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Penempatan</dt>
                <dd class="mt-1 text-sm font-medium text-slate-800">{{ $placement }}</dd>
            </div>
            <div class="px-6 py-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Mengampu</dt>
                <dd class="mt-1 text-sm font-medium text-slate-800">{{ $teacher->classGrades->isEmpty() ? 'Semua kelas' : $teacher->classGrades->pluck('name')->implode(', ') }}</dd>
            </div>
            <div class="px-6 py-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Murid Binaan</dt>
                <dd class="mt-1 text-sm font-medium text-slate-800">{{ $teacher->students->count() }} generus</dd>
            </div>
        </dl>
    </section>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
        <div class="flex flex-col gap-6">
            <x-card>
                <h3 class="font-bold text-slate-950">Data Diri</h3>
                <dl class="mt-4 grid gap-x-6 gap-y-4 sm:grid-cols-2">
                    @foreach ($dataDiri as $label => $value)
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $label }}</dt>
                            <dd class="mt-1 text-sm text-slate-800">{{ filled($value) ? $value : '-' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </x-card>

            <x-card>
                <h3 class="font-bold text-slate-950">Murid Binaan</h3>
                @if ($teacher->students->isNotEmpty())
                    <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ($teacher->students as $student)
                            <li class="flex items-center gap-3 rounded-xl border border-slate-100 p-2.5">
                                @if ($student->photo)
                                    <img src="{{ route('generus.photo', [$student, 'size' => 'thumb']) }}" alt="" loading="lazy" class="h-10 w-10 shrink-0 rounded-full object-cover">
                                @else
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-50 text-sm font-bold text-brand-600" aria-hidden="true">{{ str($student->full_name)->substr(0, 1)->upper() }}</span>
                                @endif
                                <div class="min-w-0">
                                    @if ($canViewGenerus)
                                        <a href="{{ route('generus.show', $student) }}" class="block truncate text-sm font-medium text-slate-900 hover:text-brand-600">{{ $student->full_name }}</a>
                                    @else
                                        <p class="truncate text-sm font-medium text-slate-900">{{ $student->full_name }}</p>
                                    @endif
                                    <p class="text-xs text-slate-500">{{ $student->learningClass?->name ? 'Kelas '.$student->learningClass->name : 'Kelas -' }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-empty-state class="mt-4 border-none bg-transparent" title="Belum ada murid binaan" />
                @endif
            </x-card>

            @if (filled($teacher->notes) && auth()->check())
                <x-card>
                    <h3 class="font-bold text-slate-950">Catatan</h3>
                    <p class="mt-3 whitespace-pre-line text-sm text-slate-700">{{ $teacher->notes }}</p>
                </x-card>
            @endif
        </div>

        <x-card class="self-start">
            <h3 class="font-bold text-slate-950">KBM Terakhir</h3>
            @if ($teacher->learningSessions->isNotEmpty())
                <ol class="mt-5">
                    @foreach ($teacher->learningSessions as $session)
                        <li class="relative pb-6 pl-7 last:pb-0">
                            @unless ($loop->last)
                                <span class="absolute left-[7px] top-4 h-full w-px bg-slate-200" aria-hidden="true"></span>
                            @endunless
                            <span class="absolute left-0 top-1 h-[15px] w-[15px] rounded-full bg-brand-500 ring-4 ring-brand-100" aria-hidden="true"></span>
                            <p class="text-sm font-semibold text-slate-900">{{ $session->material?->title ?? 'Materi -' }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $session->session_date ? \Illuminate\Support\Carbon::parse($session->session_date)->translatedFormat('d M Y') : '-' }}</p>
                        </li>
                    @endforeach
                </ol>
            @else
                <x-empty-state class="mt-4 border-none bg-transparent" title="Belum ada KBM" />
            @endif
        </x-card>
    </div>
@endsection
