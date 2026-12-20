@extends('layouts.app')

@section('title', 'Kebijakan Privasi — TANGANI')

@section('content')
<div class="container py-5" style="max-width: 820px;">
    <div class="card card-tangani p-4 p-md-5">
        <h1 class="h3 fw-bold mb-3">Kebijakan Privasi TANGANI</h1>
        <p class="text-muted small">Pembaruan terakhir: 20 Desember 2026</p>

        <h2 class="h6 fw-bold mt-4">1. Data yang Kami Kumpulkan</h2>
        <p class="small text-secondary">Kami menyimpan informasi akun (nama, email, nomor telepon, kata sandi terenkripsi/hash), alamat pelanggan (opsional), serta data profil usaha dan gambar yang diunggah oleh teknisi.</p>

        <h2 class="h6 fw-bold mt-3">2. Penggunaan Data</h2>
        <p class="small text-secondary">Data profil teknisi (termasuk nomor kontak dan wilayah layanan) ditampilkan secara publik agar calon pelanggan dapat menemukan dan menghubungi teknisi. Data pribadi akun pelanggan seperti email dan alamat tidak ditampilkan ke publik.</p>

        <h2 class="h6 fw-bold mt-3">3. Keamanan & Penyimpanan</h2>
        <p class="small text-secondary mb-0">Kata sandi dilindungi menggunakan hashing standar Laravel. File gambar disimpan terpisah di layanan penyimpanan objek (Storage) dan kredensial sistem dilindungi melalui environment variables.</p>
    </div>
</div>
@endsection
