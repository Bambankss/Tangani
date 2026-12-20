@extends('layouts.app')

@section('title', 'TANGANI — Temukan Teknisi Lokal di Kota Bengkulu')

@section('content')
<section class="hero-section py-5">
    <div class="container py-lg-4 position-relative" style="z-index: 1;">
        <div class="row align-items-center g-4">
            <div class="col-lg-10 mx-auto text-center">
                <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 rounded-pill px-3 py-2 mb-3 fw-medium">
                    <i class="bi bi-geo-alt-fill text-warning me-1"></i> Khusus Wilayah Kota Bengkulu
                </span>
                <h1 class="display-5 fw-bold mb-3">Temukan Teknisi Lokal, Dapatkan Solusi Lebih Cepat</h1>
                <p class="lead text-white text-opacity-75 mb-4 mx-auto" style="max-width: 680px;">
                    Cari teknisi AC, listrik, ledeng, elektronik, komputer, dan jasa perbaikan lainnya berdasarkan kategori, wilayah layanan, kisaran harga, dan ulasan pelanggan.
                </p>

                <div class="hero-search-card mx-auto" style="max-width: 860px;">
                    <form action="{{ route('search.index') }}" method="GET" class="row g-2 align-items-center">
                        <div class="col-12 col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-0 text-muted"><i class="bi bi-search"></i></span>
                                <input type="text" name="q" class="form-control border-0 shadow-none" placeholder="Cari layanan atau nama usaha...">
                            </div>
                        </div>
                        <div class="col-12 col-md-3 border-md-start">
                            <select name="category_id" class="form-select border-0 shadow-none text-secondary">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3 border-md-start">
                            <select name="district_id" class="form-select border-0 shadow-none text-secondary">
                                <option value="">Semua Kecamatan</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}">Kec. {{ $district->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-2 d-grid">
                            <button type="submit" class="btn btn-tangani py-2 rounded-3">Cari</button>
                        </div>
                    </form>
                </div>

                <div class="row g-3 justify-content-center mt-4 pt-2 text-center">
                    <div class="col-6 col-sm-3 col-lg-2">
                        <div class="fw-bold fs-4">{{ $stats['providers'] }}</div>
                        <div class="small text-white text-opacity-75">Teknisi Aktif</div>
                    </div>
                    <div class="col-6 col-sm-3 col-lg-2">
                        <div class="fw-bold fs-4">{{ $stats['categories'] }}</div>
                        <div class="small text-white text-opacity-75">Subkategori</div>
                    </div>
                    <div class="col-6 col-sm-3 col-lg-2">
                        <div class="fw-bold fs-4">{{ $stats['districts'] }}</div>
                        <div class="small text-white text-opacity-75">Kecamatan</div>
                    </div>
                    <div class="col-6 col-sm-3 col-lg-2">
                        <div class="fw-bold fs-4">{{ $stats['reviews'] }}</div>
                        <div class="small text-white text-opacity-75">Ulasan Publik</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1">Kategori Layanan</h2>
                <p class="text-muted small mb-0">Pilih jenis perbaikan atau kebutuhan teknis yang Anda cari.</p>
            </div>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-tangani btn-sm">Lihat Semua</a>
        </div>

        <div class="row g-3">
            @foreach($categories as $category)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('search.index', ['category_id' => $category->id]) }}" class="category-tile text-center">
                        <div class="category-icon mx-auto mb-3">
                            <i class="bi {{ $category->icon ?: 'bi-tools' }}"></i>
                        </div>
                        <div class="fw-semibold small mb-1">{{ $category->name }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">{{ $category->activeChildren->count() }} subkategori</div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1">Teknisi Pilihan di Kota Bengkulu</h2>
                <p class="text-muted small mb-0">Bandingkan layanan, kisaran harga, wilayah, dan ulasan sebelum menghubungi langsung.</p>
            </div>
            <a href="{{ route('search.index') }}" class="btn btn-outline-tangani btn-sm">Jelajahi Semua</a>
        </div>

        @if($featuredProviders->isEmpty())
            <div class="text-center py-5 text-muted">Belum ada teknisi yang dipublikasikan.</div>
        @else
            <div class="row g-3 g-md-4">
                @foreach($featuredProviders as $provider)
                    <div class="col-md-6 col-lg-4">
                        @include('partials.provider-card', ['provider' => $provider])
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="h4 fw-bold mb-1">Cara Kerja TANGANI</h2>
            <p class="text-muted small mb-0">Tiga langkah sederhana tanpa proses pemesanan yang rumit.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-tangani h-100 p-4 text-center">
                    <div class="category-icon mx-auto mb-3"><i class="bi bi-funnel"></i></div>
                    <h3 class="h6 fw-bold">1. Cari & Filter</h3>
                    <p class="small text-muted mb-0">Pilih kategori layanan, kecamatan/kelurahan, dan rentang harga sesuai kebutuhan Anda.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-tangani h-100 p-4 text-center">
                    <div class="category-icon mx-auto mb-3"><i class="bi bi-layout-text-window-reverse"></i></div>
                    <h3 class="h6 fw-bold">2. Bandingkan Profil</h3>
                    <p class="small text-muted mb-0">Lihat daftar layanan, estimasi harga, jam operasional, rekomendasi, serta ulasan pelanggan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-tangani h-100 p-4 text-center">
                    <div class="category-icon mx-auto mb-3"><i class="bi bi-whatsapp"></i></div>
                    <h3 class="h6 fw-bold">3. Hubungi Langsung</h3>
                    <p class="small text-muted mb-0">Kontak teknisi secara langsung lewat telepon atau WhatsApp untuk negosiasi dan penjadwalan.</p>
                </div>
            </div>
        </div>

        <div class="card border-0 rounded-4 mt-5 overflow-hidden" style="background: linear-gradient(135deg, #0f4c5c, #166a7d);">
            <div class="card-body p-4 p-md-5 text-white d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
                <div>
                    <h3 class="h4 fw-bold mb-2">Anda Penyedia Jasa atau Teknisi Lokal?</h3>
                    <p class="mb-0 text-white text-opacity-75">Publikasikan profil usaha, layanan, harga, dan wilayah kerja Anda secara mandiri — langsung tampil tanpa menunggu persetujuan admin.</p>
                </div>
                <a href="{{ route('register.technician') }}" class="btn btn-warning fw-semibold px-4 py-2 rounded-3 flex-shrink-0">
                    <i class="bi bi-tools me-1"></i> Daftar Jadi Teknisi
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
