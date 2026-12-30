# PRD Portal Institut Seni dan Budaya Juwuu

## 1. Latar Belakang dan Tujuan
Portal resmi Institut Seni dan Budaya Juwuu (ISBJ) sebagai pusat informasi institusi, publikasi karya seni, dan agenda pameran. Konten dikelola melalui dashboard admin agar informasi dapat diperbarui tanpa mengubah kode.

## 2. Pengguna
- **Pengunjung:** calon mahasiswa, mahasiswa, orang tua, mitra, dan masyarakat umum.
- **Editor:** mengelola berita, pengumuman, karya, dan pameran.
- **Admin:** mengelola seluruh konten, pengguna, dan dashboard.

## 3. Fitur Publik
- **Beranda:** hero, sambutan institusi, visi-misi, berita, pengumuman, karya unggulan, dan pameran.
- **Profil:** informasi institusi, sejarah singkat, visi, dan misi.
- **Program Studi:** daftar dan detail program studi.
- **Fasilitas:** informasi fasilitas kampus.
- **Berita dan Pengumuman:** daftar, pencarian, dan halaman detail.
- **Galeri Karya:** menampilkan karya dengan informasi kreator, kategori, media, dan tahun. Karya dapat diperluas untuk melihat detailnya.
- **Agenda Pameran:** informasi pameran mendatang, berlangsung, dan selesai.
- **Kontak dan Footer:** informasi kontak serta tautan navigasi.

## 4. Fitur Admin
- Login dan dashboard.
- CRUD berita dan pengumuman.
- CRUD program studi dan fasilitas.
- CRUD galeri karya dan agenda pameran.
- Pengaturan status publikasi konten.
- Manajemen pengguna dan role (admin saja).

## 5. Hak Akses
- **Admin:** memiliki akses penuh ke seluruh modul, termasuk manajemen pengguna.
- **Editor:** hanya dapat mengelola berita, pengumuman, karya, dan pameran.
- Editor tidak dapat mengakses manajemen pengguna dan harus menerima respons 403 Forbidden.
- Pengunjung hanya dapat mengakses halaman publik.

## 6. Data
Tabel utama:
- `users`
- `news`
- `announcements`
- `study_programs`
- `facilities`
- `artworks`
- `exhibitions`

Setiap konten publik memiliki slug unik, status publikasi, dan informasi yang diperlukan. Data pengelola konten terhubung dengan tabel `users`.

## 7. Kebutuhan Non-Fungsional
- Responsif pada layar 360 px dan 1366 px.
- Validasi input di server.
- Perlindungan CSRF dan hashing password.
- Pagination untuk daftar konten.
- Slug unik untuk halaman detail.
- Pembatasan tipe dan ukuran file gambar.
- Autentikasi dan otorisasi berdasarkan role.
- Kode portabel untuk MySQL dan PostgreSQL.

## 8. Teknologi
- Laravel 13
- Blade
- Tailwind CSS
- Alpine.js
- MySQL (lokal)
- PostgreSQL melalui Supabase (online)
- Supabase Storage untuk penyimpanan gambar
- Vercel untuk deployment

Gunakan Eloquent dan hindari SQL khusus MySQL agar aplikasi tetap kompatibel dengan PostgreSQL.

## 9. Di Luar Lingkup
- PMB online dan pembayaran kuliah.
- SIAKAD dan sistem penilaian akademik.
- Learning Management System (LMS).
- Marketplace karya seni.
- Chat dan komentar publik.

## 10. Kriteria Selesai
- Seluruh halaman publik utama tersedia dan responsif.
- Konten yang dikelola admin tampil pada halaman publik.
- Galeri karya memiliki fitur perluasan dan halaman detail.
- Agenda pameran dapat dikelola dan ditampilkan.
- Admin dapat mengelola seluruh modul.
- Editor hanya dapat mengakses modul yang diizinkan.
- Editor ditolak (403) saat membuka manajemen pengguna.
- Validasi, pagination, dan slug unik berjalan.
- Minimal lima feature test berhasil dijalankan.
- Aplikasi berhasil menggunakan PostgreSQL Supabase dan dapat diakses melalui deployment Vercel.