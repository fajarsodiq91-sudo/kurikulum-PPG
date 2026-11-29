@extends('layouts.app')

@section('title', 'Edit Wali')
@section('page-title', 'Edit Wali')
@section('breadcrumb', 'Orang Tua / Wali / Edit Wali')

@section('content')
    @section('page-actions')
    <a href="{{ route('guardians.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Kembali ke data</a>
    @endsection

    <section class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('guardians.update', $guardian) }}">
            @csrf
            @method('PUT')
            @include('guardians.partials.fields')

            <button type="submit" class="mt-6 w-full rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">Simpan Perubahan</button>
        </form>

        <form method="POST" action="{{ route('guardians.destroy', $guardian) }}" class="mt-4 border-t border-slate-100 pt-4" onsubmit="return confirm(@js('Hapus '.$guardian->full_name.'? Tindakan ini tidak dapat dibatalkan.'))">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-full rounded-lg border border-rose-200 bg-white px-4 py-2.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-50">Hapus Wali</button>
        </form>
    </section>
@endsection
