@extends('layouts.app')

@section('title', 'TANGANI — Temukan Teknisi Lokal di Kota Bengkulu')

@section('content')
<!-- Editorial Utility-First Hero (Left Search + Right Directory Snapshot) -->
<section class="hero-section py-5">
    <div class="container py-lg-3">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <span class="hero-eyebrow mb-3">
                    <i class="bi bi-geo-alt-fill"></i> Direktori Jasa Lokal • Kota Bengkulu
                </span>
                <h1 class="display-6 fw-bold mb-3" style="max-width: 660px;">
                    Temukan Teknisi Lokal yang Relevan di Kota Bengkulu.
                </h1>
                <p class="hero-lead mb-4" style="max-width: 620px;">
                    Cari dan bandingkan teknisi berdasarkan kategori pekerjaan, wilayah kelurahan, estimasi harga, dan ulasan pelanggan — lalu hubungi langsung tanpa perantara.
                </p>

                <!-- Unified 3-Column Search Capsule (Keyword | Kategori | Kecamatan/Kelurahan) -->
                <div class="hero-search-card">
                    <form action="{{ route('search.index') }}" method="GET" class="row g-2 align-items-center">
                        <div class="col-12 col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-0 pe-1"><i class="bi bi-search"></i></span>
                                <input type="text" name="q" class="form-control border-0 shadow-none bg-transparent" placeholder="Cari layanan / teknisi...">
                            </div>
                        </div>
                        <div class="col-12 col-md-3 hero-search-divider">
                            <select name="category_id" class="form-select border-0 shadow-none bg-transparent">
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3 hero-search-divider">
                            <select name="location" class="form-select border-0 shadow-none bg-transparent">
                                <option value="">Kecamatan / Kelurahan</option>
                                @foreach($districts as $district)
                                    <optgroup label="Kec. {{ $district->name }}">
                                        <option value="district:{{ $district->id }}">Semua di Kec. {{ $district->name }}</option>
                                        @foreach($district->villages as $village)
                                            <option value="village:{{ $village->id }}">Kel. {{ $village->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-2 d-grid">
                            <button type="submit" class="btn btn-tgn-accent py-2">Cari</button>
                        </div>
                    </form>
                </div>

                @if($popularSubcategories->isNotEmpty())
                    <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
                        <span class="small hero-stat-label me-1">Populer:</span>
                        @foreach($popularSubcategories->take(6) as $sub)
                            <a href="{{ route('search.index', ['category_id' => $sub->parent_id, 'subcategory_id' => $sub->id]) }}" class="hero-quick-chip">
                                {{ $sub->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="hero-directory-panel">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-bold text-uppercase" style="color: var(--tgn-aqua); letter-spacing: 0.05em;">
                            Cakupan Direktori
                        </span>
                        <i class="bi bi-compass" style="color: var(--tgn-aqua);"></i>
                    </div>
                    <div class="hero-directory-row">
                        <span class="small hero-stat-label">Teknisi Aktif</span>
                        <span class="fw-bold fs-5 hero-stat-value">{{ $stats['providers'] }}</span>
                    </div>
                    <div class="hero-directory-row">
                        <span class="small hero-stat-label">Subkategori Layanan</span>
                        <span class="fw-bold fs-5 hero-stat-value">{{ $stats['categories'] }}</span>
                    </div>
                    <div class="hero-directory-row">
                        <span class="small hero-stat-label">Cakupan Wilayah</span>
                        <span class="fw-bold fs-5 hero-stat-value">{{ $stats['districts'] }} Kec.</span>
                    </div>
                    <div class="hero-directory-row">
                        <span class="small hero-stat-label">Ulasan Publik</span>
                        <span class="fw-bold fs-5 hero-stat-value">{{ $stats['reviews'] }}</span>
                    </div>
                    <div class="mt-3 pt-2 border-top border-white border-opacity-25">
                        <a href="{{ route('register.technician') }}" class="btn btn-outline-ice btn-sm w-100">
                            <i class="bi bi-tools me-1"></i> Daftarkan Usaha Teknisi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Compact Horizontal Category Directory -->
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1">Jelajahi Berdasarkan Kategori</h2>
                <p class="tgn-muted small mb-0">Akses cepat ke kelompok layanan rumah tangga, elektronik, dan bangunan.</p>
            </div>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-tangani btn-sm align-self-start align-self-sm-auto">
                Semua Kategori <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3">
            @foreach($categories as $category)
                <div class="col-12 col-sm-6 col-lg-4">
                    <a href="{{ route('search.index', ['category_id' => $category->id]) }}" class="directory-cat-card">
                        <div class="category-icon flex-shrink-0">
                            <i class="bi {{ $category->icon ?: 'bi-tools' }}"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-bold small mb-0 text-truncate">{{ $category->name }}</div>
                            <div class="tgn-muted text-truncate" style="font-size: 0.78rem;">
                                {{ $category->activeChildren->take(3)->pluck('name')->implode(', ') }}
                            </div>
                        </div>
                        <i class="bi bi-chevron-right tgn-text-deep flex-shrink-0"></i>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Providers -->
<section class="py-5 tgn-surface-band">
    <div class="container">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1">Profil Teknisi di Kota Bengkulu</h2>
                <p class="tgn-muted small mb-0">Kartu perbandingan seragam: layanan, wilayah jangkauan, estimasi harga, dan reputasi.</p>
            </div>
            <a href="{{ route('search.index') }}" class="btn btn-outline-tangani btn-sm align-self-start align-self-sm-auto">
                Jelajahi Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        @if($featuredProviders->isEmpty())
            <div class="tgn-card p-5 text-center tgn-muted">Belum ada teknisi yang dipublikasikan.</div>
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

<!-- Compact Horizontal 3-Step Utility Flow + CTA -->
<section class="py-5">
    <div class="container">
        <div class="tgn-card p-4 p-md-5 mb-4">
            <div class="row g-4 align-items-start">
                <div class="col-lg-3">
                    <div class="small fw-bold text-uppercase tgn-text-deep mb-1" style="letter-spacing: 0.05em;">Cara Kerja</div>
                    <h2 class="h4 fw-bold mb-2">Temukan tanpa ribet.</h2>
                    <p class="small tgn-muted mb-0">Tanpa formulir pemesanan panjang atau biaya perantara.</p>
                </div>
                <div class="col-md-4 col-lg-3">
                    <div class="d-flex align-items-start gap-3">
                        <span class="tech-step-num" style="background: var(--tangani-primary); color: #ffffff;">1</span>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Cari & Bandingkan</h3>
                            <p class="small tgn-muted mb-0">Filter kategori, kelurahan, dan rentang harga lintas tipe.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3">
                    <div class="d-flex align-items-start gap-3">
                        <span class="tech-step-num" style="background: var(--tangani-primary); color: #ffffff;">2</span>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Cek Ulasan & Harga</h3>
                            <p class="small tgn-muted mb-0">Tinjau rincian layanan, satuan harga, dan ulasan pelanggan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3">
                    <div class="d-flex align-items-start gap-3">
                        <span class="tech-step-num" style="background: var(--tangani-primary); color: #ffffff;">3</span>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Hubungi Langsung</h3>
                            <p class="small tgn-muted mb-0">Kontak via WhatsApp atau telepon untuk kesepakatan langsung.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tgn-cta-banner p-4 p-md-5 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
            <div>
                <h3 class="h4 fw-bold mb-2">Punya Keahlian Jasa di Bengkulu? Publikasikan Profil Anda Gratis.</h3>
                <p class="mb-0 hero-lead">Tampilkan layanan, estimasi harga, foto, dan wilayah kerja Anda secara mandiri tanpa menunggu persetujuan admin.</p>
            </div>
            <a href="{{ route('register.technician') }}" class="btn btn-tgn-accent px-4 py-2 flex-shrink-0">
                <i class="bi bi-tools me-1"></i> Daftar Sebagai Teknisi
            </a>
        </div>
    </div>
</section>
@endsection
