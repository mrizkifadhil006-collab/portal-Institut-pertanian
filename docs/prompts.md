# Log Prompt — Pengembangan & Deployment Portal Institut Pertanian

## 1. Rebranding & UI
- **Prompt:** Menyelaraskan identitas portal ke *Institut Pertanian* dan meninjau aset desain di folder `design/` (beranda, berita, katalog, detail komoditas, dashboard admin).
- **Hasil:** Branding terpasang konsisten pada tampilan produksi dan referensi visual tersimpan di `design/`.

## 2. Konfigurasi Vercel Container & Resolusi Error
- **Prompt:** Mengatasi error `Invalid vercel.json file provided` saat import project dengan preset Container di Vercel.
- **Hasil:** Menghapus `vercel.json` yang konflik pada commit `7a23c5b` (`master`) sehingga deployment menggunakan `Dockerfile.vercel` dan mencapai status **Ready (Latest)** pada `portal-institut-pertanian-fadhil.vercel.app`.

## 3. Environment Variables & Keamanan
- **Prompt:** Memastikan format `APP_NAME` (`Institut Pertanian` tanpa underscore), konfigurasi produksi (`APP_ENV=production`, `APP_DEBUG=false`, `LOG_LEVEL=error`), serta sinkronisasi `APP_URL`.
- **Hasil:** Konfigurasi env dirapikan tanpa menuliskan kredensial sensitif di repo maupun laporan.

## 4. Dokumentasi UAS (`docs/` & Laporan PDF)
- **Prompt:** Menyusun struktur `docs/PRD.md`, `docs/prompts.md`, dan `docs/screenshots/` untuk digabung ke `Laporan_UAS_WEB_NAMA_NIM.pdf`.
- **Hasil:** Kerangka PRD, rekap prompt, dan daftar bukti tangkapan layar siap dilengkapi.