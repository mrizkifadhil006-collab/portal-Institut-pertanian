<x-layouts.admin title="Kelola Berita" pageTitle="Kelola Berita" moduleCode="MODUL-BERITA-01">
    <section class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant overflow-hidden">
        <div class="px-6 py-4 border-b border-light-outline-variant">
            <h2 class="font-headline text-headline-md text-light-primary">Daftar Berita</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Editor dan admin dapat mengakses modul ini sesuai hak akses.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Judul</th>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Kategori</th>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Penulis</th>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Status</th>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse($newsPosts as $item)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-4 py-3 text-body-md text-light-on-surface">{{ $item->title }}</td>
                            <td class="px-4 py-3 text-body-sm text-light-on-surface-variant">{{ $item->category }}</td>
                            <td class="px-4 py-3 text-body-sm text-light-on-surface-variant">{{ $item->author_name }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full font-label text-label-md {{ $item->status === 'published' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                                    {{ $item->status === 'published' ? 'Terbit' : 'Draf' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-body-sm text-light-on-surface-variant tabular-nums">{{ optional($item->published_at)->format('d M Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-body-md text-light-on-surface-variant">Belum ada data berita.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($newsPosts->hasPages())
            <div class="px-6 py-4 border-t border-light-outline-variant">{{ $newsPosts->links() }}</div>
        @endif
    </section>
</x-layouts.admin>
