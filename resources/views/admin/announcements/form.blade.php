@php($isEdit = $editing !== null)
<div class="flex items-center justify-between gap-4 mb-gutter-lg">
    <h2 class="font-headline text-headline-md text-light-primary">{{ $isEdit ? 'Ubah Pengumuman' : 'Formulir Pengumuman Baru' }}</h2>
    @if($isEdit)
        <a href="{{ route('admin.announcements.index') }}" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary">Batal</a>
    @endif
</div>

<form method="POST" action="{{ $isEdit ? route('admin.announcements.update', $editing) : route('admin.announcements.store') }}" class="flex flex-col gap-gutter-md">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <label class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-light-on-surface">Judul Pengumuman</span>
        <input type="text" name="title" value="{{ old('title', $editing?->title) }}" placeholder="Contoh: Jadwal Her-Registrasi Semester Gasal" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
    </label>

    <label class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-light-on-surface">Slug <span class="font-body text-body-sm text-light-on-surface-variant">(kosongkan untuk dibuat otomatis)</span></span>
        <input type="text" name="slug" value="{{ old('slug', $editing?->slug) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-mono text-mono-sm text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-light-on-surface">Tanggal Terbit</span>
            <input type="date" name="published_at" value="{{ old('published_at', optional($editing?->published_at)->format('Y-m-d')) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </label>
        <label class="flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-light-on-surface">Status</span>
            <select name="status" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                @foreach(['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Diarsipkan'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $editing?->status ?? 'draft') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
    </div>

    <label class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-light-on-surface">Ringkasan</span>
        <textarea name="excerpt" rows="5" placeholder="Tuliskan informasi pengumuman..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">{{ old('excerpt', $editing?->excerpt) }}</textarea>
    </label>

    <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm">
        <a href="{{ route('admin.announcements.index') }}" class="px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">Atur Ulang</a>
        <button type="submit" class="px-5 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}
        </button>
    </div>
</form>
