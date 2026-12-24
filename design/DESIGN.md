---
name: "Portal Kampus Cabang — Design System"
description: "Sistem desain modern, akademis, profesional, dan minimalis untuk Portal Kampus Cabang (Proyek 33) dengan palet biru tua dan putih."
---

## Overview

Portal Kampus Cabang mengusung pendekatan **Corporate / Modern** yang dipadukan dengan ketegasan **Minimalism** akademis. Antarmuka dirancang agar berwibawa, terstruktur, dan mudah dipindai oleh calon mahasiswa, mahasiswa aktif, dosen, staf, serta masyarakat umum—baik pada portal publik maupun dashboard admin.

Penggunaan ruang putih yang lega, hierarki tipografi yang jelas, serta dominasi biru tua institusional menciptakan rasa percaya dan kejelasan informasi tanpa dekorasi yang berlebihan.

## Colors

Palet warna berpusat pada **Biru Tua Akademis** (`primary` dan `primary-container`) sebagai identitas utama institusi, dipadukan dengan permukaan putih bersih (`surface-container-lowest`) dan abu-abu netral sejuk (`surface`, `surface-container-low`) untuk keterbacaan jangka panjang. Warna aksen emas hangat (`accent`) digunakan secara hemat untuk penanda akreditasi, sorotan penting, dan elemen penekanan institusional.

- **Primary & Primary Container:** Digunakan untuk header navigasi, tombol aksi utama, dan blok identitas kampus.
- **Surface Hierarchy:** Permukaan putih bersih untuk kartu konten di atas latar belakang abu-abu sangat lembut agar batas konten terasa rapi tanpa garis tebal.
- **Status Colors:** Hijau, kuning, dan merah hanya digunakan untuk status notifikasi, validasi formulir, dan lencana status pada dashboard admin.

```yaml
colors:
  accent: "#9A6B16"
  success: "#166534"
  warning: "#A16207"
  info: "#1E40AF"
  light:
    primary: "#001435"
    on-primary: "#FFFFFF"
    primary-container: "#0F2952"
    on-primary-container: "#D8E2FF"
    secondary: "#565E71"
    on-secondary: "#FFFFFF"
    secondary-container: "#DAE2F9"
    on-secondary-container: "#131B2C"
    tertiary: "#270F00"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#461F00"
    on-tertiary-container: "#FFDCC6"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FAF9FD"
    on-background: "#1B1B1F"
    surface: "#FAF9FD"
    surface-dim: "#DBD9DD"
    surface-bright: "#FAF9FD"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F5F3F7"
    surface-container: "#EFEDF1"
    surface-container-high: "#E9E7EC"
    surface-container-highest: "#E3E2E6"
    on-surface: "#1B1B1F"
    surface-variant: "#E1E2EC"
    on-surface-variant: "#44474F"
    outline: "#74777F"
    outline-variant: "#C4C6D0"
    inverse-surface: "#2F3033"
    inverse-on-surface: "#F2F0F4"
    inverse-primary: "#B0C7F9"
  dark:
    primary: "#B0C7F9"
    on-primary: "#173059"
    primary-container: "#0F2952"
    on-primary-container: "#D8E2FF"
    secondary: "#BEC6DC"
    on-secondary: "#283041"
    secondary-container: "#41495B"
    on-secondary-container: "#DAE2F9"
    tertiary: "#FCB88A"
    on-tertiary: "#4E2504"
    tertiary-container: "#461F00"
    on-tertiary-container: "#FFDCC6"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#121316"
    on-background: "#E3E2E6"
    surface: "#121316"
    surface-dim: "#121316"
    surface-bright: "#38393C"
    surface-container-lowest: "#0D0E11"
    surface-container-low: "#1B1B1F"
    surface-container: "#1F1F23"
    surface-container-high: "#292A2D"
    surface-container-highest: "#343538"
    on-surface: "#E3E2E6"
    surface-variant: "#44474F"
    on-surface-variant: "#C4C6D0"
    outline: "#8E9099"
    outline-variant: "#44474F"
    inverse-surface: "#E3E2E6"
    inverse-on-surface: "#2F3033"
    inverse-primary: "#485E8A"
```

## Typography

Sistem tipografi menggunakan keluarga huruf **PT Serif** untuk judul utama dan tajuk editorial guna menghadirkan wibawa akademis, dipasangkan dengan **PT Sans** untuk seluruh teks antarmuka, navigasi, tabel, dan paragraf agar tetap modern dan sangat mudah dibaca pada layar 1366px hingga 360px. **PT Mono** digunakan untuk angka tabular, kode program studi, dan nomor induk.

```yaml
typography:
  display-lg:
    fontFamily: "PT Serif"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "PT Serif"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "PT Serif"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "PT Serif"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: 0px
  headline-md:
    fontFamily: "PT Serif"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "PT Sans"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "PT Sans"
    fontSize: 18px
    fontWeight: 700
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "PT Sans"
    fontSize: 16px
    fontWeight: 700
    lineHeight: 24px
    letterSpacing: 0px
  title-sm:
    fontFamily: "PT Sans"
    fontSize: 14px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0px
  body-lg:
    fontFamily: "PT Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "PT Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "PT Sans"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0px
  label-lg:
    fontFamily: "PT Sans"
    fontSize: 14px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "PT Sans"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "PT Sans"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 14px
    letterSpacing: 0.3px
  mono-sm:
    fontFamily: "PT Mono"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid 12 kolom** (maksimal `1240px`) untuk desktop `1366px`, **8 kolom** untuk tablet (`768px`), dan **Fluid Grid 4 kolom** untuk smartphone (`360px`). Skala jarak berpatokan pada kelipatan `8px` (dengan langkah setengah `4px` untuk detail mikro).

Pada viewport mobile (`360px`), grid multi-kolom menyusut menjadi 1 kolom penuh, navigasi utama beralih ke menu drawer, dan tabel data pada dashboard admin dapat digulir secara horizontal atau ditampilkan dalam kartu ringkas.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 40px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layers** dan **Low-Contrast Outlines** (`outline-variant`). Kartu informasi menggunakan permukaan `surface-container-lowest` dengan garis tepi tipis `1px` di atas latar belakang `surface` atau `surface-container-low`. Bayangan lembut (`shadow-sm` hingga `shadow-md`) hanya dipakai untuk elemen mengambang seperti modal detail galeri, menu dropdown, dan notifikasi toast—tanpa efek kaca buram (`backdrop-blur` dihindari agar tetap tajam dan profesional).

## Shapes

Bahasa bentuk bersifat terstruktur dan bersih dengan sudut membulat moderat. Kartu, gambar konten, dan panel formulir menggunakan radius `8px` hingga `12px`, sedangkan tombol dan kolom input menggunakan radius `8px`. Lencana kategori menggunakan radius `full`.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Gerakan bersifat cepat, tenang, dan fungsional. Umpan balik interaktif pada tombol, tautan navigasi, dan kartu berlangsung singkat tanpa animasi dekoratif yang berulang.

```yaml
motion:
  state-change:
    duration: 150ms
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

- **Nada bicara:** Formal, informatif, hangat, dan lugas dalam Bahasa Indonesia baku. Hindari istilah pemasaran yang berlebihan.
- **Kapitalisasi:** Gunakan *Sentence case* untuk paragraf dan deskripsi, serta *Title Case* untuk nama institusi, judul halaman, dan label navigasi utama.
- **Label tombol:** Gunakan frasa kata kerja yang jelas tujuannya (misal: *Lihat Program Studi*, *Baca Selengkapnya*, *Simpan Perubahan*, *Tambah Berita*), bukan *OK* atau *Klik di sini*.
- **Format tanggal & angka:** Gunakan format tanggal Indonesia (`18 Desember 2026`) dan angka tabular (`tabular-nums`) untuk statistik kampus serta data tabel admin.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
