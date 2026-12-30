# Prompt Backend — Institut Seni dan Budaya Juwuu

Jalankan tiga prompt berikut satu per satu. Periksa hasil, jalankan pengujian, dan commit setiap tahap sebelum melanjutkan.

### Tahap 1 — Database dan Model

Berdasarkan `docs/PRD.md`, buat migration, model, relasi, factory, dan seeder untuk tabel `users`, `news`, `announcements`, `study_programs`, `facilities`, `artworks`, dan `exhibitions`.

- Gunakan nama tabel `artworks` dan `exhibitions` secara persis.
- Tambahkan timestamps, foreign key yang relevan, dan slug unik untuk konten publik.
- Buat data demo yang masuk akal dan seeder yang aman dijalankan ulang.
- Ambil akun admin awal dari `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env`, jangan hardcode credential.
- Pastikan kode kompatibel dengan MySQL lokal dan PostgreSQL Supabase.
- Gunakan mass assignment secara aman.
- Periksa struktur proyek dan file yang sudah ada sebelum mengubah kode.

Jalankan migration, seeder, dan pemeriksaan yang relevan. Laporkan file yang berubah dan hasil aktual.

### Tahap 2 — Autentikasi dan Hak Akses

Buat fitur login dan logout untuk admin/editor menggunakan autentikasi Laravel.

- Gunakan hashing password Laravel.
- Jangan sediakan registrasi publik.
- Terapkan role `admin` dan `editor` menggunakan middleware dan Policy.
- Admin dapat mengakses seluruh modul, termasuk manajemen pengguna.
- Editor hanya dapat mengelola berita, pengumuman, karya, dan pameran.
- Pastikan editor mendapat HTTP 403 saat mengakses manajemen pengguna, termasuk melalui request langsung.
- Batasi percobaan login.
- Terapkan CSRF protection dan jangan menampilkan credential di output.

Buat feature test untuk autentikasi dan hak akses, termasuk pengujian editor mendapat 403. Jalankan test dan laporkan hasil aktual.

### Tahap 3 — CRUD dan Integrasi Data

Buat CRUD admin untuk semua modul dalam PRD: berita, pengumuman, program studi, fasilitas, karya, dan pameran.

- Gunakan Form Request untuk validasi server dan Policy untuk otorisasi.
- Terapkan pagination, pencarian menggunakan `whereLike`, dan slug unik.
- Validasi field wajib, status publikasi, serta MIME/type dan ukuran gambar.
- Pastikan tanggal selesai pameran tidak lebih awal daripada tanggal mulai.
- Untuk `artworks`, sediakan filter kategori dan media.
- Untuk `exhibitions`, sediakan penanda pameran mendatang, berlangsung, dan selesai berdasarkan tanggal.
- Gunakan Storage dengan disk dari konfigurasi, bukan path tetap. Siapkan agar dapat menggunakan Supabase Storage pada deployment.
- Ganti data contoh halaman publik dengan data dari database.
- Pastikan hanya konten berstatus terbit yang tampil di halaman publik.
- Gunakan eager loading bila diperlukan dan route model binding atau pencarian slug yang konsisten.
- Detail konten publik menggunakan slug dan menghasilkan 404 jika tidak ditemukan.

Buat dan jalankan minimal lima feature test yang mencakup akses halaman publik, dashboard, hak akses admin/editor, CRUD, draft tidak tampil di publik, dan slug tidak ditemukan.

Jalankan `php artisan test`, perbaiki kegagalan, lalu laporkan hasil aktual. Jangan mengklaim test berhasil jika belum dijalankan.

### Ketentuan untuk Semua Tahap

- Baca `AGENTS.md` dan `docs/PRD.md` sebelum bekerja.
- Tampilkan rencana singkat dan daftar file yang akan dibuat/diubah sebelum mengedit kode.
- Jangan menimpa atau menghapus pekerjaan yang sudah ada tanpa menjelaskan dampaknya.
- Jangan menambahkan package atau layanan baru tanpa alasan jelas.
- Jangan menaruh `.env`, API key, token, atau password di Git.
- Jangan mengaktifkan Supabase Data API jika instruksi tugas mensyaratkan nonaktif.
- Jelaskan keputusan teknis dan kode penting dengan bahasa sederhana.
- Setelah setiap tahap, laporkan ringkasan pekerjaan, file yang berubah, perintah yang dijalankan, hasil pemeriksaan/test, error dan perbaikannya, serta langkah berikutnya.
- Jangan lanjut ke tahap berikutnya sebelum tahap saat ini selesai diperiksa dan disetujui.

**Kriteria selesai:** migration dan seeder berjalan, autentikasi dan role berfungsi, seluruh CRUD sesuai PRD tersedia, validasi dan otorisasi diterapkan di server, pagination dan pencarian berfungsi, minimal lima feature test lulus, serta struktur siap diuji pada PostgreSQL Supabase.