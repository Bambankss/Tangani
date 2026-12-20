@extends('layouts.app')

@section('title', 'Dashboard Pelanggan — TANGANI')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('customer.partials.sidebar')
        </div>
        <div class="col-lg-9">
            <h1 class="h4 fw-bold mb-1">Halo, {{ $user->name }}!</h1>
            <p class="text-muted small mb-4">Kelola profil dan riwayat ulasan Anda pada TANGANI.</p>

            <div class="row g-3 mb-4">
                <div class="col-6 col-md-4">
                    <div class="stat-card">
                        <div class="small text-muted">Total Ulasan</div>
                        <div class="fs-3 fw-bold text-tangani">{{ $totalReviews }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="stat-card">
                        <div class="small text-muted">Laporan Dikirim</div>
                        <div class="fs-3 fw-bold text-tangani">{{ $totalReports }}</div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="stat-card d-flex flex-column justify-content-center h-100">
                        <a href="{{ route('search.index') }}" class="btn btn-tangani btn-sm">
                            <i class="bi bi-search me-1"></i> Cari Teknisi Sekarang
                        </a>
                    </div>
                </div>
            </div>

            <div class="card card-tangani p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Ulasan Terbaru Anda</h2>
                    <a href="{{ route('customer.reviews.index') }}" class="small text-tangani text-decoration-none">Lihat Semua</a>
                </div>
                @if($recentReviews->isEmpty())
                    <p class="small text-muted mb-0">Anda belum menulis ulasan. Temukan teknisi di <a href="{{ route('search.index') }}">halaman pencarian</a>.</p>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach($recentReviews as $review)
                            <div class="border-bottom pb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <a href="{{ route('providers.show', $review->provider->slug) }}" class="fw-semibold text-decoration-none text-dark">
                                        {{ $review->provider->business_name }}
                                    </a>
                                    <span class="badge {{ $review->isVisible() ? 'badge-soft-success' : 'badge-soft-warning' }}">
                                        {{ $review->isVisible() ? 'Tampil' : 'Disembunyikan' }}
                                    </span>
                                </div>
                                <div class="small mb-1">
                                    @include('partials.rating-stars', ['rating' => $review->rating])
                                    <span class="text-muted ms-1">{{ $review->created_at->translatedFormat('d M Y') }}</span>
                                </div>
                                <p class="small text-secondary mb-0">{{ $review->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
