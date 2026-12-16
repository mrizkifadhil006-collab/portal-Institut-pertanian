<x-layouts.admin title="Manajemen Pengguna" pageTitle="Manajemen Pengguna" moduleCode="MODUL-PENGGUNA-01">
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-lg items-start">
        <section class="xl:col-span-7 bg-light-surface-container-lowest rounded-md border border-light-outline-variant overflow-hidden">
            <div class="px-6 py-4 border-b border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="font-headline text-headline-md text-light-primary">Daftar Pengguna</h2>
                    <p class="font-body text-body-sm text-light-on-surface-variant mt-1">
                        Total {{ $users->total() }} akun &middot; halaman {{ $users->currentPage() }}
                    </p>
                </div>
                <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 rounded bg-light-primary text-light-on-primary px-4 py-2 font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                    <span>Tambah Pengguna</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.users.index') }}" class="px-6 py-4 border-b border-light-outline-variant">
                <label class="relative block">
                    <span class="sr-only">Cari pengguna</span>
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-light-on-surface-variant" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau email..." class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 pl-10 text-body-sm text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                </label>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th class="px-4 py-3 font-label text-label-md text-light-primary">Nama</th>
                            <th class="px-4 py-3 font-label text-label-md text-light-primary">Email</th>
                            <th class="px-4 py-3 font-label text-label-md text-light-primary">Role</th>
                            <th class="px-4 py-3 font-label text-label-md text-light-primary text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse($users as $u)
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                                <td class="px-4 py-3 text-body-md text-light-on-surface">{{ $u->name }}</td>
                                <td class="px-4 py-3 text-body-sm text-light-on-surface-variant">{{ $u->email }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full font-label text-label-md {{ $u->isAdmin() ? 'bg-light-primary-fixed text-light-on-primary-fixed' : 'bg-light-surface-container text-light-on-surface-variant border border-light-outline-variant' }}">
                                        {{ ucfirst($u->role) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.users.edit', $u) }}" aria-label="Ubah" title="Ubah" class="p-1.5 rounded hover:bg-light-surface-container text-light-primary">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        </a>
                                        @can('delete', $u)
                                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">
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
                            <tr><td colspan="4" class="px-4 py-8 text-center text-body-md text-light-on-surface-variant">Belum ada pengguna.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($users->hasPages())
                <div class="px-6 py-4 border-t border-light-outline-variant">{{ $users->links() }}</div>
            @endif
        </section>

        <section class="xl:col-span-5 bg-light-surface-container-lowest rounded-md border border-light-outline-variant p-gutter-lg">
            @include('admin.users.form')
        </section>
    </div>
</x-layouts.admin>
