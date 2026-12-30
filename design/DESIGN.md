---
name: "JUWUU — Sistem Desain ISBJ"
description: "Sistem desain editorial minimalis futuristik untuk portal web Institut Seni dan Budaya Juwuu (ISBJ) dalam bahasa Indonesia."
stitch_project_id: "projects/16874602636998306750"
---

# Sistem Desain JUWUU — Institut Seni dan Budaya Juwuu (ISBJ)

Dokumen ini merangkum spesifikasi warna, tipografi, jarak, tata letak, dan komponen dari proyek Stitch **Institut Seni Budaya Juwuu (baru)** (`projects/16874602636998306750`).

## 1. Arah Visual & Prinsip Desain

- **Gaya:** *Minimalist Futuristic Editorial × Contemporary Art Institution*.
- **Karakter:** Resmi, bersih, kuratorial, berfokus pada karya seni sebagai pusat visual, menggunakan ruang negatif (*whitespace*) yang lega dan komposisi grid asimetris.
- **Kedalaman (Elevation):** *Flat Architectural Layers* tanpa *drop shadow* berat, tanpa *glassmorphism* (`backdrop-blur`), dan tanpa gradien dekoratif. Pemisahan ruang dilakukan melalui pergeseran warna permukaan (`surface`, `surface-container-lowest`, `primary-container`, `tertiary-container`) dan garis pemisah tipis `1px solid` (`border-light-outline-variant`).

---

## 2. Warna (Colors)

### 2.1 Palet Identitas Utama
| Token | Hex | Penggunaan Utama |
| :--- | :--- | :--- |
| `deep-navy` | `#142744` | Warna primer, teks utama, tombol primer, penanda navigasi aktif, latar footer |
| `off-white` | `#F8FAFC` | Latar kanvas halaman utama (`surface` / `background`) |
| `pale-blue` | `#DCEEFF` | Kontainer aksen kuratorial/pengenalan institusi (`primary-container`), state hover sekunder |
| `soft-peach` | `#F5E5D9` | Kontainer aksen pengumuman resmi & sorotan agenda (`tertiary-container`) |
| `muted-blue` | `#8AB9E8` | Aksen sekunder di atas latar gelap/footer (`secondary-container`) |
| `white` | `#FFFFFF` | Permukaan kartu, panel ekspansi karya, input form (`surface-container-lowest`) |

### 2.2 Token Semantik Lengkap
| Token Tailwind | Hex | Peran |
| :--- | :--- | :--- |
| `light-primary` | `#142744` | Aksi primer & tinta utama |
| `light-on-primary` | `#FFFFFF` | Teks/ikon di atas `light-primary` |
| `light-primary-container` | `#DCEEFF` | Kontainer aksen Pale Blue |
| `light-on-primary-container` | `#142744` | Teks di atas `light-primary-container` |
| `light-secondary` | `#30628C` | Label kategori, subjudul seksi (`eyebrow`), hover tombol primer |
| `light-on-secondary` | `#FFFFFF` | Teks di atas `light-secondary` |
| `light-secondary-container` | `#8AB9E8` | Label seksi di atas latar footer Deep Navy |
| `light-on-secondary-container` | `#001D33` | Teks di atas `light-secondary-container` |
| `light-tertiary` | `#4F453C` | Aksen tersier hangat |
| `light-on-tertiary` | `#FFFFFF` | Teks di atas `light-tertiary` |
| `light-tertiary-container` | `#F5E5D9` | Kontainer aksen Soft Peach (Pengumuman & badge agenda) |
| `light-on-tertiary-container` | `#221A13` | Teks di atas `light-tertiary-container` |
| `light-background` / `light-surface` | `#F8FAFC` | Latar dasar halaman |
| `light-on-background` / `light-on-surface` | `#142744` | Teks utama di atas latar dasar |
| `light-surface-container-lowest` | `#FFFFFF` | Permukaan putih bersih untuk kartu, seksi bergantian, dan input |
| `light-surface-container-low` | `#F2F4F6` | Permukaan netral tingkat rendah |
| `light-surface-container` | `#ECEEF0` | Latar badge status netral (mis. pameran `SELESAI`) |
| `light-surface-container-high` | `#E6E8EA` | Permukaan netral kontras menengah |
| `light-on-surface-variant` | `#44474D` | Teks sekunder, deskripsi, tautan nav non-aktif |
| `light-outline` | `#75777E` | Garis batas penegas |
| `light-outline-variant` | `#C5C6CE` | Garis pemisah struktural `1px` (`border` & `divide-y`) |
| `light-error` | `#BA1A1A` | Pesan/status validasi error |
| `light-on-error` | `#FFFFFF` | Teks di atas `light-error` |

---

## 3. Font & Tipografi (Typography)

### 3.1 Keluarga Font
- **Display & Headline (`font-display`, `font-headline`):** `Plus Jakarta Sans` (weights: `500`, `600`) — karakter geometris-arsitektural untuk judul halaman dan bagian.
- **Title, Body & Label (`font-title`, `font-body`, `font-label`):** `Instrument Sans` (weights: `400`, `500`, `600`) — keterbacaan tinggi untuk paragraf, tombol, chip, dan navigasi.
- **Metadata Monospace (`label-sm` pada sistem desain):** `Source Code Pro` (weight: `500`) / angka `tabular-nums` untuk tahun karya, dimensi, nomor urut misi (`01`, `02`, `03`), dan tanggal pameran.
- **Ikon Antarmuka:** `Material Symbols Outlined` (hanya digunakan secara fungsional: `menu`, `close`, `search`, `arrow_forward`, `arrow_outward`, `expand_more`, `expand_less`, `filter_list`).

### 3.2 Skala Tipografi
| Token | Font Family | Ukuran | Line Height | Letter Spacing | Weight | Penggunaan |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | Plus Jakarta Sans | `64px` | `68px` | `-1.5px` | `600` | Headline utama Hero Desktop |
| `display-lg-mobile` | Plus Jakarta Sans | `32px` | `36px` | `-0.75px` | `600` | Headline utama Hero Mobile |
| `display-md` | Plus Jakarta Sans | `48px` | `54px` | `-1px` | `600` | Judul halaman dalam (Galeri Karya, Agenda Pameran) |
| `display-md-mobile` | Plus Jakarta Sans | `28px` | `34px` | `-0.5px` | `600` | Judul halaman dalam pada Mobile |
| `headline-lg` | Plus Jakarta Sans | `36px` | `42px` | `-0.6px` | `600` | Judul seksi utama Desktop |
| `headline-lg-mobile` | Plus Jakarta Sans | `24px` | `30px` | `-0.3px` | `600` | Judul seksi utama Mobile |
| `headline-md` | Plus Jakarta Sans | `24px` | `30px` | `-0.3px` | `600` | Wordmark `JUWUU`, judul karya utama & sub-seksi |
| `title-lg` | Plus Jakarta Sans | `20px` | `28px` | `-0.2px` | `500` | Judul kartu karya, berita, program studi, pernyataan visi |
| `title-md` | Instrument Sans | `16px` | `22px` | `0px` | `600` | Judul item pengumuman & daftar ringkas mobile |
| `body-lg` | Instrument Sans | `18px` | `28px` | `0px` | `400` | Lead paragraph pada Hero & header halaman |
| `body-md` | Instrument Sans | `15px` | `24px` | `0px` | `400` | Paragraf umum, deskripsi karya, informasi kontak |
| `label-lg` | Instrument Sans | `14px` | `20px` | `0.1px` | `500` | Menu navbar utama, teks tombol CTA utama |
| `label-md` | Instrument Sans | `12px` | `16px` | `0.3px` | `500` | Chip filter, label input form, hak cipta, CTA sekunder |
| `label-sm` | Source Code Pro / Instrument Sans | `12px` | `16px` | `0.6px` | `500` | Eyebrow uppercase, kategori karya, tanggal, tahun (`tabular-nums`) |

---

## 4. Jarak, Tata Letak, Bentuk & Transisi (Spacing, Layout, Shapes & Motion)

### 4.1 Skala Jarak (Spacing)
Berbasis ritme `8px` dengan langkah mikro `4px`:

| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `gutter-xs` | `4px` | Jarak mikro antar label eyebrow dan judul, padding badge status |
| `gutter-sm` | `8px` | Jarak ikon-ke-teks di tombol, celah barisan chip filter |
| `gutter-md` | `16px` | Padding vertikal tombol utama, padding kartu mobile, jarak elemen vertikal |
| `gutter-lg` | `24px` | Padding internal kartu desktop (`p-gutter-lg`), jarak menu navigasi |
| `gutter-xl` | `32px` | Gap kolom grid utama (`gap-gutter-xl`), padding blok pengenalan/pengumuman |
| `section` | `64px` | Padding vertikal antar seksi utama desktop (`py-section`) |
| `section-lg` | `96px` | Jarak seksi berskala besar |
| `page-margin` | `48px` | Margin horizontal kontainer desktop (`lg:px-page-margin`) |
| `page-margin-mobile` | `20px` | Margin horizontal kontainer mobile (`px-page-margin-mobile`) |

### 4.2 Grid & Responsivitas
- **Kontainer Maksimum:** `max-w-7xl` (`1280px`) terpusat (`mx-auto`).
- **Desktop (`1366px` / `lg`):** Grid 12-kolom asimetris:
  - Hero: `7 kolom` teks editorial + `5 kolom` figur instalasi 3D (`aspect-[4/3]`).
  - Tentang & Visi-Misi: `5 kolom` blok Pale Blue + `7 kolom` Visi & daftar Misi bernomor (`01`–`03`).
  - Galeri Beranda: `4 kolom` karya potret (`aspect-[3/4]`) + `8 kolom` tumpukan karya lanskap (`aspect-[16/9]`) dan kartu split horizontal.
  - Galeri Karya Lengkap: Variasi lebar dan proporsi (`5 kolom` `3:4` + `7 kolom` `4:3`, lalu `8 kolom` `16:9` + `4 kolom` `1:1`).
  - Agenda Pameran Beranda: `7 kolom` pameran sorotan + `5 kolom` daftar pameran mendatang/selesai.
  - Berita & Pengumuman: `7 kolom` daftar berita + `5 kolom` blok pengumuman Soft Peach.
  - Program Studi & Fasilitas: `6 kolom` + `6 kolom` daftar garis tipis (`divide-y`).
- **Mobile (`360px`):** Grid 1-kolom fluida dengan `px-page-margin-mobile` (`20px`), tombol CTA lebar penuh (`flex-col`), dan navbar ringkas setinggi `64px` (`h-16`).

### 4.3 Radius Sudut (Border Radius)
| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `rounded-none` | `0px` | Garis pemisah penuh |
| `rounded-sm` | `2px` | Standar utama untuk seluruh tombol, kartu karya, gambar, badge status, dan input |
| `rounded` | `4px` | Kontainer umum |
| `rounded-md` / `rounded-lg` | `8px` / `12px` | Cadangan kontainer khusus |
| `rounded-full` | `9999px` | Khusus komponen **Chip** filter kategori/status |

### 4.4 Transisi (Motion)
- `state-change`: `120ms ease-out` (hover warna tombol, border kartu, chip, tautan nav).
- `expand-artwork`: `240ms cubic-bezier(0.2, 0, 0, 1)` (pembukaan panel detail karya di beranda).
- `surface-enter`: `220ms cubic-bezier(0.2, 0, 0, 1)` (transisi masuk permukaan).

---

## 5. Komponen Antarmuka (Components)

### 5.1 Navbar & Mobile Drawer
- **Struktur:** `sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant`. Tinggi `h-20` (`80px`) di desktop, `h-16` (`64px`) di mobile.
- **Brand:** Wordmark `JUWUU` (`font-display text-headline-md text-light-primary`) berdampingan dengan sub-label `ISBJ` (`text-label-sm uppercase text-light-on-surface-variant`).
- **State Aktif Navigasi:** `text-light-primary border-b-2 border-light-primary pb-1` (`aria-current="page"`).
- **Navigasi Mobile:** Tombol hamburger `w-10 h-10 border border-light-outline-variant rounded-sm` dengan state Alpine `x-data="{ menuOpen: false }"` yang membuka drawer vertikal di bawah header.

### 5.2 Button
- **Primary (`button-primary` / `button-with-icon`):** Latar `bg-light-primary` (`#142744`), teks `text-light-on-primary` (`#FFFFFF`), `px-gutter-lg py-gutter-md rounded-sm font-label text-label-lg`, hover `hover:bg-light-secondary` (`#30628C`).
- **Secondary (`button-secondary`):** Latar `bg-light-surface`, teks `text-light-primary`, `border border-light-outline-variant rounded-sm`, hover `hover:bg-light-primary-container hover:border-light-primary`.
- **Tertiary (`button-tertiary`):** Transparan dengan garis bawah `border-b border-light-primary pb-1 text-light-primary hover:text-light-secondary`.
- **Icon / Close (`button-icon`):** Kotak `w-10 h-10` atau tombol bertuliskan `Tutup` + ikon `close` dengan border `border-light-outline-variant`, hover `hover:bg-light-primary hover:text-light-on-primary`.

### 5.3 Chip Filter (`chip-action`)
- Digunakan untuk memfilter kategori pada **Galeri Karya** (`Semua`, `Instalasi`, `Tekstil`, `Seni Media`, `Keramik`) dan status pada **Agenda Pameran** (`Semua`, `Berlangsung`, `Mendatang`, `Selesai`).
- **Bentuk:** `px-gutter-md py-gutter-sm border rounded-full font-label text-label-md`.
- **State Terpilih (`aria-pressed="true"`):** `bg-light-primary text-light-on-primary border-light-primary`.
- **State Default (`aria-pressed="false"`):** `bg-light-surface-container-lowest text-light-on-surface border-light-outline-variant hover:bg-light-primary-container hover:border-light-primary`.

### 5.4 Input Field & Pencarian (`input-field-text`, `input-field-icon`)
- **Label:** `font-label text-label-md text-light-on-surface` dengan jarak `gap-gutter-xs`.
- **Kotak Input:** `bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant rounded-sm py-gutter-sm px-gutter-md` (`pl-10` bila menggunakan ikon `search` di kiri).
- **Focus State:** `focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none`.

### 5.5 Kartu Karya & Panel Ekspansi Tunggal (Galeri)
- **Kartu Karya (`card-elevated` / `card-interactive-2`):**
  - Kontainer `bg-light-surface-container-lowest border border-light-outline-variant rounded-sm overflow-hidden`.
  - Gambar karya penuh dengan `border-b border-light-outline-variant` dan rasio bervariasi (`aspect-[3/4]`, `aspect-[4/3]`, `aspect-[16/9]`, `aspect-square`).
  - Metadata menggunakan baris kategori (`text-label-sm uppercase text-light-secondary`) dan tahun (`tabular-nums`), diikuti judul karya (`text-title-lg` atau `text-headline-md`) serta nama kreator & media (`text-body-md text-light-on-surface-variant`).
- **Interaksi Ekspansi Tunggal di Beranda (`x-data="{ activeArtwork: null }"`):**
  - Hanya satu karya yang dapat diperluas pada satu waktu.
  - Kartu yang sedang aktif berubah menjadi `border-light-primary bg-light-primary-container`.
  - Pada desktop, panel pratinjau kuratorial muncul di atas grid (`border border-light-primary rounded-sm p-gutter-xl`) menampilkan foto `4:3`, deskripsi kuratorial, tabel spesifikasi `MEDIA` & `DIMENSI`/`LOKASI`, tautan `Buka Detail Karya`, serta tombol `Tutup`.
  - Pada mobile, detail terbuka secara *inline accordion* tepat di bawah kartu yang diklik dengan latar `bg-light-primary-container`.

### 5.6 Badge Status & Baris Agenda Pameran
- **Badge Status Pameran (`px-gutter-sm py-gutter-xs rounded-sm font-label text-label-sm uppercase`):**
  - `BERLANGSUNG`: `bg-light-primary text-light-on-primary`
  - `MENDATANG`: `bg-light-primary-container text-light-on-primary-container` atau `bg-light-tertiary-container text-light-on-tertiary-container`
  - `SELESAI`: `bg-light-surface-container text-light-on-surface-variant`
- **Baris Daftar Agenda:** Grid 12-kolom dengan pemisah `divide-y divide-light-outline-variant` (`3 kolom` status & tanggal + `6 kolom` judul & ringkasan + `3 kolom` lokasi rata kanan).

### 5.7 Blok Kontainer Editorial & Daftar Garis Tipis
- **Blok Pengenalan Institusi:** `bg-light-primary-container text-light-on-primary-container p-gutter-xl rounded-sm border border-light-outline-variant`.
- **Blok Pengumuman Resmi:** `bg-light-tertiary-container text-light-on-tertiary-container p-gutter-xl rounded-sm border border-light-outline-variant`.
- **Daftar Editorial (Misi, Berita, Program Studi, Fasilitas):** Tanpa kotak kartu berulang; cukup menggunakan `flex flex-col divide-y divide-light-outline-variant` dengan `py-gutter-md`.

### 5.8 Footer
- Latar `bg-light-primary` (`#142744`) dengan teks `text-light-on-primary`, alamat sekunder `text-light-primary-container`, dan judul kolom `text-light-secondary-container uppercase` (`NAVIGASI`, `KORESPONDENSI`), dipisahkan oleh `border-b border-light-secondary`.

---

## 6. Konfigurasi Tailwind Referensi

```js
// Referensi token theme.extend dari halaman Stitch JUWUU
{
  colors: {
    'deep-navy': '#142744',
    'off-white': '#F8FAFC',
    'pale-blue': '#DCEEFF',
    'soft-peach': '#F5E5D9',
    'muted-blue': '#8AB9E8',
    'light-primary': '#142744',
    'light-on-primary': '#FFFFFF',
    'light-primary-container': '#DCEEFF',
    'light-on-primary-container': '#142744',
    'light-secondary': '#30628C',
    'light-on-secondary': '#FFFFFF',
    'light-secondary-container': '#8AB9E8',
    'light-on-secondary-container': '#001D33',
    'light-tertiary': '#4F453C',
    'light-on-tertiary': '#FFFFFF',
    'light-tertiary-container': '#F5E5D9',
    'light-on-tertiary-container': '#221A13',
    'light-background': '#F8FAFC',
    'light-on-background': '#142744',
    'light-surface': '#F8FAFC',
    'light-on-surface': '#142744',
    'light-surface-container-lowest': '#FFFFFF',
    'light-surface-container-low': '#F2F4F6',
    'light-surface-container': '#ECEEF0',
    'light-surface-container-high': '#E6E8EA',
    'light-on-surface-variant': '#44474D',
    'light-outline': '#75777E',
    'light-outline-variant': '#C5C6CE',
    'light-error': '#BA1A1A',
    'light-on-error': '#FFFFFF',
  },
  borderRadius: {
    'none': '0px',
    'sm': '2px',
    'DEFAULT': '4px',
    'md': '8px',
    'lg': '12px',
    'full': '9999px',
  },
  spacing: {
    'gutter-xs': '4px',
    'gutter-sm': '8px',
    'gutter-md': '16px',
    'gutter-lg': '24px',
    'gutter-xl': '32px',
    'section': '64px',
    'section-lg': '96px',
    'page-margin': '48px',
    'page-margin-mobile': '20px',
  },
  fontFamily: {
    'display': ['"Plus Jakarta Sans"', 'sans-serif'],
    'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
    'title': ['"Instrument Sans"', 'sans-serif'],
    'body': ['"Instrument Sans"', 'sans-serif'],
    'label': ['"Instrument Sans"', 'sans-serif'],
  },
}
```

---

## 7. Daftar Artefak Halaman di Folder `design/`

| Halaman Stitch | ID Screen | Ukuran | File HTML | Tangkapan Layar |
| :--- | :--- | :--- | :--- | :--- |
| **Beranda — JUWUU** | `node_8147316358879991762` | `1280 × 4661` (Desktop) | `design/beranda.html` | `design/beranda.png` |
| **Galeri Karya — JUWUU** | `node_16793462185341184054` | `1280 × 2183` (Desktop) | `design/galeri-karya.html` | `design/galeri-karya.png` |
| **Agenda Pameran — JUWUU** | `node_10748253870379683973` | `1280 × 1770` (Desktop) | `design/agenda-pameran.html` | `design/agenda-pameran.png` |
| **Beranda (Mobile) — JUWUU** | `node_14427668579305672256` | `390 × 3837` (Mobile) | `design/beranda-mobile.html` | `design/beranda-mobile.png` |
| **Thumbnail Proyek Stitch** | `files/4809565057585460519` | Pratinjau Hero | — | `design/project-thumbnail.png` |
