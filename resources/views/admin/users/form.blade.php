@php($isEdit = $editing !== null)
<div class="flex items-center justify-between gap-4 mb-gutter-lg">
    <h2 class="font-headline text-headline-md text-light-primary">{{ $isEdit ? 'Ubah Pengguna' : 'Formulir Pengguna Baru' }}</h2>
    @if($isEdit)
        <a href="{{ route('admin.users.index') }}" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary">Batal</a>
    @endif
</div>

<form method="POST" action="{{ $isEdit ? route('admin.users.update', $editing) : route('admin.users.store') }}" class="flex flex-col gap-gutter-md">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <label class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-light-on-surface">Nama Lengkap</span>
        <input type="text" name="name" value="{{ old('name', $editing?->name) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
    </label>

    <label class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-light-on-surface">Email Institusional</span>
        <input type="email" name="email" value="{{ old('email', $editing?->email) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
    </label>

    <label class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-light-on-surface">Role</span>
        <select name="role" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            @foreach(['admin' => 'Administrator', 'editor' => 'Editor Konten'] as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $editing?->role ?? 'editor') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-light-on-surface">Kata Sandi {{ $isEdit ? '(kosongkan jika tidak diubah)' : '' }}</span>
            <input type="password" name="password" autocomplete="new-password" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </label>
        <label class="flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-light-on-surface">Konfirmasi Kata Sandi</span>
            <input type="password" name="password_confirmation" autocomplete="new-password" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </label>
    </div>

    <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm">
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">Atur Ulang</a>
        <button type="submit" class="px-5 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}
        </button>
    </div>
</form>
