@extends('layouts.app')

@section('title', 'Edit Munaqosah')
@section('page-title', 'Edit Munaqosah')
@section('breadcrumb', 'Munaqosah / Edit Munaqosah')

@section('content')
    @section('page-actions')
    <a href="{{ route('munaqosahs.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Kembali ke data</a>
    @endsection

    <section class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('munaqosahs.update', $munaqosah) }}">
            @csrf
            @method('PUT')
            @include('munaqosahs.partials.fields')

            <button type="submit" class="mt-6 w-full rounded-lg bg-brand-950 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800">Simpan Perubahan</button>
        </form>

        <form method="POST" action="{{ route('munaqosahs.destroy', $munaqosah) }}" class="mt-4 border-t border-slate-100 pt-4" onsubmit="return confirm(@js('Hapus munaqosah '.($munaqosah->generus?->full_name ?? '').'? Tindakan ini tidak dapat dibatalkan.'))">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-full rounded-lg border border-rose-200 bg-white px-4 py-2.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-50">Hapus Munaqosah</button>
        </form>
    </section>
@endsection
