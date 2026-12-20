# PRD — TANGANI
## Temukan Layanan, Dapatkan Solusi

**Versi Dokumen:** 1.1  
**Tanggal Pembaruan:** 20 Desember 2026  
**Status:** Siap untuk Desain Teknis & Pengembangan MVP  
**Jenis Aplikasi:** Web Application  
**Framework:** Laravel  
**Target Wilayah:** Kota Bengkulu

> **Catatan Revisi v1.1:**
> - Menyelaraskan hak akses pelaporan ulasan (kini terbuka bagi `customer` dan `technician`).
> - Menambahkan spesifikasi upload foto profil & gambar layanan (selaras dengan Supabase Storage), kontak WhatsApp, jam operasional, reset password, rate limiting, dan *disclaimer* UI.
> - Menetapkan definisi enum status untuk akun, profil teknisi, ulasan, dan laporan ulasan beserta aturan dampak moderasi terhadap rating rata-rata.
> - Menetapkan aturan kuantitatif *rule-based recommendation* (`FR-09`) dan logika perbandingan lintas tipe harga (`FR-08`).
> - Menyeragamkan skema penamaan entitas database ke konvensi Laravel (`snake_case` Bahasa Inggris) beserta kolom kunci, *constraint*, dan *audit trail* moderasi.
> - Merapikan urutan bab (`Technology Stack` & `Deployment Architecture` sebelum `Product Summary`) serta memperbaiki pemisah Markdown.

---

# 1. Product Overview

## 1.1 Nama Produk

**TANGANI — Temukan Layanan, Dapatkan Solusi**

## 1.2 Deskripsi Produk

TANGANI merupakan platform berbasis web yang dirancang untuk membantu masyarakat menemukan teknisi atau penyedia jasa lokal sesuai kebutuhan mereka di Kota Bengkulu.

Platform ini menyediakan informasi mengenai profil teknisi, kategori layanan, wilayah layanan, kisaran harga, jam operasional, rating, ulasan pelanggan, dan informasi kontak langsung.

Melalui TANGANI, pelanggan dapat mencari, menyaring, dan membandingkan teknisi secara visual berdasarkan kartu ringkas di hasil pencarian, lalu menghubungi teknisi secara langsung melalui informasi kontak yang tersedia (telepon atau WhatsApp).

Di sisi lain, TANGANI membantu teknisi atau penyedia jasa lokal mempromosikan layanan mereka secara digital sehingga dapat menjangkau lebih banyak calon pelanggan.

TANGANI berfokus pada pencarian, penemuan, dan rekomendasi penyedia jasa. Platform ini tidak menangani proses pemesanan, transaksi pembayaran, maupun pelaksanaan pekerjaan.

## 1.3 Latar Belakang

Masyarakat sering mengalami kesulitan ketika membutuhkan teknisi atau penyedia jasa lokal, seperti teknisi AC, tukang listrik, tukang ledeng, teknisi elektronik, dan penyedia jasa perbaikan lainnya.

Informasi mengenai penyedia jasa masih banyak diperoleh melalui rekomendasi orang lain, grup media sosial, atau pencarian yang belum terstruktur.

Kondisi tersebut dapat menyebabkan beberapa permasalahan:

- Pelanggan kesulitan menemukan teknisi sesuai kebutuhan.
- Informasi mengenai layanan dan harga tidak selalu tersedia secara jelas.
- Pelanggan kesulitan membandingkan beberapa teknisi.
- Informasi mengenai reputasi teknisi tersebar di berbagai tempat.
- Teknisi lokal memiliki keterbatasan dalam mempromosikan layanan mereka.

TANGANI dikembangkan sebagai platform terpusat untuk menyediakan informasi tersebut secara lebih terstruktur dan mempermudah proses pencarian teknisi lokal.

---

# 2. Problem Statement

TANGANI berusaha menjawab permasalahan berikut:

1. Bagaimana membantu masyarakat menemukan teknisi lokal sesuai kategori layanan dan wilayah yang mereka butuhkan?
2. Bagaimana menyediakan informasi profil, layanan, dan harga teknisi secara terstruktur?
3. Bagaimana membantu pelanggan membandingkan teknisi berdasarkan harga dan reputasi melalui tampilan informasi yang seragam?
4. Bagaimana membantu teknisi lokal mempromosikan layanan mereka secara digital?
5. Bagaimana menyediakan informasi reputasi teknisi melalui sistem rating dan ulasan yang dapat dimoderasi secara adil?

---

# 3. Product Goals

Tujuan utama pengembangan TANGANI adalah:

1. Mempermudah masyarakat dalam menemukan teknisi lokal.
2. Menyediakan informasi teknisi secara terpusat dan terstruktur.
3. Membantu pelanggan membandingkan teknisi berdasarkan kategori, lokasi, harga, dan reputasi.
4. Memberikan kesempatan kepada teknisi lokal untuk mempublikasikan profil dan layanan mereka secara mandiri.
5. Menyediakan sistem rating dan ulasan untuk membantu pelanggan memperoleh gambaran mengenai reputasi teknisi.
6. Menyediakan fitur administrasi untuk mengelola akun, kategori layanan, konten platform, dan moderasi ulasan.

## 3.1 Indikator Keberhasilan

Keberhasilan produk MVP dievaluasi melalui:

- Pengguna dapat menemukan teknisi berdasarkan kategori, subkategori, dan wilayah (kecamatan/kelurahan).
- Profil teknisi menampilkan informasi lengkap (layanan, harga, wilayah, kontak, foto jika diunggah, rating, dan ulasan) yang mudah dibandingkan secara visual.
- Teknisi dapat membuat dan mempublikasikan profil secara mandiri tanpa persetujuan admin.
- Pelanggan dapat memberikan, mengedit, dan menghapus ulasan miliknya sesuai ketentuan.
- Pengguna login (`customer` dan `technician`) dapat melaporkan ulasan yang melanggar aturan, dan admin dapat memoderasinya dengan *audit trail* yang jelas.
- Admin dapat mengelola akun pengguna, status profil teknisi, dan kategori layanan dengan menjaga integritas data.
- Halaman pencarian dan detail profil memenuhi target waktu respons pada `NFR-04`.

---

# 4. Target Users

## 4.1 Pelanggan

Masyarakat yang membutuhkan layanan teknisi atau penyedia jasa lokal di Kota Bengkulu.

Kebutuhan pelanggan:

- Menemukan teknisi sesuai jenis pekerjaan.
- Mencari teknisi berdasarkan wilayah layanan.
- Mengetahui informasi layanan, harga, dan jam operasional.
- Melihat rating dan ulasan teknisi.
- Membandingkan beberapa teknisi dari hasil pencarian.
- Menghubungi teknisi secara langsung (telepon/WhatsApp).

## 4.2 Teknisi atau Penyedia Jasa

Individu atau usaha lokal yang menyediakan jasa perbaikan, pemeliharaan, atau layanan teknis.

Kebutuhan teknisi:

- Membuat akun dan profil usaha beserta foto profil/logo.
- Mempublikasikan layanan, gambar layanan, informasi harga, dan wilayah layanan.
- Menjangkau calon pelanggan secara digital.
- Menerima rating dan ulasan dari pelanggan.
- Melaporkan ulasan yang terindikasi palsu atau melanggar aturan platform.

## 4.3 Admin

Pengelola platform yang bertanggung jawab terhadap pengelolaan sistem, konten, dan kualitas moderasi.

Kebutuhan admin:

- Mengelola akun pengguna dan status akun.
- Mengelola kategori dan subkategori layanan.
- Mengelola status profil penyedia jasa jika diperlukan.
- Menangani laporan ulasan dan memoderasi ulasan yang melanggar aturan.
- Menjaga kualitas, keteraturan, dan keadilan informasi platform.

---

# 5. Scope of Product

## 5.1 In-Scope Features

Fitur yang termasuk dalam ruang lingkup MVP TANGANI:

- Registrasi, login, logout, lupa/reset password, dan pembatasan akses berbasis role.
- Pengelolaan profil pelanggan (alamat opsional).
- Registrasi teknisi dan pengelolaan profil penyedia jasa (termasuk opsi simpan sebagai `draft` atau langsung `published`).
- Upload dan pengelolaan foto profil teknisi serta gambar layanan melalui Supabase Storage.
- Pengelolaan layanan, satuan harga, dan informasi harga.
- Pengelolaan kategori dan subkategori layanan.
- Pengelolaan wilayah layanan teknisi (multi-kelurahan).
- Pencarian teknisi, filter, dan pengurutan hasil pencarian.
- Perbandingan teknisi secara visual melalui kartu ringkas pada daftar hasil pencarian.
- Rekomendasi teknisi berbasis aturan (*rule-based recommendation*).
- Detail profil teknisi beserta informasi kontak langsung (telepon & tautan WhatsApp) dan *disclaimer* platform.
- Rating dan ulasan pelanggan (tambah, edit, dan hapus ulasan milik sendiri).
- Pelaporan ulasan oleh pengguna yang login (`customer` dan `technician`).
- Moderasi ulasan oleh admin dengan catatan dan riwayat moderasi.
- Pengelolaan akun, status profil, dan konten oleh admin.
- Halaman statis Ketentuan Layanan, Kebijakan Privasi, dan *disclaimer* platform.
- Perlindungan keamanan dasar (*rate limiting* login/registrasi/ulasan/laporan).

## 5.2 Out-of-Scope Features

Fitur berikut tidak termasuk dalam pengembangan MVP:

- Pemesanan jasa melalui platform.
- Pembuatan permintaan pekerjaan (*job request*) oleh pelanggan.
- Sistem pencocokan otomatis teknisi terhadap permintaan pekerjaan.
- Pengajuan penawaran harga (*bidding/quotation*) oleh teknisi.
- Pengelolaan status pekerjaan.
- Pembayaran online atau sistem escrow/rekening bersama.
- Chat real-time internal.
- Pelacakan teknisi secara langsung.
- Integrasi kalender dan jadwal pekerjaan.
- Halaman perbandingan teknisi khusus *side-by-side* dalam tabel terpisah.
- Sistem verifikasi identitas/profesional teknisi secara manual maupun otomatis.
- Sistem verifikasi transaksi untuk memastikan ulasan berasal dari pekerjaan yang benar-benar selesai.
- Sistem rekomendasi berbasis Machine Learning.
- Integrasi peta interaktif (Google Maps/Leaflet) yang kompleks.
- Penentuan jarak teknisi menggunakan GPS secara otomatis sebagai fitur utama.

---

# 6. User Roles and Permissions

Satu akun pengguna memiliki tepat satu role utama (`customer`, `technician`, atau `admin`) dengan email unik. Akun `admin` pertama dibuat melalui *database seeder* (tidak tersedia registrasi publik untuk role `admin`).

## 6.1 Guest

Pengunjung yang belum login.

Hak akses:

- Melihat halaman utama, kategori layanan, Ketentuan Layanan, dan Kebijakan Privasi.
- Mencari teknisi, menggunakan filter, dan mengurutkan hasil pencarian.
- Melihat rekomendasi teknisi dan detail profil teknisi (termasuk layanan, harga, gambar, rating, ulasan berstatus `visible`, dan kontak).
- Melakukan registrasi (pelanggan/teknisi), login, dan reset password.

Guest tidak dapat:

- Menulis, mengedit, atau menghapus ulasan.
- Melaporkan ulasan.
- Mengelola profil pelanggan, profil teknisi, maupun konten platform.

## 6.2 Customer

Pengguna yang memiliki akun pelanggan dengan status `active`.

Hak akses:

- Seluruh akses Guest.
- Mengelola profil akun sendiri.
- Memberikan rating dan ulasan terhadap teknisi (1 ulasan per teknisi).
- Mengedit dan menghapus ulasan miliknya sendiri.
- Melaporkan ulasan yang dianggap melanggar aturan.

Customer tidak dapat:

- Mengelola profil teknisi atau layanan.
- Mengubah atau menghapus ulasan milik pengguna lain.
- Mengelola kategori layanan atau melakukan moderasi ulasan.

## 6.3 Technician

Pengguna yang memiliki akun teknisi berstatus `active` dan profil penyedia jasa.

Hak akses:

- Seluruh akses Guest.
- Mengelola profil penyedia jasa miliknya (termasuk foto profil, kontak, jam operasional, dan status `draft`/`published`).
- Menambahkan, mengedit, mengaktifkan/menonaktifkan, dan menghapus layanan beserta gambar layanan miliknya.
- Mengatur informasi harga dan wilayah layanan miliknya.
- Melihat rating dan ulasan yang diterima serta status moderasi yang berkaitan dengan konten miliknya.
- Melaporkan ulasan yang dianggap melanggar aturan (misalnya spam, ujaran kebencian, atau konten tidak relevan), khususnya pada profilnya sendiri.

Technician tidak dapat:

- Memberikan rating atau ulasan kepada teknisi lain (peran dibatasi hanya untuk `customer`).
- Mengubah atau menghapus ulasan pelanggan secara langsung.
- Mengubah status profil yang telah ditetapkan `suspended` oleh admin.
- Mengelola akun pengguna lain atau kategori layanan platform.

## 6.4 Admin

Pengelola platform dengan akun berstatus `active`.

Hak akses:

- Mengakses halaman administrasi.
- Mengelola daftar akun pengguna dan mengubah status akun (`active` ↔ `suspended`).
- Mengelola kategori dan subkategori layanan.
- Mengelola konten dan profil penyedia jasa jika diperlukan (termasuk menetapkan/mencabut status `suspended`).
- Melihat seluruh ulasan dan laporan ulasan.
- Memproses laporan ulasan dan memoderasi ulasan (`visible` ↔ `hidden`) dengan catatan moderasi.

Batasan kebijakan admin:

- Admin **tidak diperbolehkan** menyembunyikan ulasan hanya karena rating rendah atau komentar negatif. Tindakan moderasi wajib berdasarkan pelanggaran aturan platform dan disertai catatan moderasi yang jelas.

---

# 7. Functional Requirements

## FR-01 — Registrasi, Login, Reset Password, dan Keamanan Akun

Sistem harus menyediakan fitur autentikasi pengguna menggunakan Laravel Authentication.

Ketentuan:

- Registrasi meminta nama, email, password, dan nomor telepon (serta data profil usaha untuk registrasi teknisi).
- Email harus unik pada sistem.
- Password disimpan menggunakan *hashing* standar Laravel (`bcrypt`/`argon2`).
- Pengguna dapat login, logout, dan meminta tautan lupa/reset password melalui email.
- Verifikasi email bersifat opsional pada MVP, namun direkomendasikan diaktifkan apabila layanan SMTP produksi sudah tersedia.
- Role utama yang tersedia: `customer`, `technician`, `admin`.
- Status akun yang tersedia: `active`, `suspended`.
- Pengguna dengan status `suspended` tidak dapat login atau mengakses fitur terautentikasi.
- Sistem menerapkan *rate limiting* pada endpoint login, registrasi, reset password, pengiriman ulasan, dan pelaporan ulasan untuk mengurangi spam.
- Sistem membedakan hak akses berdasarkan role dan kepemilikan data.

## FR-02 — Profil Pelanggan

Sistem harus menyediakan fitur pengelolaan profil pelanggan.

Informasi profil:

- Nama lengkap.
- Email (unik).
- Nomor telepon.
- Alamat (opsional).

Ketentuan:

- Pelanggan tidak diwajibkan menyimpan alamat rumah atau lokasi tetap pada profil.
- Lokasi pencarian dapat dipilih secara terpisah ketika menggunakan fitur pencarian teknisi.

## FR-03 — Registrasi dan Profil Teknisi

Sistem harus menyediakan registrasi teknisi yang memungkinkan pengguna membuat akun sekaligus melengkapi profil penyedia jasa.

Informasi profil teknisi:

- Nama usaha atau nama teknisi (wajib).
- *Slug* URL unik (dibentuk otomatis dari nama usaha + penanda unik jika duplikat).
- Deskripsi profil (wajib untuk `published`).
- Foto profil atau logo usaha (opsional, lihat `FR-16`).
- Alamat usaha (wajib untuk `published`).
- Kelurahan lokasi usaha (wajib untuk `published`).
- `latitude` dan `longitude` (opsional/`nullable`, disiapkan untuk pengembangan masa depan).
- Nomor telepon kontak (wajib untuk `published`).
- Nomor WhatsApp (opsional; jika diisi ditampilkan sebagai tombol `wa.me/<nomor>` dalam format internasional `62...`).
- Jam operasional dalam bentuk teks terstruktur atau ringkas, mis. `Senin–Sabtu, 08:00–17:00` (opsional).
- Daftar layanan, informasi harga, dan wilayah layanan.

Ketentuan status profil:

- `draft`: profil belum lengkap atau sengaja belum dipublikasikan oleh teknisi. Tidak tampil di pencarian publik.
- `published`: profil dapat langsung dipublikasikan oleh teknisi **tanpa persetujuan admin** setelah seluruh informasi wajib dilengkapi (minimal 1 layanan tersedia dan 1 wilayah layanan disarankan sebelum publikasi).
- `suspended`: profil dinonaktifkan oleh admin karena pelanggaran aturan. Tidak tampil di pencarian publik dan tidak dapat diubah sendiri oleh teknisi.

Catatan: sistem tidak menjamin seluruh teknisi telah diverifikasi secara profesional.

## FR-04 — Pengelolaan Kategori dan Subkategori Layanan

Sistem harus menyediakan struktur kategori dan subkategori layanan menggunakan relasi *self-referencing* (`parent_id`).

Contoh:

- Elektronik
  - Servis AC
  - Servis Kulkas
  - Servis Mesin Cuci
- Bangunan
  - Tukang Listrik
  - Tukang Ledeng
  - Tukang Bangunan

Ketentuan:

- Kategori induk memiliki `parent_id = NULL`; subkategori mengacu ke `id` kategori induk.
- Setiap kategori/subkategori memiliki `slug` unik dan status aktif (`is_active`).
- Kedalaman struktur pada MVP dibatasi **maksimal 2 level** (kategori induk dan subkategori).
- Kategori yang dinonaktifkan tidak muncul sebagai pilihan baru bagi teknisi maupun pada filter publik.
- Admin dapat menambahkan, mengedit, mengaktifkan/menonaktifkan, dan menghapus kategori.
- **Aturan integritas penghapusan:** kategori tidak dapat dihapus (`RESTRICT`) apabila masih memiliki subkategori atau masih digunakan oleh layanan teknisi; dalam kondisi tersebut admin diarahkan untuk menonaktifkan kategori (`is_active = false`).

## FR-05 — Pengelolaan Layanan Teknisi

Sistem harus menyediakan fitur pengelolaan layanan yang ditawarkan teknisi.

Informasi layanan:

- Nama layanan (wajib).
- Kategori atau subkategori layanan (wajib, mengacu ke kategori aktif).
- Deskripsi layanan (opsional).
- Tipe harga (`price_type`, wajib):
  1. `fixed` (Harga Tetap): wajib `price_min`; `price_max` bernilai `NULL`.
  2. `range` (Rentang Harga): wajib `price_min` dan `price_max` dengan validasi `price_max >= price_min`.
  3. `starting_from` (Mulai Dari): wajib `price_min`; `price_max` bernilai `NULL`.
- Satuan harga (`price_unit`, wajib): pilihan terstandar seperti `per kunjungan`, `per unit`, `per jam`, `per titik`, `per paket`, atau `lainnya`.
- Status ketersediaan (`is_available`, default `true`).
- Gambar layanan (opsional, maksimal 3 gambar per layanan, lihat `FR-16`).

Ketentuan:

- Nilai harga harus berupa bilangan bulat non-negatif dalam Rupiah (`price_min >= 0`).
- Teknisi dapat menambahkan, mengedit, mengaktifkan/menonaktifkan, dan menghapus layanan miliknya.
- Layanan yang `is_available = false` tidak ditampilkan sebagai layanan tersedia di profil publik dan tidak diikutsertakan dalam perhitungan filter/rekomendasi harga.

## FR-06 — Pengelolaan Wilayah Layanan

Sistem harus menyediakan fitur pengelolaan wilayah yang dapat dilayani teknisi.

Ketentuan:

- Lokasi usaha teknisi dan wilayah layanan adalah dua data yang terpisah.
- Teknisi dapat memilih satu atau lebih kelurahan di Kota Bengkulu sebagai wilayah layanan.
- Data kecamatan dan kelurahan disimpan terstruktur dan di-*seed* dari daftar wilayah resmi Kota Bengkulu.
- Wilayah layanan digunakan sebagai dasar pencarian, filter, dan rekomendasi teknisi.

## FR-07 — Pencarian Teknisi

Sistem harus menyediakan fitur pencarian teknisi dengan *pagination*.

Kriteria pencarian:

- Kata kunci (nama teknisi/usaha, nama layanan, atau deskripsi layanan).
- Kategori layanan dan/atau subkategori layanan.
- Kecamatan atau kelurahan (berdasarkan wilayah layanan teknisi).

Ketentuan:

- Hanya menampilkan profil teknisi berstatus `published` yang pemilik akunnya berstatus `active`.
- Profil berstatus `draft` atau `suspended` (atau akun pemilik `suspended`) tidak pernah ditampilkan di hasil pencarian publik.
- Kartu hasil pencarian menampilkan informasi ringkas yang seragam agar mudah dibandingkan secara visual: foto profil, nama usaha, kategori utama, wilayah layanan ringkas, rentang/harga mulai terendah yang tersedia, rating rata-rata & jumlah ulasan (atau label *"Belum ada ulasan"*), dan tautan detail profil.

## FR-08 — Filter dan Pengurutan

Sistem harus menyediakan filter dan pengurutan hasil pencarian.

Filter:

- Kategori layanan dan subkategori layanan.
- Wilayah layanan (kecamatan/kelurahan).
- Rentang harga (`min_price`, `max_price`).
- Rating minimum (mis. ≥ 3.0, ≥ 4.0, ≥ 4.5).

**Aturan pencocokan lintas tipe harga pada filter rentang harga:**

Setiap layanan tersedia memiliki nilai efektif `(eff_min, eff_max)`:
- `fixed`: `eff_min = price_min`, `eff_max = price_min`
- `range`: `eff_min = price_min`, `eff_max = price_max`
- `starting_from`: `eff_min = price_min`, `eff_max = NULL` (tidak terbatas ke atas)

Sebuah layanan cocok dengan filter `[F_min, F_max]` apabila:
- Jika `F_max` diisi: `eff_min <= F_max`
- Jika `F_min` diisi: `eff_max IS NULL` atau `eff_max >= F_min`

Teknisi lolos filter harga apabila memiliki minimal 1 layanan tersedia (dan sesuai filter kategori jika aktif) yang cocok dengan kriteria tersebut. Satuan harga selalu ditampilkan jelas di kartu agar pengguna memahami konteks perbandingan harga.

Pengurutan:

- Relevansi pencarian (default saat ada kata kunci/filter aktif).
- Rating tertinggi (teknisi tanpa ulasan ditempatkan setelah teknisi berulasan dengan rating positif, namun **tidak dihapus** dari hasil).
- Harga terendah (berdasarkan `MIN(price_min)` dari layanan tersedia yang cocok).
- Harga tertinggi (berdasarkan `MAX(COALESCE(price_max, price_min))` dari layanan tersedia yang cocok).

## FR-09 — Rekomendasi Teknisi (*Rule-Based*)

Sistem harus menyediakan rekomendasi teknisi berbasis aturan tanpa Machine Learning.

**Lokasi tampilan:**
1. Bagian *"Rekomendasi untuk Anda"* pada halaman hasil pencarian (ketika pengguna memilih minimal kategori atau wilayah).
2. Bagian *"Teknisi Serupa"* pada halaman detail profil teknisi (berdasarkan kategori/wilayah teknisi yang sedang dilihat, mengecualikan teknisi tersebut).

**Kriteria & bobot skor relevansi (total 100 poin):**

| Faktor | Bobot Maks. | Aturan Perhitungan |
|---|---|---|
| Kesesuaian subkategori | 30 | 30 jika memiliki layanan tersedia di subkategori yang dicari (atau 0 jika tidak cocok/tidak dipilih). |
| Kesesuaian kategori | 20 | 20 jika memiliki layanan tersedia di kategori induk yang dicari (subkategori yang cocok otomatis memenuhi kategori induk). |
| Kesesuaian wilayah | 25 | 25 jika kelurahan target ada di wilayah layanan; 15 jika kecamatan sama; 0 jika tidak sesuai/tidak dipilih. |
| Kesesuaian harga | 10 | 10 jika lolos filter rentang harga pengguna (atau berada ≤ median `price_min` kategori jika filter harga kosong); 5 jika di atas median hingga 1,5× median; 0 selainnya. |
| Reputasi rating | 10 | Jika memiliki ulasan: `(rating_avg / 5) * 10`. Jika **belum memiliki ulasan** (`rating_count = 0`): diberi **skor netral 6.0** (setara rating 3.0) agar teknisi baru tidak otomatis terpinggirkan. |
| Jumlah ulasan | 5 | `MIN(rating_count / 10, 1) * 5` (maksimal 5 poin saat ≥ 10 ulasan `visible`). |

**Ketentuan tambahan:**

- Hanya memperhitungkan profil `published` dengan akun pemilik `active`.
- Menampilkan hingga **5 teknisi** dengan skor tertinggi; jika kandidat yang relevan (kecocokan kategori atau wilayah > 0) kurang dari 5, tampilkan jumlah yang tersedia tanpa memaksakan hasil tidak relevan.
- *Tie-breaker* deterministik jika skor sama: `rating_avg` (atau 3.0 netral jika 0 ulasan) → `rating_count` tertinggi → profil paling baru diperbarui (`updated_at DESC`).

## FR-10 — Detail Profil Teknisi

Sistem harus menyediakan halaman detail profil teknisi (menggunakan `slug`).

Informasi yang ditampilkan:

- Foto profil/logo, nama teknisi/usaha, dan status publikasi (hanya profil `published` tampil untuk publik; pemilik dan admin tetap dapat melihat pratinjau `draft`/`suspended` dengan label status jelas).
- Deskripsi profil, alamat usaha, dan kelurahan lokasi usaha.
- Daftar wilayah layanan (dikelompokkan per kecamatan).
- Jam operasional (jika diisi).
- Daftar layanan yang tersedia beserta tipe/nominal/satuan harga dan galeri gambar layanan (jika ada).
- Rating rata-rata dan jumlah ulasan (dihitung hanya dari ulasan berstatus `visible`).
- Daftar ulasan pelanggan berstatus `visible` (dengan pagination & tombol *"Laporkan"* untuk pengguna login).
- Informasi kontak (nomor telepon dan tombol tautan WhatsApp bila tersedia).
- Teks *disclaimer* ringkas (`FR-17`).
- Bagian *"Teknisi Serupa"* (maksimal 5, mengikuti aturan `FR-09`).

## FR-11 — Rating dan Ulasan

Sistem harus menyediakan fitur rating dan ulasan pelanggan terhadap teknisi.

Ketentuan:

- Pengguna harus login, berstatus `active`, dan memiliki role `customer`.
- Ulasan hanya dapat diberikan kepada profil teknisi berstatus `published`.
- Rating berupa bilangan bulat 1–5; rating dan komentar wajib diisi.
- Satu akun pelanggan hanya dapat memiliki **satu ulasan** untuk satu teknisi (ditegakkan dengan *unique constraint* pada database).
- Pelanggan dapat **mengedit** dan **menghapus** ulasan miliknya sendiri, namun tidak dapat mengubah/menghapus ulasan milik orang lain.
- Status ulasan terdiri dari: `visible` (tampil publik) dan `hidden` (disembunyikan oleh moderasi admin).
- **Perhitungan reputasi:** `rating_avg` dan `rating_count` pada profil teknisi **hanya menghitung ulasan berstatus `visible`**. Nilai ini diperbarui setiap kali ulasan ditambahkan, diedit, dihapus, atau diubah status moderasinya.
- Form ulasan wajib menyertakan catatan singkat bahwa ulasan bukan bukti transaksi terverifikasi dan harus sesuai ketentuan platform.

## FR-12 — Pelaporan Ulasan

Sistem harus menyediakan fitur pelaporan ulasan yang dianggap melanggar aturan.

Ketentuan:

- Seluruh pengguna terautentikasi dengan status `active` (`customer` dan `technician`) dapat melaporkan ulasan berstatus `visible`.
- Pelapor wajib memilih kategori alasan (mis. *spam/promosi*, *ujaran kebencian/kata kasar*, *fitnah/konten tidak relevan*, *dugaan ulasan palsu*, *data pribadi*, atau *lainnya*) dan dapat/wajib menambahkan penjelasan singkat.
- **Anti-duplikasi:** satu pengguna tidak dapat membuat laporan baru untuk ulasan yang sama apabila laporan sebelumnya dari pengguna tersebut masih berstatus `pending`.
- Status laporan: `pending`, `reviewed`, `resolved`, `rejected`.
- Pelaporan tidak otomatis menyembunyikan atau menghapus ulasan.
- Admin menyimpan `reviewed_by`, `reviewed_at`, dan `admin_note` saat memproses laporan.

## FR-13 — Moderasi Ulasan

Sistem harus menyediakan fitur moderasi ulasan oleh admin.

Ketentuan:

- Admin dapat melihat daftar ulasan beserta filter status (`visible`, `hidden`) dan laporan ulasan terkait.
- Admin dapat mengubah status ulasan dari `visible` menjadi `hidden` (menyembunyikan) atau memulihkannya (`hidden` → `visible`).
- Setiap tindakan moderasi wajib menyertakan `moderation_note` dan mencatat `moderated_by` serta `moderated_at`.
- Menyembunyikan atau memulihkan ulasan wajib memicu pembaruan otomatis `rating_avg` dan `rating_count` profil teknisi terkait.
- Admin tidak boleh menyembunyikan ulasan hanya karena rating rendah atau komentar negatif yang masih wajar.
- Teknisi dapat melihat pemberitahuan ringkas/status moderasi untuk ulasan pada profil miliknya (tanpa menampilkan identitas pelapor lain bila perlu menjaga privasi).

## FR-14 — Pengelolaan Akun oleh Admin

Sistem harus menyediakan fitur pengelolaan akun pengguna.

Ketentuan:

- Admin dapat melihat daftar akun beserta pencarian/filter berdasarkan role dan status akun.
- Status akun yang tersedia: `active`, `suspended`.
- Admin dapat menonaktifkan (`suspended`) atau mengaktifkan kembali (`active`) akun pengguna lain (admin tidak dapat menonaktifkan akunnya sendiri).
- Akun berstatus `suspended` langsung dibatasi aksesnya; jika akun tersebut adalah `technician`, profil penyedia jasanya otomatis tidak tampil di pencarian publik.

## FR-15 — Pengelolaan Konten oleh Admin

Sistem harus menyediakan halaman administrasi untuk mengelola:

- Kategori dan subkategori layanan (`FR-04`).
- Profil teknisi dan status publikasi/suspensi (`FR-03`).
- Layanan teknisi (melihat & menonaktifkan layanan yang melanggar aturan).
- Ulasan dan laporan ulasan (`FR-12`, `FR-13`).

## FR-16 — Pengelolaan Media dan Gambar

Sistem harus mendukung upload dan pengelolaan gambar melalui **Supabase Storage**.

Ketentuan:

- Cakupan gambar MVP:
  - Foto profil/logo teknisi: maksimal **1 file** per profil.
  - Gambar layanan: maksimal **3 file** per layanan.
- Format yang diizinkan: `JPG/JPEG`, `PNG`, dan `WebP`.
- Ukuran maksimal per file: **2 MB**.
- Validasi dilakukan di server berdasarkan MIME type dan ekstensi file (bukan hanya atribut HTML).
- Nama file disimpan secara unik/acak (UUID) di bucket Storage; database hanya menyimpan *path*/URL objek, bukan data biner.
- Saat gambar diganti atau layanan dihapus, file lama di Supabase Storage dihapus agar tidak menimbulkan file yatim (*orphan files*).

## FR-17 — Disclaimer dan Halaman Informasi Legal

Sistem harus menampilkan halaman **Ketentuan Layanan** dan **Kebijakan Privasi** sederhana serta teks *disclaimer* ringkas pada footer, halaman detail profil teknisi, dan form ulasan yang menjelaskan bahwa:

- Profil dan informasi teknisi dipublikasikan secara mandiri tanpa verifikasi profesional dari TANGANI.
- Harga yang ditampilkan merupakan estimasi awal dan harga akhir bergantung pada kesepakatan di luar platform.
- Ulasan diberikan oleh pengguna dan tidak diverifikasi terhadap transaksi atau penyelesaian pekerjaan.
- Komunikasi, negosiasi, pembayaran, dan pelaksanaan pekerjaan sepenuhnya dilakukan di luar platform.

---

# 8. Business Rules

- **BR-01 — Role Pengguna:** Setiap akun memiliki tepat satu role (`customer`, `technician`, atau `admin`) dan email unik. Registrasi publik hanya untuk `customer` dan `technician`.
- **BR-02 — Profil Teknisi:** Satu akun `technician` hanya dapat memiliki satu profil penyedia jasa. Profil dapat dipublikasikan secara mandiri setelah data wajib dilengkapi tanpa persetujuan admin.
- **BR-03 — Status Profil:** `draft` (belum dipublikasikan), `published` (tampil publik jika akun pemilik `active`), `suspended` (dinonaktifkan admin).
- **BR-04 — Status Akun:** `active` (akses normal) dan `suspended` (akses diblokir; bila teknisi, profil disembunyikan dari publik).
- **BR-05 — Alamat Pelanggan:** Alamat pelanggan bersifat opsional dan tidak mengikat lokasi pencarian.
- **BR-06 — Lokasi Teknisi:** Lokasi usaha teknisi (1 kelurahan) dan wilayah layanan (banyak kelurahan) disimpan sebagai informasi terpisah.
- **BR-07 — Harga Layanan:** Mendukung tipe `fixed`, `range`, dan `starting_from` dengan satuan harga terstandar. Harga merupakan estimasi dari teknisi, bukan jaminan harga akhir.
- **BR-08 — Rating dan Ulasan:** Rating 1–5; satu akun `customer` hanya dapat memiliki satu ulasan per teknisi; pemilik dapat mengedit/menghapus ulasannya sendiri. Hanya ulasan `visible` yang dihitung ke dalam rata-rata rating dan jumlah ulasan.
- **BR-09 — Pelaporan & Moderasi:** Pengguna login aktif (`customer`/`technician`) dapat melaporkan ulasan (tanpa duplikasi laporan `pending` untuk ulasan yang sama). Ulasan negatif tidak otomatis melanggar aturan; penyembunyian ulasan wajib menyertakan alasan dan catatan moderasi.
- **BR-10 — Rekomendasi:** Menggunakan aturan bobot `FR-09`. Teknisi tanpa ulasan mendapat skor rating netral sehingga tetap berpeluang direkomendasikan.
- **BR-11 — Media Gambar:** Gambar disimpan di Supabase Storage dengan batas format JPG/PNG/WebP dan ukuran maks. 2 MB per file.
- **BR-12 — Kontak di Luar Platform:** TANGANI tidak bertanggung jawab atas komunikasi, negosiasi harga, pembayaran, maupun kualitas pelaksanaan pekerjaan di luar platform.

---

# 9. Non-Functional Requirements

## NFR-01 — Usability

Antarmuka harus bersih, mudah dipahami oleh masyarakat umum, dan menyajikan informasi layanan, harga, wilayah, serta rating secara konsisten pada kartu pencarian dan halaman detail.

## NFR-02 — Responsive Design

Aplikasi harus responsif dan dapat digunakan dengan nyaman pada desktop, laptop, tablet, dan smartphone.

## NFR-03 — Security

- Password di-*hash* dengan standar Laravel.
- Proteksi CSRF, XSS (*escaping* Blade), dan SQL Injection (Eloquent/Query Builder terparameterisasi).
- Validasi input sisi server menggunakan Form Request Laravel.
- Otorisasi role dan kepemilikan data menggunakan Middleware serta Policy/Gate Laravel.
- *Rate limiting* pada autentikasi, pembuatan ulasan, dan pelaporan ulasan.
- Validasi upload gambar sisi server berdasarkan MIME type dan ukuran.
- Kredensial database, `APP_KEY`, dan kunci Supabase Storage hanya disimpan di environment variables (`.env`), tidak di-*commit* ke repositori.

## NFR-04 — Performance

- Waktu respons halaman pencarian dan detail profil ditargetkan **≤ 2 detik (p95)** pada dataset awal hingga 1.000 profil teknisi dan 10.000 ulasan.
- Menggunakan *eager loading*, *pagination*, dan *database indexing* pada kolom pencarian/filter utama (`slug`, `status`, `category_id`, `village_id`, `price_min`, `rating_avg`).
- Menggunakan kolom *cache* `rating_avg` dan `rating_count` pada tabel penyedia jasa agar pengurutan tidak melakukan agregasi berat di setiap permintaan.

## NFR-05 — Maintainability

Kode mengikuti konvensi Laravel dengan pemisahan tanggung jawab yang jelas antara Model, Controller, Form Request, Policy, Service (mis. untuk rekomendasi & storage), Middleware, View (Blade), dan Migration/Seeder.

## NFR-06 — Data Integrity

Menggunakan *primary key*, *foreign key*, *unique constraint*, *check constraint* (mis. rating 1–5 dan harga non-negatif), *database transaction* saat perubahan berantai (mis. moderasi ulasan + rekalkulasi rating), serta aturan `RESTRICT` untuk penghapusan kategori yang masih digunakan.

## NFR-07 — Reliability

Mencegah kehilangan data akibat operasi tidak valid melalui validasi ketat dan konfirmasi pada aksi destruktif (hapus layanan, hapus ulasan, nonaktifkan akun/kategori).

---

# 10. Main User Flows

## 10.1 Customer Search Flow

1. Pengguna membuka halaman utama TANGANI.
2. Pengguna memilih kategori/subkategori, memasukkan kata kunci, dan/atau memilih wilayah pencarian.
3. Sistem menampilkan daftar hasil pencarian (dan panel *"Rekomendasi untuk Anda"* bila kategori/wilayah dipilih).
4. Pengguna menyesuaikan filter rentang harga, rating, atau pengurutan.
5. Pengguna membandingkan beberapa kartu teknisi secara visual.
6. Pengguna membuka halaman detail profil teknisi.
7. Pengguna meninjau layanan, gambar, harga, wilayah, jam operasional, ulasan, dan *disclaimer*.
8. Pengguna menghubungi teknisi langsung melalui telepon atau tombol WhatsApp.

## 10.2 Technician Registration & Publish Flow

1. Pengguna membuka halaman registrasi teknisi.
2. Pengguna mengisi data akun (nama, email, password, nomor telepon).
3. Pengguna melengkapi profil usaha (nama, deskripsi, alamat, kelurahan lokasi usaha, kontak/WhatsApp, jam operasional opsional, foto profil opsional).
4. Pengguna memilih kategori layanan, menambahkan layanan beserta harga/satuan (dan gambar opsional), serta memilih wilayah layanan.
5. Sistem memvalidasi input dan menyimpan media ke Supabase Storage.
6. Teknisi memilih **Simpan sebagai Draft** (status `draft`) atau **Publikasikan Profil** (status `published`) tanpa menunggu persetujuan admin.
7. Profil berstatus `published` langsung muncul pada pencarian TANGANI.

## 10.3 Customer Review Flow

1. Pelanggan login dengan akun berstatus `active`.
2. Pelanggan membuka halaman detail profil teknisi berstatus `published`.
3. Pelanggan mengisi form ulasan (rating 1–5 dan komentar) lalu mengirimkan.
4. Sistem memvalidasi role, rate limit, dan aturan 1 ulasan per teknisi.
5. Sistem menyimpan ulasan dengan status `visible` dan memperbarui `rating_avg` serta `rating_count` teknisi dalam satu transaksi database.
6. Ulasan tampil pada profil teknisi. Di lain waktu, pelanggan dapat mengedit atau menghapus ulasannya sendiri dan sistem kembali memperbarui rating rata-rata.

## 10.4 Review Report & Moderation Flow

1. Pengguna login berstatus `active` (`customer` atau `technician`) membuka ulasan berstatus `visible`.
2. Pengguna memilih *"Laporkan Ulasan"*, memilih alasan, dan mengisi keterangan.
3. Sistem memvalidasi tidak ada laporan `pending` duplikat dari pengguna yang sama untuk ulasan tersebut, lalu menyimpan laporan berstatus `pending`.
4. Admin meninjau laporan di halaman administrasi.
5. Admin memeriksa apakah ulasan melanggar aturan (bukan sekadar ulasan negatif).
6. Admin memperbarui status laporan (`reviewed`, `resolved`, atau `rejected`) disertai `admin_note`.
7. Bila melanggar aturan, admin mengubah status ulasan menjadi `hidden` beserta `moderation_note`; sistem otomatis menghitung ulang `rating_avg` dan `rating_count` teknisi terkait.

---

# 11. Main Pages

## Public Pages

- Landing Page
- Halaman Kategori & Subkategori Layanan
- Halaman Pencarian & Hasil Rekomendasi Teknisi
- Halaman Detail Profil Teknisi
- Halaman Login
- Halaman Lupa / Reset Password
- Halaman Registrasi Pelanggan
- Halaman Registrasi Teknisi
- Halaman Ketentuan Layanan & Kebijakan Privasi

## Customer Pages

- Dashboard / Akun Pelanggan
- Edit Profil
- Ulasan Saya (daftar, edit, hapus)
- Form Rating & Ulasan (pada detail teknisi)
- Form Pelaporan Ulasan

## Technician Pages

- Dashboard Teknisi (ringkasan profil, layanan, rating, dan status moderasi)
- Edit Profil Usaha & Foto Profil
- Pengelolaan Layanan, Harga & Gambar Layanan
- Pengelolaan Wilayah Layanan
- Daftar Ulasan yang Diterima & Form Pelaporan Ulasan

## Admin Pages

- Dashboard Admin
- Pengelolaan Pengguna (termasuk ubah status akun)
- Pengelolaan Teknisi (termasuk status profil `published`/`suspended`)
- Pengelolaan Kategori & Subkategori Layanan
- Pengelolaan Ulasan & Riwayat Moderasi
- Pengelolaan Laporan Ulasan

---

# 12. Database Entities & Schema Overview

Penamaan tabel dan kolom diseragamkan mengikuti konvensi Laravel (`snake_case` Bahasa Inggris) agar selaras dengan model Eloquent dan tabel autentikasi bawaan Laravel (`users`).

| Tabel (Padanan) | Kolom Kunci & Tipe Ringkas | Constraint / Catatan |
|---|---|---|
| `users` (Akun) | `id`, `name`, `email`, `password`, `phone`, `address` (nullable), `role` (`customer`/`technician`/`admin`), `status` (`active`/`suspended`), `email_verified_at` (nullable), `timestamps` | `email` UNIQUE; terpisah dari skema `auth.users` bawaan Supabase |
| `districts` (Kecamatan) | `id`, `name`, `slug` | `name`, `slug` UNIQUE; di-*seed* sesuai wilayah Kota Bengkulu |
| `villages` (Kelurahan) | `id`, `district_id` FK, `name`, `slug` | UNIQUE (`district_id`, `name`) |
| `providers` (Penyedia Jasa) | `id`, `user_id` FK, `business_name`, `slug`, `description`, `photo_path` (nullable), `business_address`, `village_id` FK, `latitude` (nullable), `longitude` (nullable), `contact_phone`, `whatsapp_number` (nullable), `operating_hours` (nullable), `status` (`draft`/`published`/`suspended`), `rating_avg` (DECIMAL 3,2 default 0), `rating_count` (INT default 0), `timestamps` | `user_id` UNIQUE (1 akun teknisi = 1 profil); `slug` UNIQUE; index pada `(status, rating_avg)` |
| `categories` (Jenis Layanan) | `id`, `parent_id` FK nullable (ke `categories.id`), `name`, `slug`, `description` (nullable), `is_active` (BOOL default true), `timestamps` | `slug` UNIQUE; maks. 2 level; `ON DELETE RESTRICT` |
| `provider_services` (Layanan Penyedia) | `id`, `provider_id` FK, `category_id` FK, `name`, `description` (nullable), `price_type` (`fixed`/`range`/`starting_from`), `price_min` (BIGINT), `price_max` (BIGINT nullable), `price_unit`, `is_available` (BOOL default true), `timestamps` | CHECK `price_min >= 0`; CHECK `price_max IS NULL OR price_max >= price_min`; `category_id` `ON DELETE RESTRICT` |
| `service_images` (Gambar Layanan) | `id`, `provider_service_id` FK, `image_path`, `sort_order` (INT default 0), `timestamps` | Maks. 3 baris per layanan (divalidasi di aplikasi) |
| `provider_service_areas` (Area Layanan) | `id`, `provider_id` FK, `village_id` FK | UNIQUE (`provider_id`, `village_id`); index pada `village_id` |
| `reviews` (Ulasan) | `id`, `provider_id` FK, `user_id` FK, `rating` (TINYINT/SMALLINT), `comment` (TEXT), `status` (`visible`/`hidden` default `visible`), `moderation_note` (nullable), `moderated_by` FK nullable (ke `users.id`), `moderated_at` (nullable), `timestamps` | UNIQUE (`provider_id`, `user_id`); CHECK `rating BETWEEN 1 AND 5` |
| `review_reports` (Laporan Ulasan) | `id`, `review_id` FK, `reporter_id` FK (ke `users.id`), `reason_category`, `reason_detail` (TEXT nullable), `status` (`pending`/`reviewed`/`resolved`/`rejected`), `admin_note` (nullable), `reviewed_by` FK nullable (ke `users.id`), `reviewed_at` (nullable), `timestamps` | Partial unique index (PostgreSQL) untuk mencegah duplikasi `(review_id, reporter_id)` saat `status = 'pending'` |

### Relasi Utama

- `users` (1) — (0..1) `providers`
- `users` (1) — (N) `reviews`
- `users` (1) — (N) `review_reports` (sebagai pelapor)
- `providers` (1) — (N) `provider_services`
- `provider_services` (1) — (0..3) `service_images`
- `categories` (1) — (N) `categories` (subkategori melalui `parent_id`)
- `categories` (1) — (N) `provider_services`
- `districts` (1) — (N) `villages`
- `providers` (N) — (M) `villages` melalui `provider_service_areas`
- `providers` (1) — (N) `reviews`
- `reviews` (1) — (N) `review_reports`

---

# 13. Acceptance Criteria

MVP TANGANI dinyatakan memenuhi kebutuhan apabila:

1. Pengguna dapat melakukan registrasi (`customer`/`technician`), login, logout, dan reset password.
2. Sistem membedakan hak akses `customer`, `technician`, dan `admin`, serta menolak akses lintas role dan manipulasi data milik pengguna lain (diuji dengan skenario negatif).
3. Akun berstatus `suspended` tidak dapat login, dan profil teknisi miliknya tidak tampil di pencarian publik.
4. Teknisi dapat menyimpan profil sebagai `draft` atau langsung mempublikasikannya (`published`) tanpa persetujuan admin setelah data wajib lengkap.
5. Teknisi dapat mengunggah/mengganti/menghapus foto profil dan hingga 3 gambar per layanan ke Supabase Storage dengan validasi tipe & ukuran file.
6. Teknisi dapat menambahkan kategori/subkategori, deskripsi, tipe/nominal/satuan harga, kontak/WhatsApp, jam operasional, dan wilayah layanan.
7. Pelanggan dapat mencari teknisi berdasarkan kata kunci, kategori, subkategori, dan wilayah, serta memfilter lintas tipe harga dan rating sesuai aturan `FR-08`.
8. Sistem menampilkan hingga 5 rekomendasi teknisi sesuai bobot `FR-09`, termasuk memberi peluang adil bagi teknisi baru tanpa ulasan.
9. Halaman detail profil menampilkan informasi lengkap, kontak telepon/WhatsApp, ulasan `visible`, *disclaimer*, dan *"Teknisi Serupa"*.
10. Pelanggan hanya dapat memiliki satu ulasan per teknisi, dapat mengedit dan menghapus ulasan miliknya sendiri, serta teknisi tidak dapat menulis ulasan.
11. Pengguna login aktif (`customer` dan `technician`) dapat melaporkan ulasan tanpa duplikasi laporan `pending`.
12. Admin dapat memproses laporan dan mengubah status ulasan (`visible` ↔ `hidden`) dengan catatan moderasi; perubahan tersebut langsung memperbarui `rating_avg` dan `rating_count` teknisi (hanya menghitung ulasan `visible`).
13. Admin dapat mengelola akun pengguna dan kategori/subkategori layanan dengan proteksi integritas hapus (`RESTRICT`).
14. Halaman Ketentuan Layanan, Kebijakan Privasi, dan *disclaimer* platform tampil jelas.
15. Aplikasi responsif pada desktop dan perangkat mobile, serta memenuhi target performa dasar `NFR-04`.
16. Tidak terdapat fitur pemesanan, transaksi pembayaran, penawaran harga, maupun chat internal karena di luar ruang lingkup MVP.

---

# 14. Limitations and Risks

## 14.1 Kebenaran Informasi Teknisi

Karena profil dapat dipublikasikan secara mandiri tanpa persetujuan admin, TANGANI tidak menjamin seluruh informasi telah diverifikasi secara profesional.

## 14.2 Kebenaran Ulasan & Risiko Spam

Ulasan tidak diverifikasi terhadap transaksi nyata sehingga berisiko disalahgunakan (ulasan palsu atau *review bombing*). Mitigasi dilakukan melalui *rate limiting*, aturan 1 ulasan per akun per teknisi, fitur pelaporan oleh `customer` dan `technician`, serta moderasi admin.

## 14.3 Akurasi Harga

Harga yang ditampilkan merupakan estimasi awal dari teknisi dan harga akhir dapat berubah sesuai kesepakatan di luar platform.

## 14.4 Keterbatasan Rekomendasi

Akurasi rekomendasi *rule-based* bergantung pada kelengkapan data kategori, wilayah, harga, dan ulasan. Teknisi dengan informasi kurang lengkap akan memperoleh skor relevansi lebih rendah.

## 14.5 Transaksi di Luar Platform

Karena transaksi dan pengerjaan dilakukan di luar platform, TANGANI tidak dapat mengawasi kualitas layanan, negosiasi, maupun penyelesaian sengketa.

## 14.6 Risiko Infrastruktur Hosting & Supabase

- Pada paket gratis (*free tier*), proyek Supabase PostgreSQL dapat otomatis di-*pause* setelah tidak aktif beberapa hari sehingga perlu pemantauan atau peningkatan paket sebelum produksi penuh.
- Koneksi dari *shared hosting* PHP ke PostgreSQL Supabase memerlukan ekstensi `pdo_pgsql`, izin koneksi keluar, serta penyesuaian IPv4 *connection pooler*.

---

# 15. Future Enhancements

Fitur yang dipertimbangkan untuk pengembangan lanjutan di luar MVP:

- Integrasi peta digital (Leaflet/Google Maps) memanfaatkan kolom `latitude` dan `longitude`.
- Penentuan jarak teknisi menggunakan GPS otomatis.
- Fitur perbandingan teknisi *side-by-side* dalam tabel terpisah.
- Sistem verifikasi identitas/keahlian teknisi (badge terverifikasi).
- Sistem verifikasi ulasan berbasis bukti transaksi.
- Chat internal dan notifikasi real-time.
- Sistem pemesanan layanan, pengelolaan jadwal, dan pembayaran online.
- Rekomendasi teknisi berbasis Machine Learning.
- Dashboard analitik performa profil untuk teknisi dan statistik platform untuk admin.

---

# 16. Technology Stack

| Komponen | Teknologi | Fungsi & Catatan Implementasi |
|---|---|---|
| Backend | Laravel (PHP) | Logika bisnis, validasi, otorisasi, REST/web routing |
| Frontend | Blade, HTML, CSS, JavaScript, Bootstrap | Antarmuka web responsif |
| Database | Supabase PostgreSQL | Penyimpanan data relasional (`public` schema; terpisah dari `auth.users`) |
| Authentication | Laravel Authentication | Registrasi, login, session, reset password, role, status akun |
| File Storage | Supabase Storage | Menyimpan foto profil & gambar layanan melalui API S3-compatible (`league/flysystem-aws-s3-v3`) atau REST API dari backend |
| Domain & DNS | Cloudflare | DNS, HTTPS, caching aset statis, dan proteksi trafik dasar |
| Application Hosting | PHP-compatible hosting | Menjalankan Laravel (wajib mendukung PHP versi yang dibutuhkan Laravel & ekstensi `pdo_pgsql`) |
| Version Control | Git & GitHub | Manajemen kode sumber dan kolaborasi |

---

# 17. Deployment Architecture

Arsitektur deployment:

1. Pengguna mengakses aplikasi melalui domain publik TANGANI.
2. Cloudflare menangani DNS, SSL/HTTPS, caching aset statis, dan perlindungan trafik dasar.
3. Permintaan diteruskan ke server hosting PHP yang menjalankan aplikasi Laravel.
4. Laravel memproses autentikasi, otorisasi, logika bisnis, validasi, dan *rate limiting*.
5. Laravel terhubung ke Supabase PostgreSQL melalui koneksi terenkripsi (menggunakan *connection pooler* bila dibutuhkan oleh lingkungan IPv4 hosting).
6. Operasi upload/hapus gambar dilakukan oleh backend Laravel ke Supabase Storage; halaman web menampilkan gambar melalui URL bucket publik (atau *signed URL* bila diperlukan).
7. Respons HTML/aset dikirimkan kembali kepada pengguna.

Ketentuan deployment:

- Environment terpisah antara lokal (`local`) dan produksi (`production`).
- Seluruh kredensial (`APP_KEY`, `DB_*`, `SUPABASE_*`, `MAIL_*`) disimpan pada environment variables.
- HTTPS wajib aktif di produksi (`APP_URL` dan cookie session `secure`).
- Pastikan ekstensi PHP `pdo_pgsql` aktif dan koneksi ke host/port Supabase diizinkan oleh firewall hosting.
- File gambar tidak disimpan sebagai data biner (`BLOB`) di tabel database.

---

# 18. Product Summary

TANGANI merupakan platform pencarian dan rekomendasi teknisi lokal di Kota Bengkulu yang membantu pelanggan menemukan penyedia jasa berdasarkan kategori, wilayah, harga, dan reputasi.

Platform menyediakan profil teknisi lengkap (termasuk foto, layanan, harga, jam operasional, wilayah layanan, rating, ulasan, dan kontak langsung seperti telepon/WhatsApp), rekomendasi *rule-based*, serta mekanisme pelaporan dan moderasi ulasan yang adil.

Teknisi dapat membuat dan mempublikasikan profil secara mandiri tanpa menunggu persetujuan admin, sementara admin menjaga kualitas ekosistem melalui pengelolaan akun, kategori, konten, dan moderasi.

TANGANI tidak menangani pemesanan jasa, transaksi pembayaran, penawaran harga, maupun pelaksanaan pekerjaan. Fokus utamanya adalah mempermudah penemuan teknisi yang relevan dan membantu penyedia jasa lokal memperluas jangkauan layanan secara digital.
