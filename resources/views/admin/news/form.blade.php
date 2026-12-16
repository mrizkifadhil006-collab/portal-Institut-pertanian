@php($isEdit = $editing !== null)
<div class="flex items-center justify-between gap-4 mb-gutter-lg">
    <h2 class="font-headline text-headline-md text-light-primary">{{ $isEdit ? 'Ubah Berita' : 'Formulir Berita Baru' }}</h2>
    @if($isEdit)
        <a href="{{ route('admin.news.index') }}" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary">Batal</a>
    @endif
</div>

<form method="POST" action="{{ $isEdit ? route('admin.news.update', $editing) : route('admin.news.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <label class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-light-on-surface">Judul Berita</span>
        <input type="text" name="title" value="{{ old('title', $editing?->title) }}" placeholder="Contoh: URI Jalin Kerja Sama Riset Nasional" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
    </label>

    <label class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-light-on-surface">Slug <span class="font-body text-body-sm text-light-on-surface-variant">(kosongkan untuk dibuat otomatis)</span></span>
        <input type="text" name="slug" value="{{ old('slug', $editing?->slug) }}" placeholder="uri-jalin-kerja-sama-riset" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-mono text-mono-sm text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-light-on-surface">Kategori</span>
            <select name="category" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                @foreach(array_unique(array_merge($categories, ['Riset & Inovasi', 'Akademik', 'Kemahasiswaan', 'Layanan Kampus', 'Kerja Sama', 'Wisuda'])) as $category)
                    <option value="{{ $category }}" @selected(old('category', $editing?->category) === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </label>
        <label class="flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-light-on-surface">Penulis</span>
            <input type="text" name="author_name" value="{{ old('author_name', $editing?->author_name ?? 'Humas URI') }}" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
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

    <label class="flex items-center gap-2 font-body text-body-md text-light-on-surface">
        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $editing?->is_featured ?? false)) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
        <span>Tandai sebagai Berita Utama</span>
    </label>

    <label class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-light-on-surface">Ringkasan</span>
        <textarea name="excerpt" rows="3" placeholder="Ringkasan singkat berita..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">{{ old('excerpt', $editing?->excerpt) }}</textarea>
    </label>

    <label class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-light-on-surface">Isi Berita <span class="font-body text-body-sm text-light-on-surface-variant">(pisahkan paragraf dengan baris baru)</span></span>
        <textarea name="body" rows="6" placeholder="Tuliskan isi berita resmi..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">{{ old('body', is_array($editing?->body) ? implode("\n\n", $editing->body) : '') }}</textarea>
    </label>

    <label class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-light-on-surface">Gambar <span class="font-body text-body-sm text-light-on-surface-variant">(JPG/PNG/WebP, maks. 2 MB)</span></span>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-body-sm text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
    </label>

    <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm">
        <a href="{{ route('admin.news.index') }}" class="px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">Atur Ulang</a>
        <button type="submit" class="px-5 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan & Publikasikan' }}
        </button>
    </div>
</form>
