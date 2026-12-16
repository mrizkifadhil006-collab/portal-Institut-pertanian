<x-layouts.admin title="Dashboard Admin" pageTitle="Ringkasan Dashboard Admin" moduleCode="MODUL-DASHBOARD">
    <section aria-label="Statistik Portal" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <article class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant p-6 shadow-sm flex flex-col gap-2">
            <header class="flex items-center justify-between">
                <h2 class="font-label text-label-md text-light-on-surface-variant">Total Berita</h2>
                <span class="material-symbols-outlined text-light-primary" aria-hidden="true">newspaper</span>
            </header>
            <p class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stats['news'] }}</p>
            <span class="font-body text-body-sm text-light-on-surface-variant">Data dari modul berita</span>
        </article>
        <article class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant p-6 shadow-sm flex flex-col gap-2">
            <header class="flex items-center justify-between">
                <h2 class="font-label text-label-md text-light-on-surface-variant">Total Prestasi</h2>
                <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">emoji_events</span>
            </header>
            <p class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stats['achievements'] }}</p>
            <span class="font-body text-body-sm text-light-on-surface-variant">Data dari modul prestasi</span>
        </article>
        <article class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant p-6 shadow-sm flex flex-col gap-2">
            <header class="flex items-center justify-between">
                <h2 class="font-label text-label-md text-light-on-surface-variant">Pengguna Terdaftar</h2>
                <span class="material-symbols-outlined text-light-primary" aria-hidden="true">group</span>
            </header>
            <p class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stats['users'] }}</p>
            <span class="font-body text-body-sm text-light-on-surface-variant">Akun admin & editor</span>
        </article>
        <article class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant p-6 shadow-sm flex flex-col gap-2">
            <header class="flex items-center justify-between">
                <h2 class="font-label text-label-md text-light-on-surface-variant">Total Pengumuman</h2>
                <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">campaign</span>
            </header>
            <p class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stats['announcements'] }}</p>
            <span class="font-body text-body-sm text-light-on-surface-variant">Informasi kampus terbaru</span>
        </article>
    </section>

    <section class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant overflow-hidden">
        <div class="px-6 py-4 border-b border-light-outline-variant flex items-center justify-between gap-4">
            <div>
                <h2 class="font-headline text-headline-md text-light-primary">Berita Terbaru</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Ringkasan konten berita terbaru di sistem.</p>
            </div>
            @if(auth()->user()?->hasRole(\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_EDITOR))
                <a href="{{ route('admin.news.index') }}" class="font-label text-label-lg text-light-primary hover:underline">Kelola Berita</a>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-primary">Judul</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-primary">Kategori</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-primary">Status</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-primary">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse($recentNews as $item)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-4 py-3 text-body-md text-light-on-surface">{{ $item->title }}</td>
                            <td class="px-4 py-3 text-body-sm text-light-on-surface-variant">{{ $item->category }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full font-label text-label-md {{ $item->status === 'published' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                                    {{ $item->status === 'published' ? 'Terbit' : 'Draf' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-body-sm text-light-on-surface-variant tabular-nums">{{ optional($item->published_at)->format('d M Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-body-md text-light-on-surface-variant">Belum ada data berita.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant overflow-hidden">
            <div class="px-6 py-4 border-b border-light-outline-variant">
                <h2 class="font-headline text-headline-md text-light-primary">Prestasi Terbaru</h2>
            </div>
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Judul</th>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Tingkat</th>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Tahun</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse($recentAchievements as $item)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-4 py-3 text-body-md text-light-on-surface">{{ $item->title }}</td>
                            <td class="px-4 py-3 text-body-sm text-light-on-surface-variant">{{ $item->level }}</td>
                            <td class="px-4 py-3 text-body-sm text-light-on-surface-variant tabular-nums">{{ $item->year }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-body-md text-light-on-surface-variant">Belum ada data prestasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant overflow-hidden">
            <div class="px-6 py-4 border-b border-light-outline-variant">
                <h2 class="font-headline text-headline-md text-light-primary">Pengumuman Terbaru</h2>
            </div>
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Judul</th>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse($recentAnnouncements as $item)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-4 py-3 text-body-md text-light-on-surface">{{ $item->title }}</td>
                            <td class="px-4 py-3 text-body-sm text-light-on-surface-variant tabular-nums">{{ optional($item->published_at)->format('d M Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="px-4 py-6 text-center text-body-md text-light-on-surface-variant">Belum ada pengumuman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
