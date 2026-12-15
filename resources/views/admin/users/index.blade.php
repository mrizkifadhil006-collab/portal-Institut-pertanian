<x-layouts.admin title="Manajemen Pengguna" pageTitle="Manajemen Pengguna" moduleCode="MODUL-PENGGUNA-01">
    <section class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant overflow-hidden">
        <div class="px-6 py-4 border-b border-light-outline-variant">
            <h2 class="font-headline text-headline-md text-light-primary">Daftar Pengguna</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Hanya admin yang dapat mengakses modul manajemen pengguna.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Nama</th>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Email</th>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Role</th>
                        <th class="px-4 py-3 font-label text-label-md text-light-primary">Dibuat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse($users as $u)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-4 py-3 text-body-md text-light-on-surface">{{ $u->name }}</td>
                            <td class="px-4 py-3 text-body-sm text-light-on-surface-variant">{{ $u->email }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full font-label text-label-md {{ $u->isAdmin() ? 'bg-light-primary-fixed text-light-on-primary-fixed' : 'bg-light-surface-container text-light-on-surface-variant border border-light-outline-variant' }}">
                                    {{ ucfirst($u->role) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-body-sm text-light-on-surface-variant tabular-nums">{{ $u->created_at?->format('d M Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-body-md text-light-on-surface-variant">Belum ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-6 py-4 border-t border-light-outline-variant">{{ $users->links() }}</div>
        @endif
    </section>
</x-layouts.admin>
