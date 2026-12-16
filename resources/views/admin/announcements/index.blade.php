<x-layouts.admin title="Pengumuman" pageTitle="Pengumuman Kampus" moduleCode="MODUL-PENGUMUMAN-01">
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-lg items-start">
        <section class="xl:col-span-7 bg-light-surface-container-lowest rounded-md border border-light-outline-variant overflow-hidden">
            <div class="px-6 py-4 border-b border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="font-headline text-headline-md text-light-primary">Daftar Pengumuman</h2>
                    <p class="font-body text-body-sm text-light-on-surface-variant mt-1">
                        Total {{ $announcements->total() }} entri &middot; halaman {{ $announcements->currentPage() }}
                    </p>
                </div>
                <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center gap-2 rounded bg-light-primary text-light-on-primary px-4 py-2 font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                    <span>Tambah Pengumuman</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.announcements.index') }}" class="px-6 py-4 border-b border-light-outline-variant">
                <label class="relative block">
                    <span class="sr-only">Cari pengumuman</span>
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-light-on-surface-variant" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari pengumuman..." class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 pl-10 text-body-sm text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                </label>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th class="px-4 py-3 font-label text-label-md text-light-primary">Judul Pengumuman</th>
                            <th class="px-4 py-3 font-label text-label-md text-light-primary">Tanggal</th>
                            <th class="px-4 py-3 font-label text-label-md text-light-primary">Status</th>
                            <th class="px-4 py-3 font-label text-label-md text-light-primary text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse($announcements as $item)
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                                <td class="px-4 py-3 text-body-md text-light-on-surface max-w-sm">
                                    <span class="block truncate">{{ $item->title }}</span>
                                    <span class="block font-mono text-mono-sm text-light-on-surface-variant">{{ $item->slug }}</span>
                                </td>
                                <td class="px-4 py-3 text-body-sm text-light-on-surface-variant tabular-nums">{{ optional($item->published_at)->format('d M Y') ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <x-badge :variant="$item->status === 'published' ? 'success' : ($item->status === 'archived' ? 'error' : 'warning')">
                                        {{ $item->status === 'published' ? 'Terbit' : ($item->status === 'archived' ? 'Diarsipkan' : 'Draf') }}
                                    </x-badge>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.announcements.edit', $item) }}" aria-label="Ubah" title="Ubah" class="p-1.5 rounded hover:bg-light-surface-container text-light-primary">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        </a>
                                        @can('delete', $item)
                                            <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" aria-label="Hapus" title="Hapus" class="p-1.5 rounded hover:bg-light-error-container text-light-error">
                                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-body-md text-light-on-surface-variant">Belum ada data pengumuman.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($announcements->hasPages())
                <div class="px-6 py-4 border-t border-light-outline-variant">{{ $announcements->links() }}</div>
            @endif
        </section>

        <section class="xl:col-span-5 bg-light-surface-container-lowest rounded-md border border-light-outline-variant p-gutter-lg">
            @include('admin.announcements.form')
        </section>
    </div>
</x-layouts.admin>
