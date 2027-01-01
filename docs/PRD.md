# Product Requirements Document (PRD) — Portal Institut Pertanian

## 1. Ringkasan Produk
**Portal Institut Pertanian** adalah aplikasi web berbasis Laravel 13 yang menyajikan informasi kelembagaan, liputan berita, serta katalog dan detail komoditas kebun percobaan dengan identitas *"Memajukan Ilmu Pertanian Tropis & Inovasi Kebun Percobaan"*.

## 2. Tujuan & Target Pengguna
- **Pengunjung Umum:** Mengakses beranda, berita, dan katalog komoditas tanpa login.
- **Admin / Evaluator:** Mengelola konten berita/komoditas melalui antarmuka admin (kredensial uji diberikan terpisah).

## 3. Cakupan Rute & Fitur Utama
- `/` — Beranda, ringkasan statistik, sorotan komoditas, dan berita terbaru.
- `/berita` — Daftar berita/liputan (serta halaman detail berita sesuai implementasi).
- `/komoditas` — Katalog komoditas kebun percobaan.
- `/komoditas/{slug}` — Detail komoditas beserta aset gambar.
- Area Admin — Dashboard dan pengelolaan konten terproteksi.

## 4. Arsitektur & Tech Stack
- **Backend & Frontend:** Laravel 13, Blade, Tailwind CSS.
- **Database & Storage:** Supabase (PostgreSQL & S3-compatible storage).
- **Deployment:** Vercel Container (`Dockerfile.vercel`), branch `master`, project `portal-institut-pertanian-fadhil`.
- **Referensi Desain:** Folder `design/` (`DESIGN.md`, `portal_institut_pertanian_design_system.md`, serta aset mockup).

## 5. Batasan & Keamanan (Wajib)
- Tidak mengubah `Controllers`, `Migrations`, `Middleware`, maupun `Tests` (target lulus 24/24 feature test).
- Tidak menyimpan `.env`, password, atau secret di repositori GitHub.
- `APP_ENV=production`, `APP_DEBUG=false`, `LOG_LEVEL=error`, dan `APP_URL` disinkronkan ke domain produksi.
- Data API Supabase tetap nonaktif sesuai kebijakan keamanan tugas.

## 6. Kriteria Penerimaan (Smoke Test)
- Build Vercel berstatus **Ready (Latest)** pada **Production**.
- Tata letak responsif pada lebar **360 px** dan **1366 px** untuk rute inti.
- Gambar dari S3 tampil normal tanpa broken image.