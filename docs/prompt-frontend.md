# Prompt Frontend — Institut Seni dan Budaya Juwuu

Baca `AGENTS.md`, `docs/PRD.md`, `docs/prompt-desain.md`, dan folder `design/` sebelum mulai bekerja.

**Tugas:** Bangun FRONTEND halaman publik Institut Seni dan Budaya Juwuu (JUWUU.) menggunakan Laravel Blade.

**Stack:**
- Laravel 13
- Blade
- Tailwind CSS
- Alpine.js
- Vite

**Ketentuan implementasi:**
- Gunakan layout Blade bersama.
- Buat komponen navbar, footer, tombol, judul bagian, dan elemen konten yang digunakan berulang.
- Gunakan Tailwind CSS dan Alpine.js melalui Vite, bukan CDN.
- Gunakan Alpine.js untuk interaksi sederhana seperti menu mobile dan hero slider.
- Gunakan route Laravel dan data dari controller.
- Gunakan pagination untuk daftar konten.
- Tampilkan hanya konten yang berstatus publikasi.
- Sediakan tampilan kosong jika data belum tersedia.
- Pastikan form dan pesan validasi mudah dipahami.

**Halaman yang dibuat:**
1. Beranda: hero, sambutan institusi, visi-misi, berita, pengumuman, karya pilihan, pameran mendatang, program studi, fasilitas, dan footer.
2. Profil: informasi institusi, visi, dan misi.
3. Program Studi: daftar dan detail program studi.
4. Fasilitas: daftar fasilitas.
5. Berita: daftar berpaginasi dan detail berita.
6. Pengumuman: daftar dan detail pengumuman.
7. Galeri Karya: daftar karya, filter kategori/media, dan detail karya.
8. Pameran: daftar pameran berdasarkan status dan detail pameran.
9. Kontak: informasi kontak institusi.

**Arahan desain:**
- Ikuti `design/DESIGN.md` jika tersedia; jika belum ada, gunakan `docs/prompt-desain.md` sebagai acuan.
- Pertahankan identitas visual Minimalist Futuristic Editorial × Contemporary Art Institution.
- Gunakan warna, tipografi, navbar, dan footer secara konsisten.
- Utamakan karya seni, editorial layout, dan whitespace.
- Hindari desain generik, card berlebihan, dekorasi tanpa fungsi, dan elemen visual yang tidak diperlukan.

**Responsivitas:**
- Mobile: 360 px.
- Desktop: 1366 px.
- Hindari horizontal overflow.
- Pastikan navigasi, galeri, gambar, dan tombol nyaman digunakan di mobile.

**Batasan:**
- Fokus hanya pada frontend halaman publik.
- Jangan membuat atau mengubah migration, model, database, autentikasi, maupun backend tanpa persetujuan.
- Gunakan data contoh dari controller sementara integrasi database belum tersedia.
- Jangan membuat tombol atau tautan yang tidak berfungsi.
- Jangan menambahkan dependensi baru tanpa persetujuan.
- Jangan mengubah folder `design/`.

**Alur kerja:**
1. Periksa struktur proyek dan file yang tersedia.
2. Tampilkan rencana pengerjaan beserta daftar file yang akan dibuat atau diubah.
3. Tunggu persetujuan sebelum mengimplementasikan.
4. Kerjakan secara bertahap berdasarkan kelompok halaman.
5. Jalankan `npm run build` dan periksa seluruh route yang dibuat.
6. Perbaiki error yang ditemukan.
7. Laporkan file yang berubah, hasil pengujian, dan pekerjaan yang belum selesai.

**Kriteria selesai:** seluruh halaman publik tersedia, tampilan responsif, navigasi berfungsi, tidak ada error route atau asset yang diketahui, dan desain konsisten dengan identitas JUWUU.

untuk tampilan webnya, loginnya dimana ya? aku belum melihat tombol atau arahan untuk pengguna dimintai login, sebelumnya tolong dong ubah bagian 