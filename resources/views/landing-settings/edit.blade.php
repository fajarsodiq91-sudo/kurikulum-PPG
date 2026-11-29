@extends('layouts.app')

@section('title', 'Tampilan Landing Page')
@section('page-title', 'Tampilan Landing Page')
@section('breadcrumb', 'Pengaturan / Tampilan Landing Page')

@section('content')
    @section('page-actions')
    <a href="{{ route('landing') }}" target="_blank" rel="noopener" class="inline-flex shrink-0 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
        Lihat Landing Page
    </a>
    @endsection

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-card>
            <h3 class="text-lg font-semibold text-slate-900">Foto Saat Ini</h3>
            <div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                @if ($heroImageUrl)
                    <img src="{{ $heroImageUrl }}" alt="Foto latar landing page" class="aspect-video w-full object-cover">
                @else
                    <div class="flex aspect-video w-full items-center justify-center px-6 text-center text-sm text-slate-500">
                        Belum ada foto. Landing page memakai tampilan bawaan tanpa foto.
                    </div>
                @endif
            </div>

            @if ($heroImageUrl)
                <form method="POST" action="{{ route('landing-settings.destroy') }}" class="mt-4" onsubmit="return confirm('Hapus foto landing page? Halaman depan akan kembali ke tampilan bawaan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center rounded-lg border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50">
                        Hapus Foto
                    </button>
                </form>
            @endif
        </x-card>

        <x-card>
            <h3 class="text-lg font-semibold text-slate-900">{{ $heroImageUrl ? 'Ganti Foto' : 'Unggah Foto' }}</h3>
            <p class="mt-1 text-sm text-slate-500">Gunakan foto mendatar (landscape) minimal 1600 px lebarnya. Format JPG, PNG, atau WEBP, maksimal 5 MB.</p>

            <form method="POST" action="{{ route('landing-settings.update') }}" enctype="multipart/form-data" class="mt-4">
                @csrf
                @method('PUT')

                <input id="hero_image" name="hero_image" type="file" accept="image/jpeg,image/png,image/webp" required
                    class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                @error('hero_image')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror

                <img id="hero_image_preview" alt="Pratinjau foto baru" class="mt-4 hidden aspect-video w-full rounded-xl border border-slate-200 object-cover">

                <button type="submit" class="mt-4 inline-flex items-center rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                    Simpan Foto
                </button>
            </form>
        </x-card>
    </div>

    <x-card class="mt-6">
        <h3 class="text-lg font-semibold text-slate-900">Kontak &amp; Lokasi</h3>
        <p class="mt-1 text-sm text-slate-500">Ditampilkan di bagian bawah landing page. Kosongkan kolom yang tidak ingin ditampilkan. Peta dibuat otomatis dari alamat.</p>

        <form method="POST" action="{{ route('landing-settings.contact.update') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
            @csrf
            @method('PUT')
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700" for="whatsapp">Nomor WhatsApp</label>
                <input id="whatsapp" name="whatsapp" type="tel" inputmode="tel" placeholder="0812 3456 7890" value="{{ old('whatsapp', $contact['whatsapp']) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700" for="email">Email</label>
                <input id="email" name="email" type="email" placeholder="admin@contoh.com" value="{{ old('email', $contact['email']) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="address">Alamat</label>
                <textarea id="address" name="address" rows="2" placeholder="Nama jalan, desa/kelurahan, kecamatan, Karawang" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('address', $contact['address']) }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="hours">Jam Layanan</label>
                <input id="hours" name="hours" type="text" placeholder="Senin–Sabtu, 16.00–21.00 WIB" value="{{ old('hours', $contact['hours']) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="inline-flex items-center rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">Simpan Kontak</button>
            </div>
        </form>
    </x-card>

    <script>
        document.getElementById('hero_image').addEventListener('change', (event) => {
            const preview = document.getElementById('hero_image_preview');
            const [file] = event.target.files;
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }
        });
    </script>
@endsection
