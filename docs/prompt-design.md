# Design Prompt — Institut Seni dan Budaya Juwuu

Rancang antarmuka web portal **Institut Seni dan Budaya Juwuu (ISBJ)** menggunakan bahasa Indonesia.

**Gaya:** Minimalist Futuristic Editorial × Contemporary Art Institution. Resmi, modern, minimalis, artistik, bersih, dan memiliki karakter visual yang kuat. Desain harus mencerminkan institusi pendidikan seni dan budaya, bukan template universitas generik atau landing page perusahaan.

**Identitas visual:**
- Brand: JUWUU.
- Warna utama: Deep Navy `#142744`.
- Latar: Off-white `#F8FAFC`.
- Aksen: Pale Blue `#DCEEFF`, Soft Peach `#F5E5D9`, Muted Blue `#8AB9E8`.
- Gunakan tipografi sans-serif modern dengan karakter editorial.
- Utamakan whitespace, hierarki visual, dan komposisi asimetris.
- Gunakan visual abstrak 3D bergaya instalasi seni kontemporer pada hero.
- Gunakan bahasa Indonesia untuk seluruh antarmuka.

**Halaman desktop:**

1. **Beranda:** navbar, hero dengan headline editorial dan visual abstrak 3D, pengenalan institusi, visi-misi, berita, pengumuman, galeri karya, agenda pameran, program studi, fasilitas, dan footer.
2. **Profil Institusi:** pengenalan, sejarah singkat, visi, dan misi.
3. **Program Studi:** daftar dan detail program studi.
4. **Fasilitas:** informasi fasilitas kampus.
5. **Berita:** daftar berita, pencarian, kategori, dan detail berita.
6. **Pengumuman:** daftar dan detail pengumuman.
7. **Galeri Karya:** galeri editorial dengan komposisi gambar bervariasi, informasi kreator, kategori, media, tahun, filter kategori, dan detail karya.
8. **Detail Karya:** gambar utama berukuran besar, informasi karya, deskripsi, dan karya terkait.
9. **Agenda Pameran:** daftar pameran mendatang, berlangsung, dan selesai.
10. **Detail Pameran:** poster atau dokumentasi, judul, tanggal, lokasi, dan deskripsi.
11. **Kontak:** informasi dan kontak institusi.
12. **Login Admin:** form autentikasi dengan desain konsisten.
13. **Dashboard Admin:** sidebar navigasi, ringkasan, dan pengelolaan konten.
14. **Tabel dan Form Admin:** pengelolaan berita, pengumuman, program studi, fasilitas, karya, pameran, dan pengguna.

**Interaksi khusus:**
- Karya pada beranda dapat diklik untuk diperluas dalam galeri dan menampilkan informasi tambahan.
- Hanya satu karya yang dapat diperluas dalam satu waktu.
- Sediakan kontrol untuk menutup atau memperkecil tampilan karya.
- Setiap karya memiliki halaman detail tersendiri.
- Navigasi dan interaksi harus sederhana serta mudah dipahami.

**Responsivitas:** desain mobile 360 px dan desktop 1366 px. Navbar menyesuaikan layar, komposisi hero berubah secara alami, gambar mempertahankan proporsi, dan tidak ada horizontal overflow.

Gunakan komponen, warna, tipografi, dan pola interaksi yang konsisten di seluruh halaman.

Hindari layout kartu yang berulang, dekorasi berlebihan, glassmorphism, ikon tanpa fungsi, gradien berlebihan, statistik fiktif, dan elemen visual yang tidak memiliki tujuan.

**Prioritas desain:** beranda, galeri karya, dan agenda pameran sebagai identitas utama JUWUU.

Pastikan seluruh desain dapat diimplementasikan menggunakan Laravel Blade, Tailwind CSS, dan Alpine.js.