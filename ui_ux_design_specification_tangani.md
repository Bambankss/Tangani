# UI/UX Design Specification — TANGANI
**Temukan Layanan, Dapatkan Solusi (Kota Bengkulu)**

- **Referensi Dokumen:** `prd.md` (Versi 1.1)
- **Target Stack:** Laravel Blade, HTML5, CSS3, JavaScript, Bootstrap 5 (file stylesheet di `public/css/tangani.css`)
- **Palet Warna:** *08. Teal Ocean* (Strict 6-Color Palette)
- **Prinsip Desain:** *Utility-First Local Directory*, *Visual Comparison*, *Anti-AI-Slop*, *WCAG AA/AAA Eye-Friendly*

---

## 1. Analisis PRD & Implikasi UI/UX

Berdasarkan analisis `prd (1).md`, TANGANI **bukan** *e-commerce* atau aplikasi *on-demand* dengan keranjang belanja, pembayaran, atau chat internal. TANGANI adalah **platform direktori pencarian, perbandingan visual, dan rekomendasi berbasis aturan (*rule-based*)** untuk teknisi lokal di Kota Bengkulu.

### Temuan Kunci & Keputusan Desain:
1. **Konversi Utama adalah Kontak Langsung (`FR-03`, `FR-10`):**
   - Tidak ada tombol "Pesan Sekarang" atau "Bayar". CTA (*Call to Action*) utama pada halaman detail adalah **Hubungi via WhatsApp** dan **Telepon Langsung**.
   - Pada tampilan *mobile*, tombol kontak wajib menggunakan *Sticky Bottom Action Bar* agar pengguna tidak perlu menggulir kembali ke atas.
2. **Perbandingan Visual Tanpa Tabel Terpisah (`FR-07`, `Out-of-Scope`):**
   - Karena tabel perbandingan *side-by-side* berada di luar cakupan MVP, **Kartu Teknisi (*Provider Card*)** pada hasil pencarian harus memiliki struktur vertikal yang 100% seragam: Foto/Logo, Nama Usaha, Kategori Utama, Ringkasan Wilayah Layanan, Harga Terendah + Satuan Harga, serta Rating/Jumlah Ulasan.
3. **Keadilan bagi Teknisi Baru (`FR-09`, `BR-10`):**
   - Teknisi dengan `rating_count = 0` tidak boleh terlihat "buruk" atau "kosong". Gunakan badge netral **"Teknisi Baru • Belum ada ulasan"** alih-alih menampilkan bintang kosong `0.0` yang menurunkan kepercayaan.
4. **Transparansi & *Disclaimer* Wajib (`FR-17`):**
   - Profil dipublikasikan secara mandiri tanpa verifikasi admin dan ulasan tidak terverifikasi transaksi. *Disclaimer* harus tampil jelas namun tidak mengganggu (*non-intrusive callout*) di Footer, Halaman Detail Teknisi, dan Form Ulasan.
5. **Anti-"AI Slop" (Referensi Pola Industri Nyata):**
   - Mengadaptasi pola *local service marketplace* seperti **Thumbtack**, **Angi**, dan **Sejasa**:
     - **Hindari:** Gradien neon berlebihan, *glassmorphism* buram yang sulit dibaca, ilustrasi 3D generik, *card* penuh bayangan tebal (*heavy drop-shadow*), dan teks pemasaran klise.
     - **Gunakan:** Tata letak berbasis grid yang rapi, hierarki tipografi tegas, *faceted filter* (sidebar di desktop, *off-canvas drawer* di mobile), *whitespace* lega, dan *border* tipis yang presisi.

---

## 2. Sistem Warna: *Teal Ocean* (Strict 6-Color & Eye-Friendly)

Seluruh antarmuka **hanya** menggunakan 6 kode warna dari palet **08. Teal Ocean**. Agar tidak membuat mata lelah (*eye strain*) akibat warna *cyan/aqua* yang terlalu terang, warna cerah (`#2ED4C7` dan `#82ECE4`) **dilarang keras** dipakai sebagai warna teks pada latar terang atau latar belakang area baca luas.

### 2.1 Token Warna & Aturan Pemakaian

| Token CSS | Kode Hex | Nama Peran | Fungsi Utama | Larangan Pemakaian |
|---|---|---|---|---|
| `--tgn-abyss` | `#062C30` | **Deep Abyssal Teal** | Teks utama (*body & headings*), Navbar, Footer, Surface gelap | Jangan dipakai sebagai border tipis pada latar gelap |
| `--tgn-deep` | `#0B6B6E` | **Deep Ocean Teal** | Tombol Primary CTA, Link aktif, Ikon utama, Badge status aktif | Jangan digabung dengan teks `#062C30` (kontras rendah) |
| `--tgn-ocean` | `#0FA3A8` | **Ocean Teal** | Latar tombol aksi dengan **teks gelap `#062C30`**, active state, aksen border hover | **DILARANG** dipasangkan dengan teks terang `#D9FAF6` (kontras hanya 2.78:1) maupun teks paragraf kecil (`< 14px`) |
| `--tgn-aqua` | `#2ED4C7` | **Vibrant Aqua** | Aksen mikro: *Focus ring*, garis indikator tab aktif, ikon pada latar `#062C30` | **DILARANG** untuk teks di latar `#D9FAF6` atau latar kartu |
| `--tgn-mint` | `#82ECE4` | **Soft Mint Aqua** | Border kartu/input, Divider, Latar badge lembut, Hover baris tabel | **DILARANG** untuk teks apapun di latar terang |
| `--tgn-ice` | `#D9FAF6` | **Ice Mint** | Latar belakang utama halaman (*canvas*), Teks di atas `#062C30` & `#0B6B6E` | Jangan dipakai untuk teks di atas `#82ECE4` |

### 2.2 Strategi Kontras & Hierarki Permukaan (*Surface Layering*)
Untuk membedakan latar halaman dan permukaan kartu (*card*) **tanpa keluar dari 6 warna palet**, gunakan kombinasi *solid color* dan *opacity/tint* berbasis `--tgn-ice` (`#D9FAF6`) dan `--tgn-abyss` (`#062C30`):

- **Kanvas Halaman (Background):** `#D9FAF6` (Ice Mint) — jauh lebih lembut di mata dibanding putih murni yang menyilaukan, tetap terasa bersih dan segar.
- **Permukaan Kartu (*Elevated Surface*):** `rgba(217, 250, 246, 0.55)` di atas lapisan dasar terang, atau gunakan `#D9FAF6` dengan **border tegas `1.5px solid #82ECE4`** dan *subtle shadow* berbasis `rgba(6, 44, 48, 0.08)`.
- **Kontras Teks Terjamin (WCAG 2.1 — terhitung presisi):**
  - `#062C30` di atas `#D9FAF6` → Rasio kontras **13.44 : 1** (AAA — sangat nyaman dibaca lama).
  - `#D9FAF6` di atas `#0B6B6E` → Rasio kontras **5.67 : 1** (AA — tegas untuk tombol utama).
  - `#062C30` di atas `#82ECE4` → Rasio kontras **10.68 : 1** (AAA — ideal untuk *pill/chip* kategori & tag wilayah).
  - `#062C30` di atas `#0FA3A8` → Rasio kontras **4.84 : 1** (AA — aman untuk tombol aksi dengan teks gelap).
  - `#2ED4C7` di atas `#062C30` → Rasio kontras **8.05 : 1** (AAA — ideal untuk badge `Direkomendasikan` & aksen gelap).

### 2.3 Penanganan Status Semantik (Tanpa Menambah Warna Luar)
Karena palet dikunci hanya pada 6 warna, pembedaan status (`published`, `draft`, `suspended`, `pending`, *error/warning*) dilakukan melalui **kombinasi ikon tegas + pola border + kontras gelap/terang**:

- **Published / Active / Resolved:** Latar `#0B6B6E`, teks `#D9FAF6`, ikon `check-circle`.
- **Draft / Pending / Info:** Latar `#D9FAF6`, border `1.5px dashed #0FA3A8`, teks `#062C30`, ikon `clock` / `file-earmark`.
- **Suspended / Hidden / Rejected / Error:** Latar `#062C30`, border `2px solid #2ED4C7`, teks `#D9FAF6`, ikon `exclamation-triangle` / `slash-circle`.
- **Rating Bintang:** Bintang terisi menggunakan `#0B6B6E` (di latar terang) atau `#2ED4C7` (di latar gelap `#062C30`); bintang kosong menggunakan `#82ECE4`.

---

## 3. Tipografi, Spasi & Ikonografi

### 3.1 Tipografi
Menggunakan pasangan font modern yang sangat mudah dibaca pada layar mobile maupun desktop (tersedia di Google Fonts):
- **Heading & Brand:** `Plus Jakarta Sans` (Weight: 600, 700, 800) — geometris, ramah, profesional.
- **Body & UI Controls:** `Inter` (Weight: 400, 500, 600) — keterbacaan tinggi untuk angka harga (`tabular-nums`), alamat, dan ulasan panjang.

| Elemen | Ukuran Desktop | Ukuran Mobile | Line Height | Weight |
|---|---|---|---|---|
| H1 (Hero Title) | `2.25rem` (36px) | `1.75rem` (28px) | `1.2` | 700 |
| H2 (Section Title) | `1.5rem` (24px) | `1.25rem` (20px) | `1.3` | 700 |
| H3 (Card Title) | `1.125rem` (18px) | `1rem` (16px) | `1.35` | 600 |
| Body Text | `0.9375rem` (15px) | `0.9375rem` (15px) | `1.6` | 400 |
| Caption / Meta / Disclaimer | `0.8125rem` (13px) | `0.8125rem` (13px) | `1.5` | 400 / 500 |

> **Aturan Angka Harga:** Selalu terapkan `font-variant-numeric: tabular-nums;` pada nominal Rupiah agar deretan harga pada kartu pencarian sejajar secara visual saat dibandingkan.

### 3.2 Ikonografi
- Gunakan **Bootstrap Icons** (`bi-*`) atau **Lucide Icons** dengan ketebalan garis konsisten (`1.5px`–`2px`).
- Hindari emoji warna-warni di dalam UI profesional (kecuali input bebas dari ulasan pengguna).

---

## 4. Arsitektur Komponen UI (Bootstrap 5 + Blade)

### 4.1 Navbar & Navigasi
- **Latar:** `#062C30` (Deep Abyssal Teal), teks `#D9FAF6`.
- **Brand:** Logo teks **TANGANI** (`font-weight: 800`, aksen titik/ikon `#2ED4C7`).
- **Menu Kiri:** Jelajahi Teknisi, Kategori Layanan.
- **Menu Kanan (Dinamis sesuai Role):**
  - *Guest:* Tombol sekunder `Masuk` (outline `#82ECE4`), dropdown/tombol utama `Daftar` (`Daftar Pelanggan` & `Daftar Teknisi` — bg `#0FA3A8`, teks `#062C30` bold).
  - *Customer:* Dropdown akun (Profil Saya, Ulasan Saya, Keluar).
  - *Technician:* Link `Dashboard Teknisi` + indikator status profil (`Draft`/`Published`).
  - *Admin:* Link `Panel Admin` dengan badge jumlah laporan `pending`.

### 4.2 Kartu Teknisi (*Provider Comparison Card*) — Komponen Kunci
Digunakan pada hasil pencarian (`FR-07`) dan panel rekomendasi (`FR-09`).

```text
+-------------------------------------------------------+
| [Foto/Logo 64x64]  Nama Usaha / Teknisi               |
|                    [Badge: Kategori Utama]            |
|                    ★ 4.8 (24 ulasan)  /  Teknisi Baru |
+-------------------------------------------------------+
| Layanan: Servis AC, Isi Freon (+2 lainnya)            |
| Wilayah: Ratu Agung, Teluk Segara (+3 kelurahan)      |
+-------------------------------------------------------+
| Mulai dari                                            |
| Rp 75.000 / kunjungan          [ Lihat Profil → ]     |
+-------------------------------------------------------+
```

- **Aturan Visual:**
  - Border `1.5px solid #82ECE4`, radius `12px`.
  - Saat *hover*: border berubah menjadi `#0FA3A8`, elevasi ringan `translateY(-2px)`.
  - Jika kartu berada di bagian **"Rekomendasi untuk Anda"**, tambahkan pita/tag kecil di sudut atas: `Direkomendasikan` (latar `#062C30`, teks `#2ED4C7`).
  - Jika teknisi belum mengunggah foto (`photo_path = null`), tampilkan *avatar* inisial 2 huruf (latar `#0B6B6E`, teks `#D9FAF6`).

### 4.3 Sistem Filter (*Faceted Search*) (`FR-08`)
- **Desktop:** Sidebar tetap (*sticky*) di sebelah kiri (lebar 3 kolom Bootstrap `col-lg-3`), hasil pencarian di kanan (`col-lg-9`).
- **Mobile:** Tombol **"Filter & Urutkan"** di atas daftar hasil yang membuka **Bootstrap Offcanvas Drawer**.
- **Isi Filter:**
  1. **Kategori & Subkategori:** Dropdown bertingkat atau *accordion* 2 level (`FR-04`).
  2. **Wilayah Kota Bengkulu:** Dropdown Kecamatan → memfilter pilihan Kelurahan (`FR-06`).
  3. **Rentang Harga (Rp):** Input `Min` dan `Maks` (menerapkan logika lintas tipe harga `fixed`, `range`, `starting_from`).
  4. **Rating Minimum:** *Radio pills* (`Semua`, `≥ 3.0`, `≥ 4.0`, `≥ 4.5`).
  5. **Pengurutan (*Sort Bar*):** Di atas daftar kartu — `Relevansi`, `Rating Tertinggi`, `Harga Terendah`, `Harga Tertinggi`.

### 4.4 Kotak *Disclaimer* Platform (`FR-17`)
- **Gaya:** Latar `rgba(130, 236, 228, 0.25)`, border kiri tegas `4px solid #0B6B6E`, teks `#062C30` ukuran `13px`.
- **Lokasi Wajib:**
  1. Halaman Detail Profil Teknisi (tepat di bawah tombol kontak WhatsApp/Telepon).
  2. Form Tulis Ulasan (di atas tombol Kirim).
  3. Footer global (ringkas + tautan Ketentuan Layanan & Kebijakan Privasi).

---

## 5. Rancangan Halaman Utama (*Page Blueprints*)

### 5.1 Landing Page (Public)
1. **Hero Section (Latar `#062C30`, Teks `#D9FAF6`):**
   - Headline tegas: *"Temukan Teknisi Lokal yang Relevan di Kota Bengkulu."*
   - **Unified Search Bar** (3 kolom menyatu dalam satu kapsul): `[Cari layanan / teknisi...]` | `[Pilih Kategori]` | `[Pilih Kecamatan/Kelurahan]` + Tombol `[Cari]` (`#0FA3A8`).
2. **Grid Kategori Populer:**
   - 6–8 kartu kategori ringkas (Servis AC, Tukang Listrik, Tukang Ledeng, Servis Kulkas, dll.) dengan ikon monokrom `#0B6B6E`.
3. **Cara Kerja TANGANI (3 Langkah Singkat):**
   - *1. Cari & Bandingkan* → *2. Cek Ulasan & Estimasi Harga* → *3. Hubungi Langsung*.
4. **Banner Ajakan Teknisi (CTA Supply-Side):**
   - *"Punya Keahlian Jasa di Bengkulu? Publikasikan Profil Anda Gratis."* → Tombol `Daftar Sebagai Teknisi`.

### 5.2 Halaman Detail Profil Teknisi (`FR-10`)
Menggunakan layout 2 kolom di desktop (`col-lg-8` konten utama, `col-lg-4` *sticky contact card*):
- **Header Profil:** Foto/Logo, Nama Usaha, Lokasi Usaha (Kelurahan, Kecamatan), Jam Operasional, Rating & Jumlah Ulasan.
- **Sticky Contact Card (Kanan / Sticky Bottom di Mobile):**
  - Tombol Utama: **Hubungi via WhatsApp** (jika `whatsapp_number` tersedia) — bg `#0B6B6E`, teks `#D9FAF6`, ikon WhatsApp.
  - Tombol Sekunder: **Telepon Langsung** (`tel:...`) — outline `#062C30`.
  - Box *Disclaimer* singkat (`FR-17`).
- **Tab / Seksi Konten:**
  1. **Daftar Layanan & Harga:** Menampilkan nama layanan, deskripsi, tipe harga (`Harga Tetap` / `Rentang` / `Mulai Dari`), satuan (`per kunjungan`, dll.), dan galeri thumbnail maks. 3 gambar (klik untuk *lightbox* modal).
  2. **Wilayah Layanan:** Dikelompokkan rapi per Kecamatan dengan *chips* Kelurahan (`#82ECE4` bg, `#062C30` text).
  3. **Ulasan Pelanggan:** Ringkasan rating, form tulis/edit ulasan (khusus `customer`), daftar ulasan `visible` dengan pagination, dan tombol teks **"Laporkan"** (membuka Modal Pelaporan `FR-12`).
  4. **Teknisi Serupa:** Maksimal 5 kartu teknisi dari mesin rekomendasi `FR-09`.

### 5.3 Dashboard & Onboarding Teknisi (`FR-03`, `FR-05`, `FR-06`)
- **Prinsip UX:** Hindari form panjang satu halaman yang membuat teknisi lokal bingung. Gunakan **Tabbed / Step-by-Step Management**:
  1. *Profil & Kontak* (Nama, Deskripsi, Foto maks. 2MB, Alamat, WhatsApp, Jam Operasional).
  2. *Layanan & Harga* (CRUD layanan, pilih 1 dari 3 tipe harga dengan input dinamis `price_max` hanya muncul saat `range` dipilih, upload maks. 3 gambar).
  3. *Wilayah Layanan* (Checklist berkelompok per Kecamatan di Kota Bengkulu dengan tombol "Pilih Semua di Kecamatan ini").
- **Status Banner di Atas Dashboard:**
  - Jika `draft`: Banner info dengan checklist kelengkapan data + tombol besar **"Publikasikan Profil Sekarang"**.
  - Jika `published`: Banner aktif + tautan *"Lihat Profil Publik"*.
  - Jika `suspended`: Banner peringatan gelap (`#062C30`) menjelaskan profil dinonaktifkan oleh Admin.

### 5.4 Panel Administrasi (`FR-13`, `FR-14`, `FR-15`)
- Layout Sidebar Kiri (`#062C30`) + Area Kerja Utama (`#D9FAF6`).
- **Halaman Moderasi Laporan Ulasan:**
  - Tabel ringkas dengan filter status (`pending`, `reviewed`, `resolved`, `rejected`).
  - Modal tinjau menampilkan: Isi ulasan asli, alasan pelapor, *reminder kebijakan* (*"Jangan sembunyikan ulasan hanya karena rating rendah"*), dan field wajib `moderation_note` / `admin_note`.

---

## 6. Implementasi CSS Variables & Override Bootstrap 5

Salin potongan kode berikut ke dalam `public/css/tangani.css` (dimuat langsung oleh layout Blade tanpa wajib menjalankan Vite build) untuk menerapkan palet **Teal Ocean** secara konsisten di seluruh komponen Bootstrap 5.

```css
/* ==========================================================================
   TANGANI DESIGN SYSTEM — PALETTE: 08. TEAL OCEAN (STRICT 6-COLOR)
   ========================================================================== */

:root {
  /* Core 6-Color Palette */
  --tgn-abyss: #062C30;
  --tgn-deep:  #0B6B6E;
  --tgn-ocean: #0FA3A8;
  --tgn-aqua:  #2ED4C7;
  --tgn-mint:  #82ECE4;
  --tgn-ice:   #D9FAF6;

  /* Functional Alpha Derivatives (Strictly from the 6 colors) */
  --tgn-surface-card: rgba(217, 250, 246, 0.65);
  --tgn-surface-subtle: rgba(130, 236, 228, 0.22);
  --tgn-border-soft: rgba(11, 107, 110, 0.22);
  --tgn-shadow-sm: 0 2px 8px rgba(6, 44, 48, 0.07);
  --tgn-shadow-md: 0 6px 20px rgba(6, 44, 48, 0.12);

  /* Bootstrap 5 Variable Overrides */
  --bs-primary: #0B6B6E;
  --bs-primary-rgb: 11, 107, 110;
  --bs-secondary: #0FA3A8;
  --bs-secondary-rgb: 15, 163, 168;
  --bs-dark: #062C30;
  --bs-dark-rgb: 6, 44, 48;
  --bs-light: #D9FAF6;
  --bs-light-rgb: 217, 250, 246;

  --bs-body-bg: #D9FAF6;
  --bs-body-color: #062C30;
  --bs-border-color: #82ECE4;
  --bs-link-color: #0B6B6E;
  --bs-link-hover-color: #062C30;

  --bs-font-sans-serif: 'Inter', system-ui, -apple-system, sans-serif;
}

/* Typography */
h1, h2, h3, h4, h5, h6, .navbar-brand {
  font-family: 'Plus Jakarta Sans', var(--bs-font-sans-serif);
  color: var(--tgn-abyss);
  letter-spacing: -0.015em;
}

.tgn-price {
  font-variant-numeric: tabular-nums;
  font-weight: 700;
  color: var(--tgn-deep);
}

/* Buttons */
.btn-primary {
  background-color: var(--tgn-deep);
  border-color: var(--tgn-deep);
  color: var(--tgn-ice);
  font-weight: 600;
}

.btn-primary:hover,
.btn-primary:focus {
  background-color: var(--tgn-abyss);
  border-color: var(--tgn-abyss);
  color: var(--tgn-ice);
}

.btn-outline-primary {
  color: var(--tgn-deep);
  border-color: var(--tgn-deep);
  font-weight: 600;
}

.btn-outline-primary:hover {
  background-color: var(--tgn-deep);
  color: var(--tgn-ice);
}

/* Focus Accessibility (WCAG) */
.form-control:focus,
.form-select:focus,
.btn:focus-visible {
  border-color: var(--tgn-ocean);
  box-shadow: 0 0 0 0.22rem rgba(46, 212, 199, 0.35);
  outline: none;
}

/* Cards */
.tgn-card {
  background-color: var(--tgn-ice);
  border: 1.5px solid var(--tgn-mint);
  border-radius: 12px;
  box-shadow: var(--tgn-shadow-sm);
  transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
}

.tgn-card:hover {
  border-color: var(--tgn-ocean);
  box-shadow: var(--tgn-shadow-md);
  transform: translateY(-2px);
}

/* Badges & Chips */
.tgn-chip {
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
  background-color: var(--tgn-mint);
  color: var(--tgn-abyss);
  font-size: 0.8125rem;
  font-weight: 600;
  padding: 0.25rem 0.65rem;
  border-radius: 999px;
}

.tgn-badge-recommended {
  background-color: var(--tgn-abyss);
  color: var(--tgn-aqua);
  font-size: 0.75rem;
  font-weight: 700;
  padding: 0.25rem 0.6rem;
  border-radius: 6px;
}

/* Disclaimer Callout */
.tgn-disclaimer {
  background-color: var(--tgn-surface-subtle);
  border-left: 4px solid var(--tgn-deep);
  color: var(--tgn-abyss);
  padding: 0.85rem 1rem;
  border-radius: 0 8px 8px 0;
  font-size: 0.8125rem;
  line-height: 1.5;
}
```

---

## 7. Checklist Kualitas UI/UX Sebelum Rilis MVP

- [ ] **Kontras Teruji:** Tidak ada teks berwarna `#2ED4C7` atau `#82ECE4` di atas latar `#D9FAF6`.
- [ ] **Mobile-First:** Filter pencarian menggunakan *Offcanvas Drawer* dan kontak teknisi menggunakan *Sticky Bottom Bar* di layar `< 768px`.
- [ ] **Empty States Informatif:** Saat pencarian tidak menemukan hasil, tampilkan pesan ramah dengan tombol *"Reset Filter"* (bukan halaman kosong).
- [ ] **Validasi Upload Jelas:** Form foto profil & gambar layanan menampilkan keterangan batas format (`JPG/PNG/WebP`) dan ukuran (`Maks. 2 MB`) sebelum pengguna memilih file.
- [ ] **Konfirmasi Aksi Destruktif:** Hapus layanan, hapus ulasan, dan suspensi akun wajib memunculkan modal konfirmasi (`NFR-07`).