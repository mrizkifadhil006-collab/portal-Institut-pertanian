---
name: "Portal Institut Pertanian"
description: "Sistem desain akademik-pertanian yang bersih, kredibel, dan modern untuk Portal Institut Pertanian serta Katalog Komoditas Kebun Percobaan."
---

## Overview

Sistem desain **Portal Institut Pertanian (IP)** memadukan wibawa institusi pendidikan tinggi dengan kesegaran agrikultur tropis. Pendekatan visualnya adalah **Editorial Academic Modern**: tata letak berbasis grid yang terstruktur, ruang napas yang lega, kontras tipografi serif-sans yang tegas, serta permukaan krem hangat dan putih bersih yang menopang fotografi lapangan Kebun Percobaan.

Target audiens mencakup calon mahasiswa, sivitas akademika, peneliti agronomi, serta mitra industri pertanian yang membutuhkan informasi akademik dan data komoditas kebun percobaan secara cepat dan tepercaya.

## Colors

Palet warna bertumpu pada **Hijau Hutan Akademik** (`#012D1D` dan `#1B4332`) sebagai jangkar otoritas dan pertumbuhan, dipadukan dengan permukaan **Krem-Putih Organik** (`#F9FAF6` dan `#FFFFFF`) agar pembacaan artikel ilmiah, pengumuman, dan spesifikasi varietas terasa ringan namun berwibawa. Aksen **Emas Panen** (`#8A5A19`) digunakan secara hemat untuk penanda status unggulan dan sorotan musiman.

- **Primary & Primary Container:** Digunakan untuk identitas institusi, tombol aksi utama, topbar kontak, dan penanda navigasi aktif.
- **Secondary & Secondary Container:** Digunakan untuk lencana kategori, tag varietas, serta latar belakang kartu informasi pendukung.
- **Surface Hierarchy:** Menggunakan lapisan tonal dari `#F9FAF6` (latar halaman), `#FFFFFF` (kartu konten utama), hingga `#F3F4F1` dan `#EEEEEB` (panel filter dan kotak spesifikasi).

```yaml
colors:
  accent: "#8A5A19"
  on-accent: "#FFFFFF"
  success: "#1B6E3D"
  on-success: "#FFFFFF"
  warning: "#9A6300"
  on-warning: "#FFFFFF"
  light:
    primary: "#012D1D"
    on-primary: "#FFFFFF"
    primary-container: "#1B4332"
    on-primary-container: "#86AF99"
    secondary: "#526259"
    on-secondary: "#FFFFFF"
    secondary-container: "#D5E7DB"
    on-secondary-container: "#58685F"
    tertiary: "#401B1B"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#5A302F"
    on-tertiary-container: "#D29895"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#F9FAF6"
    on-background: "#1A1C1A"
    surface: "#F9FAF6"
    surface-dim: "#DADAD7"
    surface-bright: "#F9FAF6"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F3F4F1"
    surface-container: "#EEEEEB"
    surface-container-high: "#E8E8E5"
    surface-container-highest: "#E2E3E0"
    on-surface: "#1A1C1A"
    surface-variant: "#DDE4DE"
    on-surface-variant: "#414844"
    outline: "#717973"
    outline-variant: "#C1C8C2"
    inverse-surface: "#2F312F"
    inverse-on-surface: "#F0F1EE"
    inverse-primary: "#A5D0B9"
  dark:
    primary: "#A5D0B9"
    on-primary: "#0E3727"
    primary-container: "#1B4332"
    on-primary-container: "#86AF99"
    secondary: "#B9CBBF"
    on-secondary: "#25342C"
    secondary-container: "#3D4D44"
    on-secondary-container: "#ABBCB1"
    tertiary: "#F5B7B4"
    on-tertiary: "#4C2524"
    tertiary-container: "#5A302F"
    on-tertiary-container: "#D29895"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#121412"
    on-background: "#E2E3E0"
    surface: "#121412"
    surface-dim: "#121412"
    surface-bright: "#383A38"
    surface-container-lowest: "#0C0F0D"
    surface-container-low: "#1A1C1A"
    surface-container: "#1E201E"
    surface-container-high: "#282A29"
    surface-container-highest: "#333533"
    on-surface: "#E2E3E0"
    surface-variant: "#414844"
    on-surface-variant: "#C1C8C2"
    outline: "#8B938D"
    outline-variant: "#414844"
    inverse-surface: "#E2E3E0"
    inverse-on-surface: "#2F312F"
    inverse-primary: "#3F6653"
```

## Typography

Sistem tipografi memadukan **Crimson Pro** untuk judul editorial dan kepala bagian agar memancarkan otoritas akademik, **Lato** untuk antarmuka, navigasi, dan teks isi yang mudah dipindai, serta **Spline Sans Mono** untuk kode blok kebun, kode varietas, dan angka tabular.

```yaml
typography:
  display-lg:
    fontFamily: "Crimson Pro"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Crimson Pro"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Crimson Pro"
    fontSize: 36px
    fontWeight: 600
    lineHeight: 44px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Crimson Pro"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Crimson Pro"
    fontSize: 26px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Lato"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Lato"
    fontSize: 16px
    fontWeight: 700
    lineHeight: 24px
    letterSpacing: 0.1px
  body-lg:
    fontFamily: "Lato"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Lato"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Lato"
    fontSize: 14px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Lato"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 16px
    letterSpacing: 0.4px
  mono-md:
    fontFamily: "Spline Sans Mono"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid 12 kolom** dengan lebar maksimal `1280px` pada layar desktop `1366px` dan **Fluid Single-Column Grid** pada perangkat seluler `360px`. Skala jarak berbasis kelipatan `4px` / `8px` menjaga ritme vertikal dan keteraturan antar komponen.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 56px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layering** dan **Low-Contrast Outlines** (`outline-variant`), bukan bayangan tebal. Kartu berada di atas permukaan `#FFFFFF` dengan batas tipis `1px` dan hanya menggunakan bayangan ambien halus saat dalam status hover atau mengambang (seperti dropdown navigasi).

## Shapes

Sudut membulat yang terkendali mencerminkan ketegasan akademik yang tetap ramah: `8px` untuk kartu dan bidang input, `6px` untuk tombol, dan `9999px` untuk lencana kategori atau chip filter.

```yaml
rounded:
  sm: 4px
  DEFAULT: 6px
  md: 8px
  lg: 12px
  xl: 16px
  full: 9999px
```

## Motion & Micro-interaction

Transisi berlangsung singkat dan presisi untuk menjaga fokus pembacaan. Tidak ada animasi dekoratif yang berulang; fokus diberikan pada umpan balik klik tombol, transisi hover kartu, dan perpindahan tab/filter.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada Suara:** Informatif, lugas, ilmiah, dan mudah dipahami masyarakat umum. Hindari klaim pemasaran berlebihan.
- **Kapitalisasi:** Gunakan *Title Case* untuk judul halaman, nama program studi, dan item navigasi; gunakan *Sentence case* untuk ringkasan berita, deskripsi komoditas, dan pesan status kosong.
- **Label Aksi:** Gunakan frasa kata kerja yang jelas (misalnya `Lihat Detail Komoditas`, `Cari Komoditas`, `Kembali ke Katalog`, `Masuk Portal Admin`).
- **Angka & Tanggal:** Gunakan format tanggal Indonesia (`28 Desember 2026`), kode blok konsisten (`Blok A-01`, `Blok B-04`), dan kelas `tabular-nums` untuk statistik atau paginasi.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
