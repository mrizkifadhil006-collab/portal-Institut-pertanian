# Universitas Republik Indonesia — Design System (`portal-institusi`)

Dokumentasi sistem desain yang diekstrak dari proyek Stitch **`portal-institusi`** (`projects/4103914536806113816`, design system `Universitas Republik Indonesia - Design System`) dan implementasi HTML aktual pada seluruh 8 halaman.

---

## 1. Gambaran Umum & Arsitektur Halaman

Sistem desain **Universitas Republik Indonesia (URI)** memadukan gaya **Corporate / Modern** dengan **Editorial Akademik**: ruang putih lega, tipografi serif klasik untuk judul utama, sans-serif yang bersih untuk isi dan tabel data, serta palet **Biru Tua Institusional** dengan aksen **Kuning Emas**.

### Daftar Halaman di `D:\portal-vibe\design\`

| Halaman | HTML | Tangkapan Layar | Dimensi (px) | Zona |
| :--- | :--- | :--- | :--- | :--- |
| Beranda — Portal URI | `beranda.html` | `beranda.png` | `1280 × 4731` | Publik |
| Daftar Berita | `daftar-berita.html` | `daftar-berita.png` | `1280 × 1994` | Publik |
| Detail Berita | `detail-berita.html` | `detail-berita.png` | `1280 × 1851` | Publik |
| Prestasi Mahasiswa & Penghargaan | `prestasi-mahasiswa.html` | `prestasi-mahasiswa.png` | `1280 × 1465` | Publik |
| Login Admin | `login-admin.html` | `login-admin.png` | `1280 × 1024` | Admin (Auth) |
| Dashboard Admin | `dashboard-admin.html` | `dashboard-admin.png` | `1280 × 1024` | Admin |
| Kelola Berita | `kelola-berita.html` | `kelola-berita.png` | `1280 × 1024` | Admin |
| Kelola Prestasi & Penghargaan | `kelola-prestasi.html` | `kelola-prestasi.png` | `1280 × 1024` | Admin |

---

## 2. Warna (Colors)

Konfigurasi Tailwind menggunakan `darkMode: 'class'` dengan prefix token `light-*` dan `dark-*`, ditambah token global (`gold-accent`, `success*`, `warning*`). Seluruh halaman HTML saat ini menggunakan tema terang (`bg-light-surface`).

### A. Warna Aksen & Status Global

| Token | Nilai Hex | Penggunaan |
| :--- | :--- | :--- |
| `gold-accent` | `#D4AF37` | Border emblem logo, garis aksen bawah navbar/link aktif (`border-gold-accent`), highlight hover tombol sekunder |
| `success` | `#15803D` | Teks/indikator positif (mis. `+6 artikel bulan ini`) |
| `on-success` | `#FFFFFF` | Teks di atas latar `success` |
| `success-container` | `#DCFCE7` | Latar badge status **Terbit** |
| `on-success-container` | `#14532D` | Teks badge status **Terbit** |
| `warning` | `#B45309` | Indikator peringatan / peninjauan |
| `on-warning` | `#FFFFFF` | Teks di atas latar `warning` |
| `warning-container` | `#FEF3C7` | Latar badge status **Draf** |
| `on-warning-container` | `#78350F` | Teks badge status **Draf** |

### B. Palet Light Mode (`light-*`)

| Peran / Token | Nilai Hex | Penggunaan Utama |
| :--- | :--- | :--- |
| `light-primary` | `#00173B` | Top utility bar, hero header, sidebar admin, tombol primer, latar login admin, teks judul/heading utama, footer |
| `light-on-primary` | `#FFFFFF` | Teks/ikon di atas `light-primary` |
| `light-primary-container` | `#0F2C59` | Hover tombol primer, latar banner/emblem institusi, kontainer highlight biru tua (mis. kartu PIMNAS) |
| `light-on-primary-container` | `#FFFFFF` | Teks di atas `light-primary-container` |
| `light-primary-fixed` | `#D8E2FF` | Teks sekunder di atas latar biru tua (subjudul topbar, menu sidebar non-aktif, subjudul login), latar badge **Nasional** |
| `light-on-primary-fixed` | `#001A41` | Teks badge **Nasional** |
| `light-secondary` | `#735C00` | Tagline institusi, label kategori berita/meta pada kartu |
| `light-on-secondary` | `#FFFFFF` | Teks di atas `light-secondary` |
| `light-secondary-container` | `#FED65B` | Tombol CTA kuning emas, badge **Internasional** / **Berita Utama**, menu sidebar aktif, aksen link di latar gelap |
| `light-on-secondary-container` | `#241A00` | Teks kontras tinggi di atas `light-secondary-container` |
| `light-tertiary` | `#2C1100` | Aksen tersier (cokelat gelap) |
| `light-on-tertiary` | `#FFFFFF` | Teks di atas `light-tertiary` |
| `light-tertiary-container` | `#4B2200` | Kontainer tersier |
| `light-on-tertiary-container` | `#FFDCC6` | Teks di atas `light-tertiary-container` |
| `light-error` | `#BA1A1A` | Tombol destruktif (`Hapus Data`), ikon hapus pada tabel admin |
| `light-on-error` | `#FFFFFF` | Teks di atas `light-error` |
| `light-error-container` | `#FFDAD6` | Latar badge **Diarsipkan** & hover tombol hapus |
| `light-on-error-container` | `#93000A` | Teks badge **Diarsipkan** |
| `light-background` | `#FAF9FD` | Latar kanvas utama halaman |
| `light-on-background` | `#1A1B1F` | Teks utama di atas background |
| `light-surface` | `#FAF9FD` | Latar `<body>` halaman publik dan area konten admin |
| `light-surface-dim` | `#DBD9DE` | Permukaan redup |
| `light-surface-bright` | `#FAF9FD` | Permukaan terang |
| `light-surface-container-lowest` | `#FFFFFF` | Permukaan kartu, navbar sticky, input field, panel formulir, tabel admin, kartu login |
| `light-surface-container-low` | `#F4F3F7` | Header tabel (`thead`), hover baris tabel, latar section alternatif (seperti section Testimoni / Fasilitas), blockquote |
| `light-surface-container` | `#EFEDF2` | Placeholder kontainer media & hover ikon |
| `light-surface-container-high` | `#E9E7EC` | Kontainer elevasi tinggi |
| `light-surface-container-highest` | `#E3E2E6` | Kontainer elevasi tertinggi |
| `light-on-surface` | `#1A1B1F` | Teks isi utama, nilai input, judul sel tabel |
| `light-surface-variant` | `#E0E2EC` | Varian permukaan |
| `light-on-surface-variant` | `#44474F` | Teks deskripsi, metadata tanggal, label sekunder, ikon input |
| `light-outline` | `#747780` | Teks placeholder input, separator tipis |
| `light-outline-variant` | `#C4C6D0` | Border kartu, border input, garis pemisah tabel (`divide-y`), border tombol tersier |
| `light-inverse-surface` | `#2F3034` | Permukaan kontras terbalik |
| `light-inverse-on-surface` | `#F1F0F5` | Teks di atas `light-inverse-surface` |
| `light-inverse-primary` | `#AEC7FD` | Aksen primer di permukaan gelap |

### C. Palet Dark Mode (`dark-*`, tersedia di Tailwind Config)

| Token | Nilai Hex | Token Pasangan (`on-*`) | Nilai Hex |
| :--- | :--- | :--- | :--- |
| `dark-primary` | `#AEC7FD` | `dark-on-primary` | `#132F5D` |
| `dark-primary-container` | `#0F2C59` | `dark-on-primary-container` | `#D8E2FF` |
| `dark-secondary` | `#E9C349` | `dark-on-secondary` | `#3C2F00` |
| `dark-secondary-container` | `#AF8D11` | `dark-on-secondary-container` | `#2B2A2B` |
| `dark-error` | `#FFB4AB` | `dark-on-error` | `#690005` |
| `dark-error-container` | `#93000A` | `dark-on-error-container` | `#FFDAD6` |
| `dark-background` / `dark-surface` | `#121316` | `dark-on-background` / `dark-on-surface` | `#E3E2E6` |
| `dark-surface-container-lowest` | `#0D0E11` | `dark-surface-container-low` | `#1A1B1F` |
| `dark-surface-container` | `#1E1F23` | `dark-surface-container-high` | `#292A2D` |
| `dark-surface-container-highest` | `#343538` | `dark-surface-variant` / `dark-on-surface-variant` | `#44474F` / `#C4C6D0` |
| `dark-outline` | `#8E909A` | `dark-outline-variant` | `#44474F` |

---

## 3. Tipografi (Typography)

### A. Keluarga Font (Font Families)

Dimuat melalui Google Fonts:

1. **Crimson Pro** (`600`, `700`) — Token `font-display`, `font-headline` (`['"Crimson Pro"', 'sans-serif']`)
   - Digunakan untuk judul hero, tajuk halaman, sambutan pimpinan, nama portal/brand di navbar, dan judul section besar.
2. **PT Sans** (`400`, `700`) — Token `font-title`, `font-body`, `font-label` (`['"PT Sans"', 'sans-serif']`)
   - Digunakan untuk seluruh teks isi, navigasi, label formulir, tombol, badge, judul kartu, dan data tabel.
3. **Source Code Pro** (`500`) — Token `font-mono` (`['"Source Code Pro"', 'monospace']`)
   - Digunakan untuk kode modul (`MODUL-BERITA-01`, `MODUL-PRESTASI-02`), kode NIP/NIM, nomor SK, dan ID entri.
4. **Material Symbols Outlined** (`wght 100..700, FILL 0..1`)
   - Sistem ikon UI standar pada tombol, navbar, sidebar admin, kartu fakultas, dan input field.

> **Aturan Angka:** Seluruh angka statistik, tanggal, jumlah artikel, dan kolom numerik tabel wajib memakai utility `tabular-nums`.

### B. Skala Tipografi (`fontSize`)

| Token (`text-*`) | Font Family | Ukuran | Line Height | Letter Spacing | Weight | Penggunaan |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | Crimson Pro | `48px` | `56px` | `-0.5px` | `700` | Judul utama hero slider Beranda |
| `display-lg-mobile` | Crimson Pro | `32px` | `38px` | `-0.25px` | `700` | Varian mobile untuk `display-lg` |
| `display-md` | Crimson Pro | `38px` | `44px` | `-0.25px` | `700` | Judul header halaman publik (`Daftar Berita`, `Detail Berita`, `Prestasi Mahasiswa`) & stats besar |
| `display-md-mobile` | Crimson Pro | `28px` | `34px` | `0px` | `700` | Varian mobile untuk `display-md` |
| `headline-lg` | Crimson Pro | `32px` | `38px` | `-0.15px` | `600` | Judul section utama Beranda, angka metrik kartu dashboard admin, judul portal login |
| `headline-md` | Crimson Pro | `24px` | `30px` | `0px` | `600` | Judul sub-section, judul topbar/form admin, judul kartu login, kutipan artikel |
| `headline-sm` | PT Sans | `20px` | `28px` | `0px` | `700` | Sub-heading sekunder |
| `title-lg` | PT Sans | `18px` | `26px` | `0px` | `700` | Judul kartu berita/fakultas/prestasi, nama universitas di navbar |
| `title-md` | PT Sans | `16px` | `24px` | `0px` | `700` | Judul kartu ringkas, judul sidebar/pengumuman, ukuran ikon `16px` |
| `body-lg` | PT Sans | `17px` | `28px` | `0px` | `400` | Paragraf sambutan rektor & teks editorial panjang |
| `body-md` | PT Sans | `15px` | `24px` | `0px` | `400` | Teks paragraf utama, ringkasan kartu, input field, isi sel tabel |
| `body-sm` | PT Sans | `13px` | `20px` | `0px` | `400` | Teks helper/hint, keterangan tanggal/top utility bar, subjudul statistik, metadata |
| `label-lg` | PT Sans | `14px` | `20px` | `0.2px` | `700` | Teks tombol, link navigasi utama & sidebar admin, breadcrumb |
| `label-md` | PT Sans | `12px` | `16px` | `0.3px` | `700` | Badge status, header kolom tabel (`th`), label input form, sub-label tagline |
| `label-sm` | PT Sans | `11px` | `14px` | `0.4px` | `700` | Label mikro (tagline sidebar admin, label status kecil) |
| `mono-sm` | Source Code Pro | `13px` | `18px` | `0px` | `500` | Kode modul admin (`MODUL-BERITA-01`), ID entri, kode referensi |

---

## 4. Jarak, Tata Letak, Bentuk & Gerakan (Spacing, Layout, Shapes, Motion)

### A. Skala Spasi (`spacing`)

Menggunakan kelipatan `4px` / `8px`:

| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `gutter-xs` | `4px` | Jarak ikon dan teks rapat, jarak label input dengan field |
| `gutter-sm` | `8px` | Jarak internal elemen kartu, jarak ikon tombol, antar-tag |
| `gutter-md` | `16px` | Jarak antar-field form, padding internal panel kecil, jarak menu |
| `gutter-lg` | `24px` | Gap grid kolom (`gap-gutter-lg`), padding kartu (`p-gutter-lg`) |
| `gutter-xl` | `32px` | Padding area konten utama admin, jarak antar blok besar |
| `section` | `64px` | Jarak vertikal antarseksi di portal publik (`py-section`) |
| `page-margin` | `32px` | Padding horizontal container halaman (`px-page-margin`) |

### B. Sistem Grid & Tata Letak

1. **Portal Publik (`beranda`, `daftar-berita`, `detail-berita`, `prestasi-mahasiswa`)**
   - Container utama: `max-w-7xl mx-auto px-page-margin` (`1280px` max-width dengan margin samping `32px`).
   - Grid konten: 12 kolom (`grid-cols-1 lg:grid-cols-12 gap-gutter-lg`), misalnya `8 col` Berita Terkini + `4 col` Pengumuman di Beranda, atau `8 col` Artikel + `4 col` Berita Terkait di Detail Berita.
   - Grid daftar kartu: `grid-cols-1 md:grid-cols-3 gap-gutter-lg` (Berita, Prestasi, Fakultas, Fasilitas, Testimoni).
2. **Halaman Autentikasi (`login-admin`)**
   - Layout terpusat vertikal & horizontal (`min-h-screen bg-light-primary flex flex-col justify-center items-center p-8`) dengan kontainer `w-full max-w-md`.
3. **Portal Admin (`dashboard-admin`, `kelola-berita`, `kelola-prestasi`)**
   - Layout 2 wilayah (`flex min-h-screen`):
     - **Sidebar kiri tetap:** di spesifikasi design system tertulis `260px`, pada implementasi HTML menggunakan `w-64 shrink-0` (`256px`) dengan latar `bg-light-primary`.
     - **Area konten utama:** fleksibel (`flex-1 flex flex-col`) dengan topbar putih dan area kerja `p-gutter-xl` (`32px`). Pada `kelola-berita` dan `kelola-prestasi`, konten terbagi dalam grid 12 kolom (`7 col` tabel daftar entri + `5 col` panel formulir tambah/edit).

### C. Radius Sudut (`borderRadius`) & Elevasi

| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `rounded-sm` | `4px` | Elemen mikro & sudut kecil |
| `rounded` (`DEFAULT`) | `8px` | Tombol, input field, select, textarea, logo emblem, item navigasi sidebar |
| `rounded-md` | `12px` | Kartu konten (`card-*`), kontainer tabel (`table-*`), panel formulir |
| `rounded-lg` | `16px` | Kontainer fitur besar (featured news card, panel sambutan pimpinan, kartu login admin) |
| `rounded-xl` | `24px` | Kontainer dekoratif ekstra besar |
| `rounded-full` | `9999px` | Badge status, pill filter kategori, avatar inisial, dot indikator slider |

**Elevasi & Kedalaman:** Mengutamakan **tonal layering** (`#FFFFFF` di atas `#FAF9FD` / `#F4F3F7`) dan border tipis (`border border-light-outline-variant`). Bayangan lembut hanya dipakai pada sticky navbar (`shadow-sm`), `card-elevated` (`shadow-sm`), kartu login (`shadow-md`), dan state hover `card-interactive` (`hover:shadow-md`).

### D. Transisi & Mikro-interaksi (`motion`)

| Token | Durasi | Delay | Timing Function | Penggunaan |
| :--- | :--- | :--- | :--- | :--- |
| `state-change` | `150ms` | `0ms` | `ease-out` | Hover tombol, tautan navigasi, baris tabel, dan border kartu |
| `surface-enter` | `250ms` | `0ms` | `cubic-bezier(0.2, 0, 0, 1)` | Transisi slide hero (`opacity`) dan kemunculan panel |
| `surface-exit` | `150ms` | `0ms` | `cubic-bezier(0.3, 0, 1, 1)` | Penutupan elemen permukaan |

---

## 5. Katalog Komponen (Components)

### A. Badge (`badge`)
Bentuk pil (`rounded-full px-3 py-1`) dengan teks `text-label-md`:
- **`badge-status-gold`**: `bg-light-secondary-container text-light-on-secondary-container` — Label tingkat *Internasional* & *Berita Utama* / *Penerimaan Mahasiswa Baru*.
- **`badge-status-navy`**: `bg-light-primary-fixed text-light-on-primary-fixed` — Label tingkat *Nasional*.
- **`badge-success`**: `bg-success-container text-on-success-container` — Status publikasi *Terbit*.
- **`badge-warning`**: `bg-warning-container text-on-warning-container` — Status publikasi *Draf*.
- **`badge-error`**: `bg-light-error-container text-light-on-error-container` — Status *Diarsipkan*.

### B. Button (`button`)
Semua tombol menggunakan `rounded` (`8px`), teks `text-label-lg`, transisi `duration-state-change ease-state-change`, dan focus ring `focus-visible:ring-2`:
- **`button-primary`**: `bg-light-primary text-light-on-primary hover:bg-light-primary-container` (`px-5 py-2.5` atau `px-4 py-2` di navbar).
- **`button-secondary`**: `bg-light-secondary-container text-light-on-secondary-container hover:bg-gold-accent` (CTA utama di atas background gelap hero/section prestasi).
- **`button-tertiary`**: `border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low` (mis. tombol *Atur Ulang* / *Baca Selengkapnya*).
- **`button-destructive`**: `bg-light-error text-light-on-error hover:opacity-90` (*Hapus Data*).
- **`button-icon`**: `w-9 h-9 rounded border border-light-outline-variant bg-light-surface-container-lowest` (tombol aksi ikon tunggal).
- **`button-with-icon`**: Tombol primer dengan ikon Material Symbols di kiri (`gap-gutter-sm`, mis. *Tambah Berita*, *Portal Admin*, *Masuk ke Dashboard Admin*).
- **Disabled state**: `opacity-50 cursor-not-allowed`.

### C. Card (`card`)
Seluruh kartu memakai `bg-light-surface-container-lowest rounded-md border border-light-outline-variant`:
- **`card-elevated`**: Kartu metrik/statistik dashboard admin dan kartu daftar prestasi (`p-gutter-lg shadow-sm flex flex-col`).
- **`card-action`**: Kartu Fakultas & Program Studi dengan header, deskripsi, dan footer tautan aksi berborder atas (`border-t border-light-outline-variant`, ikon `arrow_forward`).
- **`card-interactive`**: Kartu berita clickable (`<a>`) dengan thumbnail `aspect-video` di atas, padding `p-gutter-lg`, dan efek hover `hover:shadow-md hover:border-light-primary` + judul bergaris bawah (`group-hover:underline`).
- **Variasi Kartu Tambahan di Halaman:**
  - *Featured News Card* (`daftar-berita.html`): Kartu horizontal 2 kolom (`rounded-lg`, gambar di kiri + badge & ringkasan di kanan).
  - *Auth Card* (`login-admin.html`): Kontainer `rounded-lg p-8 shadow-md` di atas background `light-primary`.
  - *Highlight Navy Card* (`beranda.html` section Prestasi): Kartu informasi prestasi berbasis `bg-light-primary-container text-light-on-primary`.

### D. Input Field (`input-field`)
Wrapper `<label class="flex flex-col gap-gutter-xs w-full">` dengan label `text-label-md text-light-on-surface` dan field `rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary`:
- **`input-field-text`**: Input teks standar (`px-3.5 py-2.5`) + opsional teks helper `text-body-sm text-light-on-surface-variant`.
- **`input-field-icon`** (varian `with-icon` & `password`): Ikon Material Symbols di kiri (`absolute left-3`, input `pl-10 pr-3.5 py-2.5`); varian password menambahkan tombol toggle visibilitas di kanan (`pr-10`).
- **`input-field-search`**: Field pencarian cepat dengan ikon `search` di kiri (`pl-10`) pada daftar berita, direktori prestasi, dan toolbar tabel admin.
- **Kontrol Formulir Lain di Halaman Admin:** `<select>`, `<input type="date">`, dan `<textarea>` mengikuti gaya border, radius `rounded`, dan focus ring yang sama.

### E. Table (`table`)
Dibungkus kontainer `bg-light-surface-container-lowest rounded-md border border-light-outline-variant overflow-hidden`:
- **Header (`thead`)**: `bg-light-surface-container-low border-b border-light-outline-variant`, judul kolom `text-label-md text-light-primary px-4 py-3`.
- **Body (`tbody`)**: `divide-y divide-light-outline-variant`, baris `hover:bg-light-surface-container-low transition-colors duration-state-change`, sel `px-4 py-3.5`.
- **`table-standard`**: Tabel ringkas pada `dashboard-admin.html` (Publikasi Berita Terbaru & Prestasi Terbaru).
- **`table-interactive`**: Tabel dengan toolbar atas (search bar `input-field-search` + ringkasan jumlah total entri `tabular-nums`) dan kolom **Aksi** di kanan berisi tombol ikon ubah (`edit`, `text-light-primary`) dan hapus (`delete`, `text-light-error`) pada `kelola-berita.html` dan `kelola-prestasi.html`.

### F. Komponen Navigasi & Struktural Halaman
- **Top Utility Bar**: Bar biru tua (`bg-light-primary`) di paling atas halaman publik berisi lokasi kampus, email `humas@uri.ac.id`, serta tautan cepat (`SIAKAD | E-Learning | Perpustakaan`).
- **Main Sticky Navbar**: `sticky top-0 z-40 h-20 bg-light-surface-container-lowest border-b border-light-outline-variant shadow-sm`, logo emblem URI + 5 tautan menu (`Beranda`, `Berita`, `Prestasi`, `Program Studi`, `Fasilitas`) dengan garis bawah `border-b-2 border-gold-accent` untuk halaman aktif, dan tombol `Portal Admin`.
- **Page Header Banner**: Header halaman dalam (`daftar-berita.html`, `prestasi-mahasiswa.html`) berlatar `bg-light-primary` dengan border bawah aksen emas (`border-b-4 border-gold-accent`).
- **Filter Pill Bar**: Kumpulan tombol pil (`rounded-full`) untuk filter kategori berita atau tingkat prestasi (aktif: `bg-light-primary text-light-on-primary`, non-aktif: `bg-light-surface-container-lowest border border-light-outline-variant`).
- **Persistent Admin Sidebar**: Panel kiri tetap berlatar `bg-light-primary` berisi Brand Header (`Admin Portal URI`), menu navigasi vertikal (item aktif memakai `bg-light-secondary-container text-light-on-secondary-container`), tautan *Lihat Portal Publik*, profil admin (`BH` / *Budi Hartono*), dan tombol *Keluar*.
- **Institutional Footer**: Footer berlatar `bg-light-primary` dengan border atas `border-t-4 border-gold-accent`, grid identitas kampus, tautan Sistem Informasi Akademik, Layanan & Akses Cepat, serta baris hak cipta di bagian bawah.

---

> **Catatan Aset Gambar:** Beberapa gambar pada halaman publik di Stitch tertanam sebagai `data:image/jpeg;base64,...`, sedangkan dua gambar pada seksi *Fasilitas Kampus Terpadu* di `beranda.html` (*Balairung & Pusat Konvensi* dan *Kompleks Olahraga Mahasiswa*) merujuk ke URL eksternal Google (`lh3.googleusercontent.com/aida/...`).
