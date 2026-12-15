<x-layouts.admin title="Pengumuman" pageTitle="Pengumuman Kampus" moduleCode="MODUL-PENGUMUMAN-01">
    <section class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant overflow-hidden">
        <div class="px-6 py-4 border-b border-light-outline-variant">
            <h2 class="font-headline text-headline-md text-light-primary">Daftar Pengumuman</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Modul pengumuman dapat diakses oleh admin dan editor.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Judul Pengumuman</th>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Tanggal</th>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach($announcements as $item)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-4 py-3 text-body-md text-light-on-surface">{{ $item['title'] }}</td>
                            <td class="px-4 py-3 text-body-sm text-light-on-surface-variant tabular-nums">{{ $item['date'] }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-md">{{ $item['status'] }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
