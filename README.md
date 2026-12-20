# TANGANI — Temukan Layanan, Dapatkan Solusi

**TANGANI** adalah platform direktori pencarian dan rekomendasi teknisi atau penyedia jasa lokal berbasis web untuk wilayah **Kota Bengkulu**. Aplikasi ini membantu masyarakat menemukan dan membandingkan penyedia jasa berdasarkan kategori layanan, wilayah kelurahan, estimasi harga, dan ulasan pelanggan, lalu menghubungi teknisi secara langsung melalui telepon atau WhatsApp.

> **Catatan Ruang Lingkup:** TANGANI berfokus pada penemuan dan rekomendasi penyedia jasa. Platform ini **tidak** menangani pemesanan jasa, pembayaran online, penawaran harga, chat internal, maupun pelaksanaan pekerjaan.

---

## Teknologi yang Digunakan

- **Backend:** Laravel 13 (PHP)
- **Frontend:** Blade, Bootstrap 5 (CDN), Bootstrap Icons, CSS kustom (`public/css/tangani.css` — tanpa build Vite)
- **Database:** PostgreSQL (Supabase) / SQLite (pengembangan lokal)
- **Storage Media:** Disk lokal `public` (siap diarahkan ke Supabase Storage S3-compatible)
- **Pengujian:** PHPUnit

---

## Fitur Utama

### 1. Halaman Publik
- **Beranda:** Hero pencarian cepat (kata kunci, kategori, dan kecamatan/kelurahan), *chip* subkategori populer, ringkasan cakupan direktori, daftar kategori ringkas, dan profil teknisi pilihan.
- **Kategori & Subkategori Layanan:** Daftar struktur 2 level kategori (6 kategori induk & 21 subkategori) beserta jumlah penyedia jasa aktif.
- **Pencarian, Filter & Pengurutan:** Pencarian berdasarkan kata kunci, kategori/subkategori, kecamatan/kelurahan, rentang harga (mendukung tipe `fixed`, `range`, dan `starting_from`), rating minimum, serta pengurutan relevansi, rating tertinggi, harga terendah, dan harga tertinggi. Dilengkapi sidebar filter di desktop dan *offcanvas drawer* di mobile.
- **Rekomendasi *Rule-Based*:** Menampilkan hingga 5 teknisi paling relevan berdasarkan bobot skor (subkategori, kategori, wilayah, harga, rating, dan jumlah ulasan). Teknisi baru tanpa ulasan tetap diberi skor netral agar berpeluang muncul.
- **Detail Profil Teknisi:** Header profil, tab navigasi seksi (`Layanan`, `Wilayah`, `Ulasan`, `Serupa`), daftar layanan & galeri gambar (*lightbox*), wilayah layanan per kecamatan, distribusi rating, ulasan publik, tombol kontak langsung (WhatsApp & Telepon + *sticky bottom bar* di mobile), dan *disclaimer* platform.
- **Halaman Legal:** Ketentuan Layanan dan Kebijakan Privasi.

### 2. Autentikasi & Keamanan
- **Registrasi Terpisah:** Pendaftaran publik untuk **Pelanggan** dan **Teknisi** (akun admin dibuat melalui seeder).
- **Login, Logout & Reset Password:** Autentikasi berbasis session Laravel dengan *hash* password dan tautan reset kata sandi.
- **Pembatasan Akses & Anti-Spam:** Middleware role (`customer`, `technician`, `admin`), blokir otomatis akun `suspended`, Laravel Policy kepemilikan data, serta *rate limiting* pada login, registrasi, ulasan, dan laporan.

### 3. Fitur Pelanggan (`customer`)
- **Dashboard & Edit Profil:** Ringkasan aktivitas serta pengelolaan data akun (alamat bersifat opsional).
- **Rating & Ulasan:** Memberikan rating 1–5 dan komentar (maks. 1 ulasan per teknisi), serta mengedit atau menghapus ulasan milik sendiri. Rating rata-rata teknisi otomatis diperbarui.
- **Pelaporan Ulasan:** Melaporkan ulasan yang dianggap melanggar aturan melalui modal cepat (tanpa duplikasi laporan `pending`).

### 4. Fitur Teknisi (`technician`)
- **Dashboard & Status Publikasi:** Panel *step-by-step* 3 langkah (`Profil & Kontak` → `Layanan & Harga` → `Wilayah Layanan`). Teknisi dapat menyimpan sebagai `draft` atau langsung mempublikasikan profil (`published`) tanpa menunggu persetujuan admin.
- **Profil Usaha & Media:** Pengelolaan nama usaha, deskripsi, lokasi usaha, kontak telepon/WhatsApp, jam operasional, dan foto profil/logo (JPG/PNG/WebP, maks. 2 MB).
- **Pengelolaan Layanan & Harga:** CRUD layanan dengan tipe harga `Harga Tetap`, `Rentang Harga`, atau `Mulai Dari`, satuan harga terstandar, toggle ketersediaan, serta maks. 3 gambar per layanan.
- **Pengelolaan Wilayah Layanan:** Pemilihan multi-kelurahan di seluruh 9 kecamatan dan 67 kelurahan Kota Bengkulu (terpisah dari lokasi usaha).
- **Ulasan Masuk & Pelaporan:** Melihat ulasan yang diterima serta status moderasinya, dan melaporkan ulasan yang melanggar aturan.

### 5. Fitur Admin (`admin`)
- **Dashboard Admin:** Ringkasan jumlah pengguna, teknisi publik, ulasan tampil, dan antrean laporan `pending` (juga tampil sebagai badge notifikasi di navbar).
- **Pengelolaan Pengguna:** Daftar/filter akun dan pengaktifan atau penonaktifan (`active` / `suspended`).
- **Pengelolaan Profil Teknisi:** Mengatur status profil (`draft`, `published`, `suspended`).
- **Pengelolaan Kategori:** CRUD kategori & subkategori 2 level lengkap dengan ikon Bootstrap Icons dan proteksi integritas hapus (`RESTRICT` jika masih dipakai).
- **Laporan Ulasan (`/admin/laporan`):** Tabel antrean pengaduan dari pengguna dengan modal **Tinjau** untuk menetapkan status laporan (`reviewed`, `resolved`, `rejected`), mencatat alasan keputusan, dan opsi menyembunyikan ulasan sekaligus.
- **Moderasi Ulasan (`/admin/ulasan`):** Kontrol seluruh ulasan di platform (dua arah: `visible` ↔ `hidden`) dengan catatan moderasi wajib dan perhitungan ulang rating teknisi otomatis.

---

## Struktur Data Utama

- `users` — akun (`customer`, `technician`, `admin`) dan status (`active`, `suspended`).
- `districts` & `villages` — data resmi 9 kecamatan dan 67 kelurahan Kota Bengkulu.
- `categories` — kategori & subkategori layanan (*self-referencing* `parent_id`).
- `providers` — profil usaha teknisi, kontak, lokasi usaha, status, dan cache rating.
- `provider_services` & `service_images` — daftar layanan, harga, satuan, dan gambar.
- `provider_service_areas` — relasi banyak-ke-banyak teknisi dan kelurahan layanan.
- `reviews` & `review_reports` — ulasan pelanggan, riwayat moderasi, dan laporan ulasan.

---

## Cara Menjalankan Secara Lokal

1. **Install dependensi PHP:**
   ```powershell
   composer install
   ```
2. **Siapkan environment:**
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database di `.env` (PostgreSQL Supabase atau SQLite lokal). Jika memakai PostgreSQL di Laragon, aktifkan `extension=pdo_pgsql` dan `extension=pgsql` di `php.ini`.
3. **Buat symlink storage:**
   ```powershell
   php artisan storage:link
   ```
4. **Migrasi & seed data awal:**
   ```powershell
   php artisan migrate --seed
   ```
5. **Jalankan server lokal:**
   ```powershell
   php artisan serve
   ```
   Akses melalui `http://127.0.0.1:8000` (tidak perlu menjalankan `npm run dev`).

### Pengujian Otomatis

```powershell
php artisan test --filter=TanganiMvpTest
```

---

## Akun Demo (Seeder)

Kata sandi untuk seluruh akun demo: `password`

- **Admin:** `admin@tangani.id`
- **Pelanggan:** `budi@tangani.id`, `siti@tangani.id`, `andi@tangani.id`
- **Teknisi:** `hendra.ac@tangani.id`, `riko.listrik@tangani.id`, `darma.ledeng@tangani.id`, `nadia.clean@tangani.id` *(teknisi baru tanpa ulasan)*

> Ganti seluruh kredensial demo dan pastikan `.env` tidak pernah di-commit ke repositori publik.
