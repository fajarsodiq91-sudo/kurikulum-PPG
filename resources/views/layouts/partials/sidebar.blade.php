<div data-sidebar-header class="flex h-16 shrink-0 items-center gap-3 border-b border-white/10 px-4">
    <img src="{{ asset('images/logo-ppg-karawang-timur.png') }}" alt="Logo PPG Karawang Timur" class="h-10 w-10 shrink-0 rounded-full bg-white/95 object-contain p-0.5 shadow-md shadow-black/20">
    <div data-sidebar-label>
        <p class="text-sm font-bold leading-tight tracking-wide text-white">PPG Bidang Pendidikan</p>
        <p class="text-[11px] leading-tight text-brand-300">Karawang Timur</p>
    </div>
</div>

<div class="hidden items-center justify-end border-b border-white/10 px-3 py-1.5 lg:flex">
    <button type="button" data-sidebar-collapse-toggle aria-pressed="false" aria-label="Ringkas sidebar"
        class="inline-flex h-7 w-7 items-center justify-center rounded-md text-brand-300 transition hover:bg-white/10 hover:text-white">
        <svg data-sidebar-collapse-icon class="h-4 w-4 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="m11 17-5-5 5-5m7 10-5-5 5-5" />
        </svg>
    </button>
</div>

<div data-sidebar-label class="px-3 pt-3">
    <input type="search" data-sidebar-search placeholder="Cari menu..." aria-label="Cari menu"
        class="w-full rounded-lg border border-white/10 bg-white/10 px-3 py-2 text-xs text-white placeholder:text-brand-300/70 focus:border-brand-400 focus:bg-white/15 focus:outline-none focus:ring-1 focus:ring-brand-400">
</div>

<nav class="flex-1 space-y-0.5 overflow-y-auto px-3 py-3" aria-label="Navigasi utama">
    <p data-sidebar-empty class="hidden px-2 py-1.5 text-[12px] text-brand-300">Menu tidak ditemukan.</p>

    @php
        $navigationGroups = [
            ['label' => 'Utama', 'sections' => [
                ['label' => 'Dashboard', 'permission' => 'view-dashboard', 'route' => 'dashboard', 'icon' => 'home'],
                ['label' => 'Musyawaroh', 'permission' => ['view-tasks', 'manage-tasks'], 'route' => 'musyawaroh.index', 'icon' => 'clipboard-check'],
                ['label' => 'Tugas & Notulen', 'permission' => ['view-tasks', 'manage-tasks'], 'route' => 'tasks.index', 'icon' => 'book-open'],
                ['label' => 'Persetujuan Pendaftaran', 'permission' => ['manage-users', 'approve-registrations'], 'route' => 'registrations.pending', 'icon' => 'user-check'],
            ]],
            ['label' => 'Kesiswaan', 'sections' => [
                ['label' => 'Generus', 'permission' => ['view-generus', 'manage-generus'], 'icon' => 'academic-cap', 'items' => [
                    ['label' => 'Data Generus', 'route' => 'generus.index'],
                    ['label' => 'Tambah Generus', 'route' => 'generus.create', 'permission' => 'manage-generus'],
                ]],
                ['label' => 'Guru & Pelatihan', 'icon' => 'pencil', 'items' => [
                    ['label' => 'Data Guru', 'route' => 'teachers.index', 'permission' => ['view-teachers', 'manage-teachers']],
                    ['label' => 'Murid Saya', 'route' => 'my-students.edit', 'permission' => 'manage-my-students'],
                    ['label' => 'Program Pelatihan', 'route' => 'trainings.index', 'permission' => ['view-training', 'manage-training']],
                ]],
                ['label' => 'Orang Tua / Wali', 'permission' => ['view-guardians', 'manage-guardians'], 'icon' => 'users', 'items' => [
                    ['label' => 'Data Wali', 'route' => 'guardians.index'],
                    ['label' => 'Komunikasi Orang Tua', 'route' => 'parent-communications.index', 'permission' => ['view-parent-communications', 'manage-parent-communications']],
                ]],
                ['label' => 'Organisasi', 'permission' => ['view-organization-units', 'manage-organization-units'], 'icon' => 'grid', 'items' => [
                    ['label' => 'Struktur Organisasi', 'route' => 'organization-units.index'],
                ]],
            ]],
            ['label' => 'Kurikulum & Pembinaan', 'sections' => [
                ['label' => 'Master Data', 'permission' => 'view-master-data', 'icon' => 'database', 'items' => [
                    ['label' => 'Desa', 'route' => 'master-data.villages.index'],
                    ['label' => 'Kelompok', 'route' => 'master-data.groups.index'],
                    ['label' => 'Jenjang', 'route' => 'master-data.levels.index'],
                    ['label' => 'Kelas', 'route' => 'master-data.class-grades.index'],
                    ['label' => 'Tahun Akademik', 'route' => 'master-data.academic-years.index'],
                    ['label' => 'Semester', 'route' => 'master-data.semesters.index'],
                    ['label' => 'Konversi Nilai', 'route' => 'master-data.grade-scales.index'],
                    ['label' => 'Dapukan', 'route' => 'master-data.dapukans.index'],
                    ['label' => 'Tipe Kegiatan', 'route' => 'master-data.activity-types.index'],
                ]],
                ['label' => 'Kurikulum', 'icon' => 'book-open', 'items' => [
                    ['label' => 'Kategori Materi', 'route' => 'material-categories.index', 'permission' => ['view-learning-materials', 'manage-learning-materials']],
                    ['label' => 'Bab Materi', 'route' => 'material-chapters.index', 'permission' => ['view-learning-materials', 'manage-learning-materials']],
                    ['label' => 'Materi', 'route' => 'learning-materials.index', 'permission' => ['view-learning-materials', 'manage-learning-materials']],
                    ['label' => 'Klasifikasi Materi', 'route' => 'material-classifications.index', 'permission' => ['view-learning-materials', 'manage-learning-materials']],
                    ['label' => 'Item Kepribadian', 'route' => 'personality-items.index', 'permission' => ['view-personality-items', 'manage-personality-items']],
                    ['label' => 'Progress Tracking', 'route' => 'progress-tracks.index', 'permission' => ['view-progress-tracking', 'manage-progress-tracking']],
                    ['label' => 'Download File', 'route' => 'download-files.index', 'permission' => ['view-download-files', 'manage-download-files']],
                ]],
                ['label' => 'Kegiatan Pembinaan', 'icon' => 'clock', 'items' => [
                    ['label' => 'Jadwal Program', 'route' => 'activity-schedules.index', 'permission' => ['view-activity-schedules', 'manage-activity-schedules']],
                    ['label' => 'Pelaksanaan Program', 'route' => 'activity-executions.index', 'permission' => ['view-activity-executions', 'manage-activity-executions']],
                    ['label' => 'Milestone', 'route' => 'milestones.index', 'permission' => ['view-milestones', 'manage-milestones']],
                    ['label' => 'Sesi KBM', 'route' => 'learning-sessions.index', 'permission' => ['view-learning-sessions', 'manage-learning-sessions']],
                    ['label' => 'Mulai Sesi Hari Ini', 'route' => 'learning-sessions.today', 'permission' => ['manage-learning-attendance']],
                    ['label' => 'Jadwal KBM Default', 'route' => 'default-schedules.index', 'permission' => ['view-learning-sessions', 'manage-learning-sessions']],
                    ['label' => 'Jadwal KBM Default Kelompok', 'route' => 'group-default-schedules.index', 'permission' => ['manage-own-default-schedule']],
                    ['label' => 'Absensi Sesi', 'route' => 'session-attendances.index', 'permission' => ['view-learning-attendance', 'manage-learning-attendance']],
                ]],
                ['label' => 'Evaluasi & Ujian', 'icon' => 'check-circle', 'items' => [
                    ['label' => 'Evaluasi', 'route' => 'evaluations.index', 'permission' => ['view-evaluations', 'manage-evaluations']],
                    ['label' => 'Nilai Evaluasi', 'route' => 'evaluation-scores.index', 'permission' => ['view-evaluations', 'manage-evaluations']],
                    ['label' => 'Daftar Munaqosah', 'route' => 'munaqosahs.index', 'permission' => ['view-munaqosah', 'manage-munaqosah']],
                    ['label' => 'Jadwal Munaqosah Semester', 'route' => 'munaqosah-schedules.index', 'permission' => ['manage-munaqosah-schedule']],
                    ['label' => 'Akselerasi Munaqosah', 'route' => 'munaqosah-acceleration-requests.index', 'permission' => ['propose-munaqosah-acceleration', 'approve-munaqosah-acceleration']],
                    ['label' => 'Daftar Ujian', 'route' => 'ujians.index', 'permission' => ['view-ujian', 'manage-ujian']],
                    ['label' => 'Rapor Generus', 'route' => 'report-cards.index', 'permission' => ['view-report-cards', 'manage-report-cards']],
                    ['label' => 'Penerbitan Rapor', 'route' => 'report-card-publications.index', 'permission' => ['manage-report-card-publishing']],
                    ['label' => 'Konfirmasi Kenaikan Kelas', 'route' => 'report-card-group-confirmations.index', 'permission' => ['confirm-report-card-publishing']],
                ]],
                ['label' => 'Kontrol Harian', 'icon' => 'clipboard-check', 'items' => [
                    ['label' => 'Kontrol Bacaan', 'route' => 'reading-records.index', 'permission' => ['view-ujian', 'manage-ujian']],
                    ['label' => 'Kontrol Hafalan', 'route' => 'kontrol.hafalan', 'permission' => ['view-ujian', 'manage-ujian']],
                    ['label' => 'Kontrol Menulis', 'route' => 'kontrol.menulis', 'permission' => ['view-ujian', 'manage-ujian']],
                    ['label' => 'Kontrol Praktik Ibadah', 'route' => 'kontrol.praktik-ibadah', 'permission' => ['view-ujian', 'manage-ujian']],
                    ['label' => 'Kontrol Akhlaq', 'route' => 'kontrol.akhlaq', 'permission' => ['view-ujian', 'manage-ujian']],
                    ['label' => 'Kontrol Kemandirian', 'route' => 'kontrol.kemandirian', 'permission' => ['view-ujian', 'manage-ujian']],
                ]],
            ]],
            ['label' => 'Komunikasi & Laporan', 'sections' => [
                ['label' => 'Komunikasi & Berita', 'icon' => 'envelope', 'items' => [
                    ['label' => 'Pesan dan Riwayat', 'route' => 'communications.index', 'permission' => ['view-communication', 'manage-communication']],
                    ['label' => 'Berita', 'route' => 'announcements.index', 'permission' => ['view-announcements', 'manage-announcements']],
                ]],
                ['label' => 'Laporan', 'permission' => 'view-reports', 'route' => 'reports.index', 'icon' => 'chart-bar'],
            ]],
            ['label' => 'Pengaturan', 'sections' => [
                ['label' => 'Manajemen Pengguna', 'permission' => 'manage-users', 'icon' => 'cog', 'items' => [
                    ['label' => 'Data Pengguna', 'route' => 'users.index'],
                    ['label' => 'Data Peran', 'route' => 'roles.index'],
                    ['label' => 'Data Wajah', 'route' => 'face-enrollment.index'],
                ]],
                ['label' => 'Tampilan Landing Page', 'permission' => 'manage-users', 'route' => 'landing-settings.edit', 'icon' => 'home'],
                ['label' => 'Tutorial', 'route' => 'tutorial', 'icon' => 'question-circle'],
            ]],
        ];
    @endphp

    @foreach ($navigationGroups as $group)
        @php
            $groupSections = collect($group['sections'])->filter(function ($section) {
                $sectionPermission = $section['permission'] ?? null;

                return (! $sectionPermission || \App\Support\Access::can(...\Illuminate\Support\Arr::wrap($sectionPermission)))
                    && (isset($section['route']) || collect($section['items'] ?? [])->contains(fn ($item) => ! isset($item['permission']) || \App\Support\Access::can(...\Illuminate\Support\Arr::wrap($item['permission']))));
            });
        @endphp

        @if ($groupSections->isNotEmpty())
            <div data-sidebar-group class="pt-2 first:pt-0">
                <p data-sidebar-group-label class="px-2 pb-1 text-[10px] font-bold uppercase tracking-[0.14em] text-brand-400">{{ $group['label'] }}</p>

                @foreach ($groupSections as $section)
                    @php
                        $visibleItems = collect($section['items'] ?? [])->filter(fn ($item) => ! isset($item['permission']) || \App\Support\Access::can(...\Illuminate\Support\Arr::wrap($item['permission'])));
                        $isActive = isset($section['route'])
                            ? request()->routeIs($section['route'])
                            : $visibleItems->contains(fn ($item) => request()->routeIs($item['route']));
                    @endphp

                    @if (isset($section['route']))
                        <a data-sidebar-section href="{{ route($section['route']) }}" title="{{ $section['label'] }}" class="flex items-center gap-2.5 rounded-lg border-l-2 px-2.5 py-1.5 text-[13px] font-semibold transition {{ $isActive ? 'border-amber-400 bg-white/15 text-white shadow-sm' : 'border-transparent text-brand-100/85 hover:bg-white/10 hover:text-white' }}">
                            <x-sidebar-icon :name="$section['icon'] ?? 'dot'" class="h-4 w-4 shrink-0" />
                            <span data-sidebar-label>{{ $section['label'] }}</span>
                        </a>
                    @else
                        <details data-sidebar-section data-sidebar-accordion data-initial-open="{{ $isActive ? '1' : '0' }}" class="group" @if ($isActive) open @endif>
                            <summary title="{{ $section['label'] }}" class="flex cursor-pointer list-none items-center justify-between rounded-lg border-l-2 px-2.5 py-1.5 text-[13px] font-semibold transition [&::-webkit-details-marker]:hidden {{ $isActive ? 'border-amber-400 bg-white/5 text-white hover:bg-white/10' : 'border-transparent text-brand-100/85 hover:bg-white/10 hover:text-white' }}">
                                <span class="flex items-center gap-2.5">
                                    <x-sidebar-icon :name="$section['icon'] ?? 'dot'" class="h-4 w-4 shrink-0" />
                                    <span data-sidebar-label>{{ $section['label'] }}</span>
                                </span>
                                <span data-sidebar-label class="text-[9px] text-brand-300 transition-transform duration-200 group-open:rotate-180">▾</span>
                            </summary>
                            <div data-sidebar-label class="ml-[15px] space-y-0.5 border-l border-white/15 py-1 pl-4">
                                @foreach ($visibleItems as $item)
                                    <a href="{{ route($item['route']) }}" class="block rounded-md px-2 py-1 text-[12px] transition {{ request()->routeIs($item['route']) ? 'bg-amber-400/15 font-semibold text-amber-300' : 'text-brand-200/80 hover:bg-white/10 hover:text-white' }}">
                                        {{ $item['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </details>
                    @endif
                @endforeach
            </div>
        @endif
    @endforeach
</nav>

<div class="shrink-0 border-t border-white/10 p-3">
    <a href="{{ auth()->check() ? route('profile.edit') : route('login') }}" title="{{ auth()->user()->name ?? 'Tamu' }}" data-sidebar-section class="flex items-center gap-3 rounded-xl bg-white/5 p-2 transition hover:bg-white/10">
        <span class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full bg-brand-600 text-sm font-bold text-white ring-2 ring-white/20">
            @if (auth()->user()?->photo)
                <img src="{{ route('users.photo', auth()->user()) }}" alt="{{ auth()->user()->name }}" class="h-full w-full object-cover">
            @else
                {{ str(auth()->user()->name ?? 'Tamu')->substr(0, 1)->upper() }}
            @endif
        </span>
        <span data-sidebar-label class="min-w-0">
            <span class="block truncate text-sm font-semibold text-white">{{ auth()->user()->name ?? 'Tamu' }}</span>
            <span class="block truncate text-[11px] text-brand-300">{{ \App\Support\Access::currentRoleLabel() }}</span>
        </span>
    </a>
    <a data-sidebar-label href="https://alfajarlogic.com/" target="_blank" rel="noopener noreferrer" class="mt-2 flex items-center justify-center gap-1.5 text-[11px] text-brand-400 transition hover:text-brand-200">
        <span>developed by alfajarlogic.com</span>
    </a>
</div>
