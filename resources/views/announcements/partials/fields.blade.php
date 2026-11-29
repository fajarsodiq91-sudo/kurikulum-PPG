@php
    $announcement ??= null;
    $defaultEventDate ??= null;
@endphp

<div class="mb-4">
    <label class="mb-2 block text-sm font-medium" for="title">Judul</label>
    <input id="title" name="title" type="text" required value="{{ old('title', $announcement?->title) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
</div>

<div class="mb-4">
    <label class="mb-2 block text-sm font-medium" for="body">Isi Berita</label>
    <textarea id="body" name="body" rows="6" required class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('body', $announcement?->body) }}</textarea>
</div>

<div class="mb-4">
    <label class="mb-2 block text-sm font-medium" for="image">Gambar / Foto</label>
    @if ($announcement?->image)
        <img src="{{ $announcement->imageUrl() }}" alt="{{ $announcement->title }}" class="mb-2 h-24 w-full rounded-lg object-cover">
    @endif
    <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp" class="w-full rounded-lg border border-slate-300 px-3 py-2">
</div>

<div class="mb-4">
    <label class="mb-2 block text-sm font-medium" for="social_url">Link Media Sosial (opsional)</label>
    <input id="social_url" name="social_url" type="url" inputmode="url" placeholder="https://www.instagram.com/p/..." value="{{ old('social_url', $announcement?->social_url) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
    <p class="mt-1 text-xs text-slate-500">Tempel link postingan Instagram, Facebook, YouTube, atau TikTok. Berita akan membuka postingan itu saat diklik. Untuk Instagram, Facebook, dan TikTok, unggah screenshot postingan sebagai Gambar / Foto agar ada previewnya. Untuk YouTube, thumbnail video dipakai otomatis jika gambar dikosongkan.</p>
    @error('social_url')
        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label class="mb-2 block text-sm font-medium" for="template">Template Tampilan</label>
    <select id="template" name="template" class="w-full rounded-lg border border-slate-300 px-3 py-2">
        @foreach ($templates as $value => $label)
            <option value="{{ $value }}" @selected(old('template', $announcement?->template) === $value)>{{ $label }}</option>
        @endforeach
    </select>
</div>

<div class="mb-4">
    <label class="mb-2 block text-sm font-medium" for="status">Status</label>
    <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2">
        <option value="published" @selected(old('status', $announcement?->status ?? 'published') === 'published')>Terbit</option>
        <option value="draft" @selected(old('status', $announcement?->status) === 'draft')>Draft</option>
    </select>
</div>

<div class="mb-4">
    <input type="hidden" name="show_on_landing" value="0">
    <label class="flex items-start gap-3 rounded-lg border border-slate-300 px-3 py-2.5" for="show_on_landing">
        <input id="show_on_landing" name="show_on_landing" type="checkbox" value="1" @checked(old('show_on_landing', $announcement?->show_on_landing)) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand-600">
        <span>
            <span class="block text-sm font-medium">Tampilkan di landing page</span>
            <span class="mt-0.5 block text-xs text-slate-500">Berita akan terlihat oleh siapa pun yang membuka halaman depan website, tanpa login. Hanya berlaku jika status Terbit.</span>
        </span>
    </label>
</div>

<div class="mb-4">
    <label class="mb-2 block text-sm font-medium" for="event_date">Tanggal Acara (opsional, untuk event/program)</label>
    <input id="event_date" name="event_date" type="date" value="{{ old('event_date', $announcement?->event_date?->toDateString() ?? $defaultEventDate) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
    <p class="mt-1 text-xs text-slate-500">Diisi jika ini adalah event/program pada tanggal tertentu, supaya muncul di Kalender KBM dashboard.</p>
</div>

<div class="mb-4" data-recipient-picker>
    <label class="mb-2 block text-sm font-medium">Penerima Pemberitahuan Email (opsional)</label>
    <p class="mb-2 text-xs text-slate-500">Centang pengurus/kelompok yang dituju. Kosongkan untuk mengirim ke semua pengguna aktif seperti biasa.</p>
    <input type="text" data-recipient-search placeholder="Cari nama pengurus..." class="mb-3 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    @php $oldRecipients = collect(old('recipients', $announcement?->recipients->pluck('id')->all() ?? []))->map(fn ($id) => (int) $id); @endphp
    @forelse ($tree as $node)
        @include('announcements.partials.recipient-tree', ['node' => $node, 'level' => 0])
    @empty
        <p class="text-sm text-slate-400">Tidak ada data kepengurusan yang bisa ditampilkan untuk akun Anda.</p>
    @endforelse
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkedIds = @json($oldRecipients ?? []);

        document.querySelectorAll('[data-recipient-picker] input[name="recipients[]"]').forEach(function (box) {
            if (checkedIds.includes(parseInt(box.value, 10))) {
                box.checked = true;
            }
        });

        document.querySelectorAll('[data-recipient-picker] [data-recipient-group]').forEach(function (group) {
            const toggle = group.querySelector('[data-group-toggle]');
            const members = group.querySelectorAll('[data-group-member]');

            function sync() {
                const checkedCount = Array.from(members).filter((m) => m.checked).length;
                toggle.checked = members.length > 0 && checkedCount === members.length;
                toggle.indeterminate = checkedCount > 0 && !toggle.checked;
            }

            toggle.addEventListener('change', function () {
                members.forEach((m) => { m.checked = toggle.checked; });
                sync();
            });

            members.forEach((m) => m.addEventListener('change', sync));
            sync();
        });

        function setNodeOpen(node, open) {
            node.querySelector(':scope > [data-node-body]').classList.toggle('hidden', !open);
            node.querySelector(':scope > [data-node-toggle] [data-node-chevron]').classList.toggle('rotate-90', open);
            node.querySelector(':scope > [data-node-toggle]').setAttribute('aria-expanded', String(open));
        }

        function resetNodes() {
            document.querySelectorAll('[data-recipient-picker] [data-recipient-node]').forEach(function (node) {
                setNodeOpen(node, node.querySelector('input[name="recipients[]"]:checked') !== null);
            });
        }

        document.querySelectorAll('[data-recipient-picker] [data-node-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                const node = button.closest('[data-recipient-node]');
                setNodeOpen(node, node.querySelector(':scope > [data-node-body]').classList.contains('hidden'));
            });
        });

        resetNodes();

        const search = document.querySelector('[data-recipient-search]');

        if (search) {
            search.addEventListener('input', function () {
                const query = search.value.trim().toLowerCase();

                document.querySelectorAll('[data-recipient-picker] label').forEach(function (label) {
                    const input = label.querySelector('input[name="recipients[]"]');

                    if (!input) {
                        return;
                    }

                    label.classList.toggle('hidden', query !== '' && !label.textContent.toLowerCase().includes(query));
                });

                if (query === '') {
                    resetNodes();
                } else {
                    document.querySelectorAll('[data-recipient-picker] [data-recipient-node]').forEach(function (node) {
                        setNodeOpen(node, true);
                    });
                }
            });
        }
    });
</script>
