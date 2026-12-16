@php($isEdit = $editing !== null)
<div class="flex items-center justify-between gap-4 mb-gutter-lg">
    <h2 class="font-headline text-headline-md text-light-primary">{{ $isEdit ? 'Ubah Prestasi' : 'Formulir Prestasi Baru' }}</h2>
    @if($isEdit)
        <a href="{{ route('admin.achievements.index') }}" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary">Batal</a>
    @endif
</div>

<form method="POST" action="{{ $isEdit ? route('admin.achievements.update', $editing) : route('admin.achievements.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <label class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-light-on-surface">Judul Prestasi</span>
        <input type="text" name="title" value="{{ old('title', $editing?->title) }}" placeholder="Contoh: Medali Emas ICPC Asia Regional" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
    </label>

    <label class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-light-on-surface">Slug <span class="font-body text-body-sm text-light-on-surface-variant">(kosongkan untuk dibuat otomatis)</span></span>
        <input type="text" name="slug" value="{{ old('slug', $editing?->slug) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-mono text-mono-sm text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
    </label>

    <label class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-light-on-surface">Nama Penerima</span>
        <input type="text" name="name" value="{{ old('name', $editing?->name) }}" placeholder="Contoh: Rizky Ramadhan & Tim" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-light-on-surface">Unit / Fakultas</span>
            <input type="text" name="unit" value="{{ old('unit', $editing?->unit) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </label>
        <label class="flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-light-on-surface">Tahun</span>
            <input type="number" name="year" min="1900" max="2100" value="{{ old('year', $editing?->year ?? date('Y')) }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-light-on-surface">Tingkat</span>
            <select name="level" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                @foreach($levels as $level)
                    <option value="{{ $level }}" @selected(old('level', $editing?->level) === $level)>{{ $level }}</option>
                @endforeach
            </select>
        </label>
        <label class="flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-light-on-surface">Kategori</span>
            <input type="text" name="category" value="{{ old('category', $editing?->category) }}" placeholder="Riset, Teknologi, Hukum..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </label>
    </div>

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
        <span class="font-label text-label-md text-light-on-surface">Deskripsi</span>
        <textarea name="description" rows="4" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">{{ old('description', $editing?->description) }}</textarea>
    </label>

    <label class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-light-on-surface">Gambar <span class="font-body text-body-sm text-light-on-surface-variant">(JPG/PNG/WebP, maks. 2 MB)</span></span>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-sm text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
    </label>

    <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm">
        <a href="{{ route('admin.achievements.index') }}" class="px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">Atur Ulang</a>
        <button type="submit" class="px-5 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Prestasi' }}
        </button>
    </div>
</form>
